<?php

namespace Tests\Feature;

use App\Models\Professor;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\ProfessorAccessSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ProfessorTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_administrator_can_register_view_edit_and_delete_a_professor(): void
    {
        $this->actingAs($this->administrator());
        $account = User::factory()->create();
        $otherRole = Role::create(['name' => 'Estudiante']);
        $account->roles()->attach($otherRole);
        $data = Professor::factory()->for($account)->raw(['cip' => ' e-8-1234 ']);

        $this->get(route('dashboard'))->assertOk()->assertSee('Administrar profesores');
        $this->get(route('professors.create'))->assertOk()->assertSee($account->email);
        $this->post(route('professors.store'), $data)->assertRedirectToRoute('professors.index');

        $professor = Professor::where('cip', 'E-8-1234')->firstOrFail();
        $this->assertNull($professor->middle_name);
        $this->assertNull($professor->second_surname);
        $this->assertTrue($account->roles()->where('name', 'Profesor')->exists());
        $this->assertTrue($account->roles()->whereHas('permissions', fn ($query) => $query->where('name', 'ver_libros'))->exists());

        $this->get(route('professors.index'))->assertOk()->assertSee('E-8-1234');
        $this->get(route('professors.show', $professor))->assertOk()->assertSee($account->email);
        $this->get(route('professors.edit', $professor))->assertOk()->assertSee($account->email);
        $this->put(route('professors.update', $professor), array_replace($data, [
            'department' => 'Facultad de Ciencias',
            'specialty' => 'Matemática',
            'middle_name' => 'Elena',
            'second_surname' => 'Díaz',
        ]))->assertRedirectToRoute('professors.index');

        $this->assertDatabaseHas('professors', [
            'id' => $professor->id,
            'department' => 'Facultad de Ciencias',
            'specialty' => 'Matemática',
            'middle_name' => 'Elena',
            'second_surname' => 'Díaz',
        ]);

        $this->delete(route('professors.destroy', $professor))->assertRedirectToRoute('professors.index');
        $this->assertModelMissing($professor);
        $this->assertModelExists($account);
        $this->assertTrue($account->roles()->whereKey($otherRole->id)->exists());
        $this->assertFalse($account->roles()->where('name', 'Profesor')->exists());
        $this->get(route('professors.show', $professor))->assertNotFound();
    }

    public function test_reassigning_the_profile_transfers_the_professor_role(): void
    {
        $this->actingAs($this->administrator());
        $previousAccount = User::factory()->create();
        $newAccount = User::factory()->create();
        $data = Professor::factory()->for($previousAccount)->raw();

        $this->post(route('professors.store'), $data)->assertRedirectToRoute('professors.index');
        $professor = $previousAccount->professor()->firstOrFail();

        $this->put(route('professors.update', $professor), array_replace($data, ['user_id' => $newAccount->id]))
            ->assertRedirectToRoute('professors.index');

        $this->assertTrue($professor->refresh()->user->is($newAccount));
        $this->assertTrue($newAccount->roles()->where('name', 'Profesor')->exists());
        $this->assertFalse($previousAccount->roles()->where('name', 'Profesor')->exists());
    }

    public function test_duplicate_cip_and_linked_account_are_rejected_on_create_and_update(): void
    {
        $this->actingAs($this->administrator());
        $existing = Professor::factory()->create(['cip' => 'PE-123-456']);
        $other = Professor::factory()->create();
        $data = Professor::factory()->for($existing->user)->raw(['cip' => ' pe-123-456 ']);

        $this->postJson(route('professors.store'), $data)->assertUnprocessable()->assertJsonValidationErrors(['cip', 'user_id']);
        $this->putJson(route('professors.update', $other), $data)->assertUnprocessable()->assertJsonValidationErrors(['cip', 'user_id']);
        $this->assertDatabaseCount('professors', 2);
    }

    public function test_birth_date_and_required_fields_are_validated(): void
    {
        $this->actingAs($this->administrator());
        $this->postJson(route('professors.store'), ['birth_date' => '2030-02-30'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['user_id', 'cip', 'first_name', 'first_surname', 'birth_date', 'department', 'specialty'])
            ->assertJsonMissingValidationErrors(['middle_name', 'second_surname']);
    }

    public function test_database_rejects_duplicate_cip(): void
    {
        $professor = Professor::factory()->create();

        $this->expectException(UniqueConstraintViolationException::class);
        Professor::factory()->create(['cip' => $professor->cip]);
    }

    public function test_database_rejects_reusing_a_linked_account(): void
    {
        $professor = Professor::factory()->create();

        $this->expectException(UniqueConstraintViolationException::class);
        Professor::factory()->for($professor->user)->create();
    }

    public function test_linked_account_cannot_be_deleted(): void
    {
        $admin = $this->administrator();
        $admin->roles()->firstOrFail()->permissions()->create(['name' => 'gestionar_usuarios']);
        $professor = Professor::factory()->create();

        $this->actingAs($admin)->delete(route('users.destroy', $professor->user))
            ->assertRedirectToRoute('users.index')->assertSessionHas('error');
        $this->assertModelExists($professor->user);

        $this->expectException(QueryException::class);
        $professor->user->delete();
    }

    public function test_guests_and_professors_cannot_manage_profiles(): void
    {
        $this->seed(ProfessorAccessSeeder::class);
        $professor = Professor::factory()->create();
        $professor->user->roles()->attach(Role::where('name', 'Profesor')->firstOrFail());

        $this->get(route('professors.index'))->assertRedirectToRoute('login');

        $this->actingAs($professor->user);
        $this->get(route('books.index'))->assertOk();
        $this->get(route('professors.index'))->assertForbidden();
        $this->get(route('professors.create'))->assertForbidden();
        $this->get(route('professors.show', $professor))->assertForbidden();
        $this->get(route('professors.edit', $professor))->assertForbidden();
        $this->post(route('professors.store'))->assertForbidden();
        $this->put(route('professors.update', $professor))->assertForbidden();
        $this->delete(route('professors.destroy', $professor))->assertForbidden();
        $this->assertModelExists($professor);
    }

    private function administrator(): User
    {
        $role = Role::create(['name' => 'Administrador']);
        $this->seed(ProfessorAccessSeeder::class);
        $administrator = User::factory()->create();
        $administrator->roles()->attach($role);

        return $administrator;
    }
}
