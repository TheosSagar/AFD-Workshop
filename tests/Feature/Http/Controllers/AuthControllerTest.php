<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_linked_student_record(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Jack',
            'email' => 'jack@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::query()->where('email', 'jack@example.com')->firstOrFail();

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('students', [
            'name' => 'Jack',
            'email' => 'jack@example.com',
            'phone' => null,
            'user_id' => $user->id,
        ]);
    }

    public function test_registration_links_an_existing_student_with_the_same_email(): void
    {
        $student = Student::create([
            'name' => 'Jack Student',
            'email' => 'jack@example.com',
            'phone' => '1234567890',
        ]);

        $response = $this->post(route('register'), [
            'name' => 'Jack',
            'email' => 'jack@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::query()->where('email', 'jack@example.com')->firstOrFail();

        $response->assertRedirect(route('courses.index'));
        $this->assertDatabaseCount('students', 1);
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'email' => 'jack@example.com',
            'phone' => '1234567890',
            'user_id' => $user->id,
        ]);
    }
}
