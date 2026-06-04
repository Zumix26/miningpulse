<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Uid\Uuid;

final class DatabaseSeeder extends Seeder
{
    private const CUSTOMERS = 20;

    private const BRANCHES_PER_CUSTOMER = 3;

    private const BUILDINGS_PER_BRANCH = 3;

    private const FLOOR_PLANS_PER_BUILDING = 2;

    private const GATEWAYS_PER_BUILDING = 2;

    private const MOUSE_TRAPS_PER_BUILDING = 5;

    private const PHOTO_TRAPS_PER_BUILDING = 3;

    private const EVENTS_PER_MOUSE_TRAP = 4;

    public function run(): void
    {
        $now = now()->toDateTimeString();

        $customerIds = [];
        $branchIds = [];
        $buildingIds = [];
        $floorPlansByBuilding = [];

        // Customers
        $customers = [];
        for ($i = 0; $i < self::CUSTOMERS; $i++) {
            $id = Uuid::v7()->toRfc4122();
            $customers[] = [
                'id' => $id,
                'name' => fake('ru_RU')->company(),
                'email' => fake('ru_RU')->unique()->companyEmail(),
                'status' => fake('ru_RU')->randomElement(['active', 'inactive']),
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $customerIds[] = $id;
        }
        DB::table('customers')->insert($customers);

        // Branches
        $branches = [];
        foreach ($customerIds as $customerId) {
            for ($i = 0; $i < self::BRANCHES_PER_CUSTOMER; $i++) {
                $id = Uuid::v7()->toRfc4122();
                $branches[] = [
                    'id' => $id,
                    'customer_id' => $customerId,
                    'name' => fake('ru_RU')->city().' (филиал)',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $branchIds[] = $id;
            }
        }
        DB::table('branches')->insert($branches);

        // Buildings
        $buildings = [];
        foreach ($branchIds as $branchId) {
            for ($i = 0; $i < self::BUILDINGS_PER_BRANCH; $i++) {
                $id = Uuid::v7()->toRfc4122();
                $buildings[] = [
                    'id' => $id,
                    'branch_id' => $branchId,
                    'name' => fake('ru_RU')->randomElement(['ТЦ', 'БЦ', 'Склад', 'Производство', 'Офис']).' на '.fake('ru_RU')->streetAddress(),
                    'address' => fake('ru_RU')->address(),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $buildingIds[] = $id;
                $floorPlansByBuilding[$id] = [];
            }
        }
        DB::table('buildings')->insert($buildings);

        // Floor plans — сохраняем IDs по зданиям
        $floorPlans = [];
        foreach ($buildingIds as $buildingId) {
            for ($i = 1; $i <= self::FLOOR_PLANS_PER_BUILDING; $i++) {
                $id = Uuid::v7()->toRfc4122();
                $floorPlans[] = [
                    'id' => $id,
                    'building_id' => $buildingId,
                    'name' => "Этаж {$i}",
                    'file_path' => "floor-plans/placeholder-{$i}.jpg",
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $floorPlansByBuilding[$buildingId][] = $id;
            }
        }
        DB::table('floor_plans')->insert($floorPlans);

        // Gateways — размещаем на планах
        $devices = [];
        $gateways = [];
        foreach ($buildingIds as $buildingId) {
            $plans = $floorPlansByBuilding[$buildingId];
            for ($i = 0; $i < self::GATEWAYS_PER_BUILDING; $i++) {
                $id = Uuid::v7()->toRfc4122();
                $devices[] = [
                    'id' => $id,
                    'hardware_id' => $this->hardwareId('GW'),
                    'type' => 'gateway',
                    'status' => $this->deviceStatus(),
                    'last_seen_at' => fake('ru_RU')->dateTimeBetween('-7 days', 'now')->format('Y-m-d H:i:s'),
                    'floor_plan_id' => $plans[$i % count($plans)],
                    'x_coord' => round(fake('ru_RU')->randomFloat(2, 5, 95), 2),
                    'y_coord' => round(fake('ru_RU')->randomFloat(2, 5, 95), 2),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $gateways[] = ['id' => $id];
            }
        }
        DB::table('devices')->insert($devices);
        DB::table('gateways')->insert($gateways);

        // Mouse traps — размещаем на планах + собираем IDs для событий
        $devices = [];
        $mouseTraps = [];
        $mouseTrapIds = [];
        foreach ($buildingIds as $buildingId) {
            $plans = $floorPlansByBuilding[$buildingId];
            for ($i = 0; $i < self::MOUSE_TRAPS_PER_BUILDING; $i++) {
                $id = Uuid::v7()->toRfc4122();
                $devices[] = [
                    'id' => $id,
                    'hardware_id' => $this->hardwareId('MT'),
                    'type' => 'mouse_trap',
                    'status' => $this->deviceStatus(),
                    'last_seen_at' => fake('ru_RU')->dateTimeBetween('-7 days', 'now')->format('Y-m-d H:i:s'),
                    'floor_plan_id' => $plans[$i % count($plans)],
                    'x_coord' => round(fake('ru_RU')->randomFloat(2, 5, 95), 2),
                    'y_coord' => round(fake('ru_RU')->randomFloat(2, 5, 95), 2),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $mouseTraps[] = ['id' => $id];
                $mouseTrapIds[] = $id;
            }
        }
        DB::table('devices')->insert($devices);
        DB::table('mouse_traps')->insert($mouseTraps);

        // Photo traps — размещаем на планах
        $devices = [];
        $photoTraps = [];
        foreach ($buildingIds as $buildingId) {
            $plans = $floorPlansByBuilding[$buildingId];
            for ($i = 0; $i < self::PHOTO_TRAPS_PER_BUILDING; $i++) {
                $id = Uuid::v7()->toRfc4122();
                $devices[] = [
                    'id' => $id,
                    'hardware_id' => $this->hardwareId('PT'),
                    'type' => 'photo_trap',
                    'status' => $this->deviceStatus(),
                    'last_seen_at' => fake('ru_RU')->dateTimeBetween('-7 days', 'now')->format('Y-m-d H:i:s'),
                    'floor_plan_id' => $plans[$i % count($plans)],
                    'x_coord' => round(fake('ru_RU')->randomFloat(2, 5, 95), 2),
                    'y_coord' => round(fake('ru_RU')->randomFloat(2, 5, 95), 2),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $photoTraps[] = [
                    'id' => $id,
                    'last_photo_at' => fake('ru_RU')->optional(0.6)->dateTimeBetween('-30 days', 'now')?->format('Y-m-d H:i:s'),
                ];
            }
        }
        DB::table('devices')->insert($devices);
        DB::table('photo_traps')->insert($photoTraps);

        // Trap events — для части мышеловок генерируем срабатывания
        $events = [];
        foreach ($mouseTrapIds as $trapId) {
            if (fake('ru_RU')->boolean(70)) {
                $count = fake('ru_RU')->numberBetween(1, self::EVENTS_PER_MOUSE_TRAP);
                for ($i = 0; $i < $count; $i++) {
                    $events[] = [
                        'id' => Uuid::v7()->toRfc4122(),
                        'trap_id' => $trapId,
                        'caught_at' => fake('ru_RU')->dateTimeBetween('-90 days', 'now')->format('Y-m-d H:i:s'),
                        'battery_level' => fake('ru_RU')->numberBetween(10, 100),
                        'rssi' => fake('ru_RU')->numberBetween(-100, -40),
                        'metadata' => null,
                        'created_at' => $now,
                    ];
                }
            }
            if (count($events) >= 500) {
                DB::table('trap_events')->insert($events);
                $events = [];
            }
        }
        if (! empty($events)) {
            DB::table('trap_events')->insert($events);
        }

        $totalBuildings = self::CUSTOMERS * self::BRANCHES_PER_CUSTOMER * self::BUILDINGS_PER_BRANCH;

        $this->command->info('Seeded:');
        $this->command->info('  Customers:   '.self::CUSTOMERS);
        $this->command->info('  Branches:    '.(self::CUSTOMERS * self::BRANCHES_PER_CUSTOMER));
        $this->command->info('  Buildings:   '.$totalBuildings);
        $this->command->info('  Floor plans: '.($totalBuildings * self::FLOOR_PLANS_PER_BUILDING));
        $this->command->info('  Gateways:    '.($totalBuildings * self::GATEWAYS_PER_BUILDING));
        $this->command->info('  Mouse traps: '.($totalBuildings * self::MOUSE_TRAPS_PER_BUILDING));
        $this->command->info('  Photo traps: '.($totalBuildings * self::PHOTO_TRAPS_PER_BUILDING));
    }

    private function deviceStatus(): string
    {
        $rand = random_int(1, 100);

        return match (true) {
            $rand <= 60 => 'online',
            $rand <= 85 => 'offline',
            $rand <= 95 => 'verified',
            default => 'in_stock',
        };
    }

    private function hardwareId(string $prefix): string
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $suffix = '';
        for ($i = 0; $i < 10 - strlen($prefix); $i++) {
            $suffix .= $chars[random_int(0, strlen($chars) - 1)];
        }

        return $prefix.$suffix;
    }
}
