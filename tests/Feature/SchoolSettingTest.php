<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\SchoolSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SchoolSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_school_identity_settings()
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.settings.update'), [
                'school_name' => 'SMA Contoh',
                'address' => 'Jl. Pendidikan No. 1',
                'phone' => '021123456',
                'email' => 'info@contoh.sch.id',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertDatabaseHas('school_settings', [
            'id' => 1,
            'school_name' => 'SMA Contoh',
            'address' => 'Jl. Pendidikan No. 1',
            'phone' => '021123456',
            'email' => 'info@contoh.sch.id',
        ]);
    }

    public function test_school_name_is_required()
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.settings.update'), [
                'school_name' => '',
            ])
            ->assertSessionHasErrors('school_name');

        $this->assertDatabaseCount('school_settings', 0);
    }

    public function test_existing_school_settings_are_updated_regardless_of_id()
    {
        SchoolSetting::forceCreate([
            'id' => 6,
            'school_name' => 'Nama Lama',
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('admin.settings.update'), [
                'school_name' => 'EduTest',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertDatabaseHas('school_settings', [
            'id' => 6,
            'school_name' => 'EduTest',
        ]);
        $this->assertDatabaseCount('school_settings', 1);
    }

    public function test_student_login_uses_existing_school_branding()
    {
        SchoolSetting::forceCreate([
            'id' => 6,
            'school_name' => 'EduTest',
        ]);

        $this->get('/')
            ->assertInertia(function (Assert $page) {
                $page->component('Student/Login/Index')
                    ->where('school.name', 'EduTest');
            });
    }
}
