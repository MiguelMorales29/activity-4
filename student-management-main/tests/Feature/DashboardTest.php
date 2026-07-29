<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_open_the_campus_records_dashboard(): void
    {
        $user = User::factory()->create(['name' => 'Sam Rivera']);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Campus Records')
            ->assertSee('Welcome back, Sam Rivera')
            ->assertSee('Student Records')
            ->assertSee('Add New Student');
    }

    public function test_dashboard_shows_the_correct_student_count(): void
    {
        $user = User::factory()->create();

        Student::create([
            'student_number' => '2026-01001',
            'full_name' => 'Alex Flores',
            'email' => 'alex.flores@example.test',
            'course' => 'Bachelor of Science in Information Technology',
        ]);

        Student::create([
            'student_number' => '2026-01002',
            'full_name' => 'Cameron Lim',
            'email' => 'cameron.lim@example.test',
            'course' => 'Bachelor of Science in Computer Science',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('2 students registered');
    }

    public function test_dashboard_shows_only_the_five_newest_students(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 6) as $number) {
            Student::forceCreate([
                'student_number' => sprintf('2026-020%02d', $number),
                'full_name' => "Directory Student {$number}",
                'email' => "directory.student{$number}@example.test",
                'course' => 'Bachelor of Science in Information Systems',
                'created_at' => now()->subMinutes(6 - $number),
                'updated_at' => now()->subMinutes(6 - $number),
            ]);
        }

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSeeInOrder([
                'Directory Student 6',
                'Directory Student 5',
                'Directory Student 4',
                'Directory Student 3',
                'Directory Student 2',
            ])
            ->assertDontSee('Directory Student 1');
    }

    public function test_dashboard_shows_an_empty_state_without_students(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('No student records yet.');
    }

    public function test_guest_student_navigation_shows_only_guest_account_links(): void
    {
        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('Log in')
            ->assertSee('Register')
            ->assertDontSee('href="'.route('students.create').'"', false)
            ->assertDontSee('Add Student')
            ->assertDontSee('Dashboard')
            ->assertDontSee('Profile')
            ->assertDontSee('Log out');
    }

    public function test_authenticated_student_navigation_shows_account_links_and_hides_guest_links(): void
    {
        $user = User::factory()->create(['name' => 'Jordan Villanueva']);

        $this->actingAs($user)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Jordan Villanueva')
            ->assertSee('Profile')
            ->assertSee('Log out')
            ->assertSee('href="'.route('students.create').'"', false)
            ->assertSee('Add Student')
            ->assertSee('action="'.route('logout').'"', false)
            ->assertDontSee('href="'.route('login').'"', false)
            ->assertDontSee('href="'.route('register').'"', false);
    }
}
