<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Iranyitoszam;

class ZipControllerTest extends TestCase
{

    public function test_index_returns_zips()
    {
        Iranyitoszam::factory()->create(['name' => '2120']);
        Iranyitoszam::factory()->create(['name' => '2112']);

        $response = $this->getJson('/api/zips');

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => '2120'])
            ->assertJsonFragment(['name' => '2112']);

        
     }
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
