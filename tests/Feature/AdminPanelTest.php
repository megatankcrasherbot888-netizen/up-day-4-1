<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Course;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.index'))->assertRedirect(route('admin.login'));
    }

    public function test_regular_user_is_forbidden_from_admin_panel_and_status_updates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::factory()->create();
        $application = Application::query()->firstOrFail();

        $this->actingAs($user)
            ->get(route('admin.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->patch(route('admin.applications.status', $application), [
                'status' => ApplicationStatus::Completed->value,
            ])
            ->assertForbidden();
    }

    public function test_regular_user_cannot_authenticate_on_admin_login_page(): void
    {
        User::factory()->create([
            'login' => 'regular99',
            'password' => 'SecretPass1',
        ]);

        $response = $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'login' => 'regular99',
            'password' => 'SecretPass1',
        ]);

        $response->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_seeded_admin_can_login_with_required_credentials_and_view_all_applications(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post(route('admin.login.store'), [
            'login' => 'Admin26',
            'password' => 'Demo20',
        ]);

        $response->assertRedirect(route('admin.index'));
        $this->assertAuthenticated();

        $dashboard = $this->get(route('admin.index'));

        $dashboard->assertOk()
            ->assertSee('Панель управления администратора')
            ->assertSee('Смирнова Анна Сергеевна')
            ->assertSee('Петров Дмитрий Алексеевич');
    }

    public function test_admin_can_change_application_status_through_required_states(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('login', 'Admin26')->firstOrFail();
        $student = User::factory()->create();
        $course = Course::query()->firstOrFail();

        $application = Application::factory()->create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'status' => ApplicationStatus::New,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.index'))
            ->patch(route('admin.applications.status', $application), [
                'status' => ApplicationStatus::InProgress->value,
                'admin_comment' => 'Оплата подтверждена, слушатель зачислен.',
            ])
            ->assertRedirect(route('admin.index'));

        $application->refresh();
        $this->assertSame(ApplicationStatus::InProgress, $application->status);
        $this->assertSame('Оплата подтверждена, слушатель зачислен.', $application->admin_comment);

        $this->actingAs($admin)
            ->from(route('admin.index'))
            ->patch(route('admin.applications.status', $application), [
                'status' => ApplicationStatus::Completed->value,
                'admin_comment' => 'Курс завершен, удостоверение оформлено.',
            ])
            ->assertRedirect(route('admin.index'));

        $application->refresh();
        $this->assertSame(ApplicationStatus::Completed, $application->status);
    }

    public function test_admin_panel_filters_applications_by_status_and_search_query(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('login', 'Admin26')->firstOrFail();

        $filteredByStatus = $this->actingAs($admin)
            ->get(route('admin.index', ['status' => ApplicationStatus::New->value]));

        $filteredByStatus->assertOk()
            ->assertSee('petrov@uchus-rf.ru')
            ->assertDontSee('smirnova@uchus-rf.ru');

        $filteredBySearch = $this->actingAs($admin)
            ->get(route('admin.index', ['q' => 'student26']));

        $filteredBySearch->assertOk()
            ->assertSee('smirnova@uchus-rf.ru')
            ->assertDontSee('petrov@uchus-rf.ru');
    }
}
