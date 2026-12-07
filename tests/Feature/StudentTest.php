<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\StudentAccessSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_administrator_can_register_view_edit_and_delete_a_student(): void
    {
        $this->actingAs($this->administrator());
        $account = User::factory()->create();
        $data = Student::factory()->for($account)->raw(['cip' => ' e-8-1234 ']);

        $this->get(route('dashboard'))->assertOk()->assertSee('Administrar estudiantes');
        $this->get(route('students.create'))->assertOk()->assertSee($account->email);
        $this->post(route('students.store'), $data)->assertRedirectToRoute('students.index');

        $student = Student::where('cip', 'E-8-1234')->firstOrFail();
        $this->assertNull($student->middle_name);
        $this->assertNull($student->second_surname);
        $this->assertTrue($account->roles()->where('name', 'Estudiante')->exists());
        $this->assertTrue($account->roles()->whereHas('permissions', fn ($query) => $query->where('name', 'ver_libros'))->exists());

        $this->get(route('students.index'))->assertOk()->assertSee('E-8-1234');
        $this->get(route('students.show', $student))->assertOk()->assertSee($account->email);
        $this->get(route('students.edit', $student))->assertOk()->assertSee($account->email);
        $this->put(route('students.update', $student), array_replace($data, [
            'career' => 'Matemática',
            'middle_name' => 'Elena',
            'second_surname' => 'Díaz',
        ]))->assertRedirectToRoute('students.index');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'career' => 'Matemática',
            'middle_name' => 'Elena',
            'second_surname' => 'Díaz',
        ]);

        $this->delete(route('students.destroy', $student))->assertRedirectToRoute('students.index');
        $this->assertModelMissing($student);
        $this->assertModelExists($account);
        $this->assertFalse($account->roles()->where('name', 'Estudiante')->exists());
        $this->get(route('students.show', $student))->assertNotFound();
    }

    public function test_reassigning_the_profile_transfers_the_student_role(): void
    {
        $this->actingAs($this->administrator());
        $previousAccount = User::factory()->create();
        $newAccount = User::factory()->create();
        $data = Student::factory()->for($previousAccount)->raw();

        $this->post(route('students.store'), $data)->assertRedirectToRoute('students.index');
        $student = $previousAccount->student()->firstOrFail();

        $this->put(route('students.update', $student), array_replace($data, ['user_id' => $newAccount->id]))
            ->assertRedirectToRoute('students.index');

        $this->assertTrue($student->refresh()->user->is($newAccount));
        $this->assertTrue($newAccount->roles()->where('name', 'Estudiante')->exists());
        $this->assertFalse($previousAccount->roles()->where('name', 'Estudiante')->exists());
    }

    public function test_duplicate_cip_and_linked_account_are_rejected_on_create_and_update(): void
    {
        $this->actingAs($this->administrator());
        $existing = Student::factory()->create(['cip' => 'PE-123-456']);
        $other = Student::factory()->create();
        $data = Student::factory()->for($existing->user)->raw(['cip' => ' pe-123-456 ']);

        $this->postJson(route('students.store'), $data)->assertUnprocessable()->assertJsonValidationErrors(['cip', 'user_id']);
        $this->putJson(route('students.update', $other), $data)->assertUnprocessable()->assertJsonValidationErrors(['cip', 'user_id']);
        $this->assertDatabaseCount('students', 2);
    }

    public function test_birth_date_and_required_fields_are_validated(): void
    {
        $this->actingAs($this->administrator());
        $this->postJson(route('students.store'), ['birth_date' => '2030-02-30'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['user_id', 'cip', 'first_name', 'first_surname', 'birth_date', 'career'])
            ->assertJsonMissingValidationErrors(['middle_name', 'second_surname']);
    }

    public function test_database_rejects_duplicate_cip(): void
    {
        $student = Student::factory()->create();

        $this->expectException(UniqueConstraintViolationException::class);
        Student::factory()->create(['cip' => $student->cip]);
    }

    public function test_database_rejects_reusing_a_linked_account(): void
    {
        $student = Student::factory()->create();

        $this->expectException(UniqueConstraintViolationException::class);
        Student::factory()->for($student->user)->create();
    }

    public function test_linked_account_cannot_be_deleted(): void
    {
        $admin = $this->administrator();
        $admin->roles()->firstOrFail()->permissions()->create(['name' => 'gestionar_usuarios']);
        $student = Student::factory()->create();

        $this->actingAs($admin)->delete(route('users.destroy', $student->user))
            ->assertRedirectToRoute('users.index')->assertSessionHas('error');
        $this->assertModelExists($student->user);

        $this->expectException(QueryException::class);
        $student->user->delete();
    }

    public function test_guests_and_students_cannot_manage_profiles(): void
    {
        $this->seed(StudentAccessSeeder::class);
        $student = Student::factory()->create();
        $student->user->roles()->attach(Role::where('name', 'Estudiante')->firstOrFail());

        $this->get(route('students.index'))->assertRedirectToRoute('login');

        $this->actingAs($student->user);
        $this->get(route('students.index'))->assertForbidden();
        $this->get(route('students.create'))->assertForbidden();
        $this->get(route('students.show', $student))->assertForbidden();
        $this->get(route('students.edit', $student))->assertForbidden();
        $this->post(route('students.store'))->assertForbidden();
        $this->put(route('students.update', $student))->assertForbidden();
        $this->delete(route('students.destroy', $student))->assertForbidden();
        $this->assertModelExists($student);
    }

    private function administrator(): User
    {
        $role = Role::create(['name' => 'Administrador']);
        $this->seed(StudentAccessSeeder::class);
        $administrator = User::factory()->create();
        $administrator->roles()->attach($role);

        return $administrator;
    }
}
