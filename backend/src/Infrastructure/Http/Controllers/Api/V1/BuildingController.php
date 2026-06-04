<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\Building;
use Domain\Ports\BuildingRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\Uid\Uuid;

final class BuildingController extends Controller
{
    private const string CACHE_KEY = 'buildings_list';

    private const int CACHE_TTL = 600;

    public function __construct(
        private readonly BuildingRepositoryInterface $buildings,
        private readonly EntityManagerInterface $entityManager,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $sql = '
            SELECT
                b.id,
                b.branch_id,
                b.name,
                b.address,
                b.created_at,
                b.updated_at,
                COUNT(DISTINCT CASE WHEN d.type = \'mouse_trap\' THEN d.id END) AS mouse_traps,
                COUNT(DISTINCT CASE WHEN d.type = \'photo_trap\' THEN d.id END) AS photo_traps,
                COUNT(DISTINCT CASE WHEN d.type = \'gateway\'    THEN d.id END) AS gateways,
                COUNT(DISTINCT CASE WHEN d.status = \'offline\'  THEN d.id END) AS offline_count,
                COUNT(DISTINCT te.id) AS total_catches
            FROM buildings b
            LEFT JOIN floor_plans fp ON fp.building_id = b.id
            LEFT JOIN devices d ON d.floor_plan_id = fp.id AND d.deleted_at IS NULL
            LEFT JOIN trap_events te ON te.trap_id = d.id
            WHERE b.deleted_at IS NULL
            GROUP BY b.id
            ORDER BY b.created_at ASC
        ';

        $rows = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, fn () => $this->entityManager->getConnection()->fetchAllAssociative($sql)
        );

        return response()->json(['data' => array_map(
            fn (array $row) => [
                'id' => $row['id'],
                'branch_id' => $row['branch_id'],
                'name' => $row['name'],
                'address' => $row['address'],
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at'],
                'stats' => [
                    'mouse_traps' => (int) $row['mouse_traps'],
                    'photo_traps' => (int) $row['photo_traps'],
                    'gateways' => (int) $row['gateways'],
                    'offline_count' => (int) $row['offline_count'],
                    'total_catches' => (int) $row['total_catches'],
                ],
            ],
            $rows,
        )]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'branch_id' => ['required', 'uuid', 'exists:branches,id'],
            'name' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        $building = Building::create(
            id: Uuid::v7()->toRfc4122(),
            branchId: $request->input('branch_id'),
            name: $request->input('name'),
            address: $request->input('address'),
        );

        $this->buildings->save($building);
        Cache::forget(self::CACHE_KEY);

        return response()->json([
            'id' => $building->id,
            'branch_id' => $building->branchId,
            'name' => $building->name,
            'address' => $building->address,
            'created_at' => $building->createdAt->format(\DateTimeInterface::ATOM),
            'updated_at' => $building->createdAt->format(\DateTimeInterface::ATOM),
        ], 201);
    }

    public function destroy(string $id): JsonResponse
    {
        $building = $this->buildings->findById($id);

        if ($building === null) {
            return response()->json(['error' => 'Building not found'], 404);
        }

        $this->buildings->delete($building);
        Cache::forget(self::CACHE_KEY);

        return response()->json(null, 204);
    }
}
