<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_students_index_is_accessible(): void
    {
        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('Students');
    }

    public function test_students_listing_can_search_records(): void
    {
        Student::create([
            'name' => 'Search Match',
            'email' => 'match@example.com',
            'phone' => '555-1111',
            'course' => 'Computer Science',
        ]);

        Student::create([
            'name' => 'Other Student',
            'email' => 'other@example.com',
            'phone' => '555-2222',
            'course' => 'Mathematics',
        ]);

        $this->get(route('students.index', ['search' => 'Computer Science']))
            ->assertOk()
            ->assertSee('Search Match')
            ->assertDontSee('Other Student');
    }

    public function test_student_can_be_created(): void
    {
        $this->post(route('students.store'), [
            'name' => 'Alice Student',
            'email' => 'alice@example.com',
            'phone' => '555-0101',
            'course' => 'Computer Science',
        ])
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', [
            'email' => 'alice@example.com',
            'course' => 'Computer Science',
        ]);
    }

    public function test_student_creation_requires_valid_data(): void
    {
        $this->from(route('students.create'))
            ->post(route('students.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'phone' => '',
                'course' => '',
            ])
            ->assertRedirect(route('students.create'))
            ->assertSessionHasErrors(['name', 'email', 'phone', 'course']);
    }

    public function test_student_can_be_updated_and_deleted(): void
    {
        $student = Student::create([
            'name' => 'Bob Student',
            'email' => 'bob@example.com',
            'phone' => '555-0102',
            'course' => 'Mathematics',
        ]);

        $this->put(route('students.update', $student), [
            'name' => 'Robert Student',
            'email' => 'robert@example.com',
            'phone' => '555-0103',
            'course' => 'Physics',
        ])
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Robert Student',
            'email' => 'robert@example.com',
        ]);

        $this->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}
