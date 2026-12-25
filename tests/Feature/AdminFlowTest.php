<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_non_admin_cannot_access_admin_panel(): void
    {
        $buyer = User::where('role', 'pelanggan')->firstOrFail();

        $this->actingAs($buyer)
            ->get('/admin')
            ->assertRedirect('/login');
    }

    public function test_admin_can_view_dashboard_and_update_order_tracking(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $order = Order::firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Dashboard Toko');

        $this->actingAs($admin)->patch('/admin/pesanan/'.$order->id.'/status', [
            'status' => Order::STATUS_DIKIRIM,
            'courier' => 'JNE',
            'service' => 'Reguler',
            'tracking_number' => 'JNE-NEW-9988',
        ])->assertRedirect();

        $this->assertEquals(Order::STATUS_DIKIRIM, $order->fresh()->status);
        $this->assertEquals('JNE-NEW-9988', $order->shipment->fresh()->tracking_number);
    }
}
