<?php

use App\Services\Backend\DashboardService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-23 12:00:00'));
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->dateTime('order_date')->nullable();
        $table->dateTime('created_at')->nullable();
        $table->decimal('total', 12, 2);
        $table->integer('deleted')->default(0);
    });
});

afterEach(function () {
    Schema::dropIfExists('orders');
    $this->travelBack();
});

test('sales overview groups days and compares adjacent thirty day periods', function () {
    DB::table('orders')->insert([
        ['order_date' => '2026-11-24 00:00:00', 'created_at' => null, 'total' => 100, 'deleted' => 0],
        ['order_date' => '2026-12-23 10:00:00', 'created_at' => null, 'total' => 200, 'deleted' => 0],
        ['order_date' => null, 'created_at' => '2026-12-23 11:00:00', 'total' => 50, 'deleted' => 0],
        ['order_date' => '2026-10-25 00:00:00', 'created_at' => null, 'total' => 100, 'deleted' => 0],
        ['order_date' => '2026-11-23 23:59:59', 'created_at' => null, 'total' => 75, 'deleted' => 0],
        ['order_date' => '2026-10-24 23:59:59', 'created_at' => null, 'total' => 900, 'deleted' => 0],
        ['order_date' => '2026-12-24 00:00:00', 'created_at' => null, 'total' => 900, 'deleted' => 0],
        ['order_date' => '2026-12-23 10:00:00', 'created_at' => null, 'total' => 900, 'deleted' => 1],
    ]);
    $data = (new DashboardService)->getSalesOverview();
    expect($data['days'])->toHaveCount(30)
        ->and($data['total'])->toEqual(350)
        ->and($data['change'])->toEqual(100)
        ->and($data['days'][29]['total'])->toEqual(250)
        ->and($data['days'][1]['total'])->toEqual(0);
});

test('sales overview handles empty and zero comparison periods', function () {
    $service = new DashboardService;
    $data = $service->getSalesOverview();
    expect($data['total'])->toEqual(0)
        ->and($data['change'])->toEqual(0)
        ->and($data['axis_max'])->toBeGreaterThan(0);
    DB::table('orders')->insert(['order_date' => '2026-12-23', 'total' => 20]);
    expect($service->getSalesOverview()['change'])->toBeNull();
});
