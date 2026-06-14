<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Location;
use App\Models\SparePart;
use App\Models\Supplier;
use App\Models\Ticket;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Database\Seeder;

class AmsSeeder extends Seeder
{
    public function run(): void
    {
        $category = AssetCategory::query()->firstOrCreate(
            ['code' => 'EQ-CRIT'],
            ['name' => 'Equipos críticos', 'description' => 'Activos operacionales de alta criticidad.']
        );

        $location = Location::query()->firstOrCreate(
            ['code' => 'SCL-HQ'],
            ['name' => 'Casa Matriz Santiago', 'address' => 'Santiago, Chile']
        );

        $supplier = Supplier::query()->firstOrCreate(
            ['name' => 'Proveedor Demo AMS'],
            ['contact_name' => 'Mesa de ayuda', 'email' => 'soporte@example.com', 'phone' => '+56 2 2000 0000']
        );

        $admin = User::query()->where('email', 'admin@ams-ges.local')->first()
            ?? User::query()->where('email', 'test@example.com')->first();

        $asset = Asset::query()->firstOrCreate(
            ['code' => 'AMS-0001'],
            [
                'asset_category_id' => $category->id,
                'location_id' => $location->id,
                'assigned_to' => $admin?->id,
                'name' => 'Compresor principal',
                'serial_number' => 'SN-AMS-0001',
                'status' => 'active',
                'criticality' => 'critical',
                'notes' => 'Activo inicial para validar el flujo AMS.',
            ]
        );

        SparePart::query()->firstOrCreate(
            ['sku' => 'REP-0001'],
            [
                'supplier_id' => $supplier->id,
                'name' => 'Filtro industrial',
                'unit_cost' => 45000,
                'stock_current' => 8,
                'stock_min' => 3,
            ]
        );

        if ($admin) {
            $ticket = Ticket::query()->firstOrCreate(
                ['folio' => 'TK-000001'],
                [
                    'asset_id' => $asset->id,
                    'requester_id' => $admin->id,
                    'assignee_id' => $admin->id,
                    'title' => 'Ruido anormal en equipo',
                    'description' => 'Se reporta vibración y ruido fuera de rango operacional.',
                    'priority' => 'high',
                    'status' => 'triage',
                    'sla_due_at' => now()->addHours(24),
                ]
            );

            WorkOrder::query()->firstOrCreate(
                ['folio' => 'OT-000001'],
                [
                    'ticket_id' => $ticket->id,
                    'asset_id' => $asset->id,
                    'assigned_to' => $admin->id,
                    'type' => 'corrective',
                    'status' => 'scheduled',
                    'scheduled_at' => now()->addDay(),
                    'summary' => 'Inspección de vibración y ajuste preventivo.',
                ]
            );
        }
    }
}
