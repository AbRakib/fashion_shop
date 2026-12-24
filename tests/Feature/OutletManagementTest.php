<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    (require database_path('migrations/2026_12_24_000000_create_outlets_table.php'))->up();
    $this->actingAs(new User(['name' => 'Admin']));
});

test('an authenticated user can create update and delete an outlet', function () {
    $data = [
        'name' => 'City Outlet', 'address' => 'Main Street', 'phone' => '0123456789',
        'shopping_hours' => '9 AM - 9 PM', 'weekly_closed_day' => 'Friday',
        'map_link' => 'https://maps.example.com/location',
    ];

    $this->post(route('backend.outlets.store'), $data)->assertRedirect(route('backend.outlets.index'));
    $id = DB::table('outlets')->value('id');
    $this->assertDatabaseHas('outlets', ['id' => $id, 'status' => 1]);
    DB::table('outlets')->where('id', $id)->update(['status' => 0]);
    $this->get(route('backend.outlets.index'))->assertOk()->assertSee('City Outlet');
    $this->get(route('backend.outlets.edit', $id))->assertOk()->assertSee('City Outlet');
    $this->put(route('backend.outlets.update', $id), array_merge($data, ['name' => 'New Name']))->assertRedirect();
    $this->assertDatabaseHas('outlets', ['id' => $id, 'name' => 'New Name', 'status' => 0]);
    $this->delete(route('backend.outlets.destroy', $id))->assertRedirect();
    $this->assertDatabaseHas('outlets', ['id' => $id, 'deleted' => 1]);
    $this->get(route('backend.outlets.edit', $id))->assertNotFound();
});

test('outlet data is validated and admin routes require authentication', function () {
    $this->post(route('backend.outlets.store'), [])->assertSessionHasErrors(['name', 'address', 'phone', 'shopping_hours', 'weekly_closed_day', 'map_link']);
    auth()->logout();
    $this->get(route('backend.outlets.index'))->assertRedirect(route('login'));
});


test('ajax outlet submissions return JSON and validation errors', function () {
    $data = [
        'name' => 'City Outlet', 'address' => 'Main Street', 'phone' => '0123456789',
        'shopping_hours' => '9 AM - 9 PM', 'weekly_closed_day' => 'Friday',
        'map_link' => 'https://maps.example.com/location',
    ];
    $this->postJson(route('backend.outlets.store'), [])->assertUnprocessable()->assertJsonValidationErrors(['name', 'map_link']);
    $this->postJson(route('backend.outlets.store'), $data)->assertCreated()->assertJsonPath('message', 'Outlet created successfully.');
    $id = DB::table('outlets')->value('id');
    $this->putJson(route('backend.outlets.update', $id), array_merge($data, ['name' => 'Updated Outlet']))->assertOk()->assertJsonPath('message', 'Outlet updated successfully.');
    $this->assertDatabaseHas('outlets', ['id' => $id, 'name' => 'Updated Outlet']);
});

test('the storefront shows only active outlets', function () {
    $data = [
        'name' => 'City Outlet', 'address' => 'Main Street', 'phone' => '0123456789',
        'shopping_hours' => '9 AM - 9 PM', 'weekly_closed_day' => 'Friday',
        'map_link' => 'https://maps.example.com/location', 'status' => 1, 'deleted' => 0,
    ];
    DB::table('outlets')->insert($data);
    DB::table('outlets')->insert(array_merge($data, ['name' => 'Inactive Outlet', 'status' => 0]));
    DB::table('outlets')->insert(array_merge($data, ['name' => 'Deleted Outlet', 'deleted' => 1]));

    $this->get(route('frontend.outlets'))->assertOk()
        ->assertSee('City Outlet')->assertSee('Main Street')->assertSee('0123456789')
        ->assertSee('9 AM - 9 PM')->assertSee('Friday')->assertSee('https://maps.example.com/location')
        ->assertDontSee('Inactive Outlet')->assertDontSee('Deleted Outlet')->assertDontSee('(Demo)');
});

test('the storefront shows an empty state when there are no outlets', function () {
    $this->get(route('frontend.outlets'))->assertOk()->assertSee('No outlets are currently available.');
});
