<?php

use App\Models\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('api menu index returns only available items', function () {
    MenuItem::factory()->create(['is_available' => true]);
    MenuItem::factory()->create(['is_available' => false]);

    $response = $this->getJson('/api/menu');

    $response->assertOk();
    $response->assertJsonCount(1, 'data');
});
