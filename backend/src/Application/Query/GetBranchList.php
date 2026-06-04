<?php

declare(strict_types=1);

namespace App\Query;

use App\DTO\BranchResponseDTO;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityManagerInterface;

final readonly class GetBranchList
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    /**
     * @return BranchResponseDTO[]
     *
     * @throws Exception
     */
    public function execute(?string $customerId = null): array
    {
        $sql = 'SELECT id, customer_id, name, created_at FROM branches WHERE deleted_at IS NULL';
        $params = [];

        if ($customerId !== null) {
            $sql .= ' AND customer_id = :customerId';
            $params['customerId'] = $customerId;
        }

        $sql .= ' ORDER BY created_at ASC';

        $rows = $this->entityManager->getConnection()->fetchAllAssociative($sql, $params);

        return array_map(
            fn (array $row): BranchResponseDTO => new BranchResponseDTO(
                id: $row['id'],
                customerId: $row['customer_id'],
                name: $row['name'],
                createdAt: $row['created_at'],
            ),
            $rows,
        );
    }
}
