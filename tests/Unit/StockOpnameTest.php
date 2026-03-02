<?php

namespace Tests\Unit;

use App\Models\StockOpname;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockOpnameTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_stock_opname()
    {
        $user = User::factory()->create();
        $opname = StockOpname::create([
            'user_id' => $user->id,
            'tanggal' => now(),
            'catatan' => 'Test catatan',
            'status'  => 'draft',
        ]);
        $this->assertDatabaseHas('stock_opnames', [
            'id' => $opname->id,
            'catatan' => 'Test catatan',
        ]);
    }

    public function test_can_soft_delete_stock_opname()
    {
        $user = User::factory()->create();
        $opname = StockOpname::create([
            'user_id' => $user->id,
            'tanggal' => now(),
            'catatan' => 'Soft delete test',
            'status'  => 'draft',
        ]);
        $opname->delete();
        $this->assertSoftDeleted('stock_opnames', [
            'id' => $opname->id,
        ]);
    }

    public function test_can_restore_soft_deleted_stock_opname()
    {
        $user = User::factory()->create();
        $opname = StockOpname::create([
            'user_id' => $user->id,
            'tanggal' => now(),
            'catatan' => 'Restore test',
            'status'  => 'draft',
        ]);
        $opname->delete();
        $opname->restore();
        $this->assertDatabaseHas('stock_opnames', [
            'id' => $opname->id,
            'catatan' => 'Restore test',
            'deleted_at' => null,
        ]);
    }
}
