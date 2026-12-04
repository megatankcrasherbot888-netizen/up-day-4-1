<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Enums\PaymentMethod;
use App\Enums\PreferredTime;
use App\Models\Application;
use App\Models\Course;
use App\Models\User;
use Database\Seeders\CourseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CabinetAndApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_cabinet_or_application_creation(): void
    {
        $this->get(route('cabinet'))->assertRedirect(route('login'));
        $this->get(route('applications.create'))->assertRedirect(route('login'));
        $this->post(route('applications.store'), [])->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_submit_course_application(): void
    {
        $this->seed(CourseSeeder::class);
        $user = User::factory()->create();
        $course = Course::query()->firstOrFail();
        $startDate = now()->addDays(7)->toDateString();

        $this->actingAs($user)
            ->get(route('applications.create', ['course_id' => $course->id]))
            ->assertOk()
            ->assertSee($course->title);

        $response = $this->actingAs($user)->post(route('applications.store'), [
            'course_id' => $course->id,
            'desired_start_date' => $startDate,
            'preferred_time' => PreferredTime::Evening->value,
            'payment_method' => PaymentMethod::PhoneTransfer->value,
        ]);

        $response->assertRedirect(route('cabinet'));
        $this->assertDatabaseHas('applications', [
            'user_id' => $user->id,
            'course_id' => $course->id,
            'preferred_time' => PreferredTime::Evening->value,
            'payment_method' => PaymentMethod::PhoneTransfer->value,
            'status' => ApplicationStatus::New->value,
        ]);

        $application = Application::query()->firstOrFail();
        $this->assertSame($startDate, $application->desired_start_date->toDateString());
    }

    public function test_application_validation_rejects_past_start_date_and_missing_fields(): void
    {
        $this->seed(CourseSeeder::class);
        $user = User::factory()->create();
        $course = Course::query()->firstOrFail();

        $response = $this->actingAs($user)
            ->from(route('applications.create'))
            ->post(route('applications.store'), [
                'course_id' => $course->id,
                'desired_start_date' => now()->subDay()->toDateString(),
                'preferred_time' => 'invalid_time',
                'payment_method' => 'invalid_payment',
            ]);

        $response->assertRedirect(route('applications.create'))
            ->assertSessionHasErrors(['desired_start_date', 'preferred_time', 'payment_method']);
        $this->assertDatabaseCount('applications', 0);
    }

    public function test_cabinet_shows_only_authenticated_users_applications(): void
    {
        $this->seed(CourseSeeder::class);
        $courses = Course::query()->orderBy('id')->get();
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        Application::factory()->create([
            'user_id' => $owner->id,
            'course_id' => $courses[0]->id,
            'status' => ApplicationStatus::InProgress,
        ]);

        Application::factory()->create([
            'user_id' => $otherUser->id,
            'course_id' => $courses[1]->id,
            'status' => ApplicationStatus::New,
        ]);

        $response = $this->actingAs($owner)->get(route('cabinet'));

        $response->assertOk()
            ->assertSee($courses[0]->title)
            ->assertSee('Идет обучение')
            ->assertDontSee($courses[1]->title);
    }

    public function test_user_can_leave_review_for_own_application_only_once(): void
    {
        $this->seed(CourseSeeder::class);
        $user = User::factory()->create();
        $course = Course::query()->firstOrFail();
        $application = Application::factory()->completed()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
        ]);

        $firstResponse = $this->actingAs($user)->post(route('reviews.store'), [
            'application_id' => $application->id,
            'rating' => 5,
            'comment' => 'Отличное дистанционное обучение и понятные материалы!',
        ]);

        $firstResponse->assertRedirect(route('cabinet'));
        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'application_id' => $application->id,
            'course_id' => $course->id,
            'rating' => 5,
        ]);

        $duplicateResponse = $this->actingAs($user)
            ->from(route('cabinet'))
            ->post(route('reviews.store'), [
                'application_id' => $application->id,
                'rating' => 4,
                'comment' => 'Попытка отправить второй отзыв по той же заявке.',
            ]);

        $duplicateResponse->assertRedirect(route('cabinet'))
            ->assertSessionHasErrors('application_id');
        $this->assertDatabaseCount('reviews', 1);
    }

    public function test_user_cannot_leave_review_for_another_users_application(): void
    {
        $this->seed(CourseSeeder::class);
        $owner = User::factory()->create();
        $attacker = User::factory()->create();
        $course = Course::query()->firstOrFail();

        $foreignApplication = Application::factory()->completed()->create([
            'user_id' => $owner->id,
            'course_id' => $course->id,
        ]);

        $response = $this->actingAs($attacker)->post(route('reviews.store'), [
            'application_id' => $foreignApplication->id,
            'rating' => 1,
            'comment' => 'Попытка подделки отзыва чужого пользователя.',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('reviews', 0);
    }
}
