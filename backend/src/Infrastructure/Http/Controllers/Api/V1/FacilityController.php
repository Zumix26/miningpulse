<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\Facility;
use Domain\Ports\FacilityRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\Uid\Uuid;

final class FacilityController extends Controller
{
    private const string CACHE_KEY = 'facilities_list';

    private const int CACHE_TTL = 600;

    public function __construct(
        private readonly FacilityRepositoryInterface $facilities,
        private readonly EntityManagerInterface $entityManager,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $sql = '
            SELECT
                f.id,
                f.site_id,
                f.name,
                f.address,
                f.created_at,
                f.updated_at,
                COUNT(DISTINCT CASE WHEN d.type = \'rack_sensor_node\' THEN d.id END) AS rack_sensor_nodes,
                COUNT(DISTINCT CASE WHEN d.type = \'vision_node\'      THEN d.id END) AS vision_nodes,
                COUNT(DISTINCT CASE WHEN d.type = \'gateway\'          THEN d.id END) AS gateways,
                COUNT(DISTINCT CASE WHEN d.status = \'offline\'        THEN d.id END) AS offline_count,
                COUNT(DISTINCT ie.id) AS total_incidents
            FROM facilities f
            LEFT JOIN rack_layouts rl ON rl.facility_id = f.id
            LEFT JOIN devices d ON d.rack_layout_id = rl.id AND d.deleted_at IS NULL
            LEFT JOIN incident_events ie ON ie.sensor_node_id = d.id
            WHERE f.deleted_at IS NULL
            GROUP BY f.id
            ORDER BY f.created_at ASC
        ';

        $rows = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, fn () => $this->entityManager->getConnection()->fetchAllAssociative($sql)
        );

        return response()->json(['data' => array_map(
            fn (array $row) => [
                'id' => $row['id'],
                'site_id' => $row['site_id'],
                'name' => $row['name'],
                'address' => $row['address'],
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at'],
                'stats' => [
                    'rack_sensor_nodes' => (int) $row['rack_sensor_nodes'],
                    'vision_nodes' => (int) $row['vision_nodes'],
                    'gateways' => (int) $row['gateways'],
                    'offline_count' => (int) $row['offline_count'],
                    'total_incidents' => (int) $row['total_incidents'],
                ],
            ],
            $rows,
        )]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'site_id' => ['required', 'uuid', 'exists:sites,id'],
            'name' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        $facility = Facility::create(
            id: Uuid::v7()->toRfc4122(),
            siteId: $request->input('site_id'),
            name: $request->input('name'),
            address: $request->input('address'),
        );

        $this->facilities->save($facility);
        Cache::forget(self::CACHE_KEY);

        return response()->json([
            'id' => $facility->id,
            'site_id' => $facility->siteId,
            'name' => $facility->name,
            'address' => $facility->address,
            'created_at' => $facility->createdAt->format(\DateTimeInterface::ATOM),
            'updated_at' => $facility->createdAt->format(\DateTimeInterface::ATOM),
        ], 201);
    }

    public function destroy(string $id): JsonResponse
    {
        $facility = $this->facilities->findById($id);

        if ($facility === null) {
            return response()->json(['error' => 'Facility not found'], 404);
        }

        $this->facilities->delete($facility);
        Cache::forget(self::CACHE_KEY);

        return response()->json(null, 204);
    }
}
