<?php

namespace Tests\Feature\Http\Controllers;

use App\Enums\Difficulty;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_users_only_get_matching_courses_they_own(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $user->courses()->create($this->courseAttributes('Laravel Basics'));
        $user->courses()->create($this->courseAttributes('PHP Fundamentals', 'Laravel course description'));
        $otherUser->courses()->create($this->courseAttributes('Laravel Advanced'));

        $response = $this->actingAs($user)
            ->getJson(route('courses.search', ['query' => 'Laravel']));

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Basics'])
            ->assertJsonMissing(['name' => 'PHP Fundamentals'])
            ->assertJsonMissing(['name' => 'Laravel Advanced']);
    }

    public function test_admins_get_matching_courses_from_all_users(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();

        $admin->courses()->create($this->courseAttributes('Laravel Admin'));
        $user->courses()->create($this->courseAttributes('Laravel User'));

        $response = $this->actingAs($admin)
            ->getJson(route('courses.search', ['query' => 'Laravel']));

        $response->assertOk()
            ->assertJsonCount(2)
            ->assertJsonFragment(['name' => 'Laravel Admin'])
            ->assertJsonFragment(['name' => 'Laravel User']);
    }

    public function test_search_parameter_supports_the_fetch_endpoint(): void
    {
        $user = User::factory()->create();
        $user->courses()->create($this->courseAttributes('Laravel Fetch'));

        $response = $this->actingAs($user)
            ->getJson(route('courses.search', ['search' => 'Fetch']));

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Fetch']);
    }

    public function test_search_requires_a_query(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson(route('courses.search'));

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('query');
    }

    /**
     * @return array{name: string, description: string, duration: int, fee: int, difficulty: string, is_active: bool}
     */
    private function courseAttributes(string $name, string $description = ''): array
    {
        return [
            'name' => $name,
            'description' => $description,
            'duration' => 4,
            'fee' => 100,
            'difficulty' => Difficulty::EASY->value,
            'is_active' => true,
        ];
    }
}
