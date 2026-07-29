<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_records_page_loads(): void
    {
        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('Student Records');
    }

    public function test_guest_is_redirected_to_login_from_add_student_page(): void
    {
        $this->get(route('students.create'))
            ->assertRedirect(route('login'));
    }

    public function test_guest_is_redirected_to_login_when_posting_a_student(): void
    {
        $this->post(route('students.store'), [
            'student_number' => '2026-00122',
            'full_name' => 'Skyler Aquino',
            'email' => 'skyler.aquino@example.test',
            'course' => 'Bachelor of Science in Information Technology',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('students', 0);
    }

    public function test_authenticated_user_can_open_add_student_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('students.create'))
            ->assertOk()
            ->assertSee('Add New Student')
            ->assertSee('Save Student');
    }

    public function test_login_returns_guest_to_the_intended_add_student_page(): void
    {
        $user = User::factory()->create();

        $this->get(route('students.create'))
            ->assertRedirect(route('login'));

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('students.create'));
    }

    public function test_a_valid_student_can_be_created(): void
    {
        $student = [
            'student_number' => '2026-00123',
            'full_name' => 'Morgan Reyes',
            'email' => 'morgan.reyes@example.test',
            'course' => 'Bachelor of Science in Information Technology',
        ];

        $this->actingAs(User::factory()->create())
            ->post(route('students.store'), $student)
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('success', 'Student registered successfully.');

        $this->assertDatabaseHas('students', $student);
    }

    public function test_required_fields_produce_validation_errors(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('students.store'), [])
            ->assertSessionHasErrors([
                'student_number',
                'full_name',
                'email',
                'course',
            ]);
    }

    public function test_invalid_email_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('students.store'), [
                'student_number' => '2026-00124',
                'full_name' => 'Jamie Santos',
                'email' => 'not-an-email',
                'course' => 'Bachelor of Science in Computer Science',
            ])->assertSessionHasErrors('email');
    }

    public function test_duplicate_student_number_is_rejected(): void
    {
        Student::create([
            'student_number' => '2026-00125',
            'full_name' => 'Avery Cruz',
            'email' => 'avery.cruz@example.test',
            'course' => 'Bachelor of Science in Information Systems',
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('students.store'), [
                'student_number' => '2026-00125',
                'full_name' => 'Taylor Garcia',
                'email' => 'taylor.garcia@example.test',
                'course' => 'Bachelor of Science in Computer Science',
            ])->assertSessionHasErrors('student_number');

        $this->assertDatabaseCount('students', 1);
    }

    public function test_duplicate_email_address_is_rejected(): void
    {
        Student::create([
            'student_number' => '2026-00126',
            'full_name' => 'Casey Mendoza',
            'email' => 'casey.mendoza@example.test',
            'course' => 'Bachelor of Science in Information Technology',
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('students.store'), [
                'student_number' => '2026-00127',
                'full_name' => 'Jordan Ramos',
                'email' => 'casey.mendoza@example.test',
                'course' => 'Bachelor of Science in Information Systems',
            ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('students', 1);
    }

    public function test_student_data_appears_on_the_records_page(): void
    {
        Student::create([
            'student_number' => '2026-00128',
            'full_name' => 'Riley Navarro',
            'email' => 'riley.navarro@example.test',
            'course' => 'Bachelor of Science in Computer Science',
        ]);

        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('2026-00128')
            ->assertSee('Riley Navarro')
            ->assertSee('riley.navarro@example.test')
            ->assertSee('Bachelor of Science in Computer Science');
    }

    public function test_guest_navigation_and_page_hide_student_creation_actions(): void
    {
        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('Log in')
            ->assertSee('Register')
            ->assertDontSee('href="'.route('students.create').'"', false)
            ->assertDontSee('Add New Student')
            ->assertDontSee('Add First Student');
    }

    public function test_authenticated_navigation_and_page_show_student_creation_actions(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('href="'.route('students.create').'"', false)
            ->assertSee('Add Student')
            ->assertSee('Add New Student')
            ->assertDontSee('href="'.route('login').'"', false)
            ->assertDontSee('href="'.route('register').'"', false);
    }

    public function test_student_records_are_shared_between_authenticated_users(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $this->actingAs($userA)
            ->post(route('students.store'), [
                'student_number' => '2026-00129',
                'full_name' => 'Parker Dela Cruz',
                'email' => 'parker.delacruz@example.test',
                'course' => 'Bachelor of Science in Information Systems',
            ])
            ->assertRedirect(route('students.index'));

        $this->actingAs($userB)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('Parker Dela Cruz')
            ->assertSee('2026-00129');

        $this->actingAs($userB)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('1 student registered')
            ->assertSee('Parker Dela Cruz');
    }

    public function test_root_url_redirects_to_student_records(): void
    {
        $this->get('/')
            ->assertRedirect('/students');
    }
}
