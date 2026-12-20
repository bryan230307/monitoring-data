<?php

use App\Models\User;

test('authenticated users can render the products page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/products');

    $response->assertSee('Products')
        ->assertSeeText('Nama tabel: products');
});

test('products data endpoint returns a datatables response', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
        ->get(route('products.data'));

    $response->assertOk()->assertJsonStructure([
        'draw',
        'recordsTotal',
        'recordsFiltered',
        'data',
    ]);
});
