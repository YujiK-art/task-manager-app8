<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
// use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CategoryControllerTest extends TestCase
{
    use DatabaseMigrations;
    // use RefreshDatabase;

    // /** @test */
    // public function ttt(): void
    // // public function ユーザーはカテゴリー一覧を取得できる(): void
    // {
    //     $response = $this->get('/');

    //     $response->assertStatus(200);
    //     // // Arrange
    //     // $user = User::factory()->create();
    //     // Category::factory()->count(3)->create();

    //     // // Act
    //     // $response = $this->actingAs($user)->get(route('categories.index'));

    //     // // Assert
    //     // $response->assertStatus(200);
    //     // $response->assertViewHas('categories');
    // }

    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
