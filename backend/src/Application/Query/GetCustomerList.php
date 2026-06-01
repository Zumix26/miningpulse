<?php

declare(strict_types=1);

namespace App\Query;

use App\DTO\CustomerResponseDTO;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityManagerInterface;
use Domain\Enum\Status\CustomerStatus;

final readonly class GetCustomerList
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    /**
     * @return CustomerResponseDTO[]
     *
     * @throws Exception
     */
    public function execute(): array
    {
        $sql = '
            SELECT id, name, email, status
            FROM customers
            ORDER BY created_at DESC
        ';

        $rows = $this->entityManager->getConnection()->fetchAllAssociative($sql);

        return array_map(
            fn (array $row): CustomerResponseDTO => new CustomerResponseDTO(
                id: $row['id'],
                name: $row['name'],
                email: $row['email'],
                status: CustomerStatus::from($row['status']),
            ),
            $rows,
        );
    }
}
