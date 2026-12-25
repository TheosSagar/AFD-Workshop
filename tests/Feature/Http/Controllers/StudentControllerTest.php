<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_only_returns_the_student_view(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('students.index'));

        $response->assertOk()
            ->assertViewIs('student.list');
    }

    public function test_data_endpoint_returns_five_students_on_the_first_page(): void
    {
        $user = User::factory()->create();

        $this->createStudents(6);

        $response = $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 1]));

        $response->assertOk()
            ->assertJsonCount(5, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2);
    }

    public function test_data_endpoint_returns_remaining_student_on_the_second_page(): void
    {
        $user = User::factory()->create();

        $this->createStudents(6);

        $response = $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 2]));

        $response->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2);
    }

    public function test_data_endpoint_searches_and_starts_on_page_one(): void
    {
        $user = User::factory()->create();

        Student::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '9800000001',
        ]);
        Student::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '9800000002',
        ]);

        $response = $this->actingAs($user)
            ->getJson(route('students.data', [
                'search' => 'john',
                'page' => 1,
            ]));

        $response->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.name', 'John Doe')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1);
    }

    public function test_data_endpoint_validates_the_page_number(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 0]));

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('page');
    }

    private function createStudents(int $count): void
    {
        for ($number = 1; $number <= $count; $number++) {
            Student::create([
                'name' => "Student {$number}",
                'email' => "student{$number}@example.com",
                'phone' => "980000{$number}",
            ]);
        }
    }
}
