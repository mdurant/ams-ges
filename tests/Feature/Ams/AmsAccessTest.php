<?php

namespace Tests\Feature\Ams;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Location;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AmsAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_dashboard_and_assets(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('ams-admin');

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/ams/assets')
            ->assertOk();
    }

    public function test_requester_cannot_access_asset_management(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $requester = User::factory()->create();
        $requester->assignRole('requester');

        $this->actingAs($requester)
            ->get('/ams/assets')
            ->assertForbidden();
    }

    public function test_ticket_belongs_to_asset_and_requester(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $user = User::factory()->create();
        $category = AssetCategory::query()->create(['name' => 'Equipos', 'code' => 'EQ']);
        $location = Location::query()->create(['name' => 'Planta', 'code' => 'PLT']);
        $asset = Asset::query()->create([
            'asset_category_id' => $category->id,
            'location_id' => $location->id,
            'code' => 'ACT-001',
            'name' => 'Bomba hidráulica',
            'status' => 'active',
            'criticality' => 'high',
        ]);

        $ticket = Ticket::query()->create([
            'asset_id' => $asset->id,
            'requester_id' => $user->id,
            'folio' => 'TK-TEST',
            'title' => 'Fuga detectada',
            'description' => 'Se detecta fuga en línea de presión.',
            'priority' => 'critical',
            'status' => 'open',
        ]);

        $this->assertTrue($ticket->asset->is($asset));
        $this->assertTrue($ticket->requester->is($user));
    }
}
