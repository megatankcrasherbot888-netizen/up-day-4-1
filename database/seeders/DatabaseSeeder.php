<?php

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Enums\PaymentMethod;
use App\Enums\PreferredTime;
use App\Enums\UserRole;
use App\Models\Application;
use App\Models\Course;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CourseSeeder::class);

        User::query()->updateOrCreate(
            ['login' => 'Admin26'],
            [
                'full_name' => 'Администратор портала «Учусь.РФ»',
                'phone' => '+7(800)555-35-35',
                'email' => 'admin@uchus-rf.ru',
                'password' => 'Demo20',
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ],
        );

        $student = User::query()->updateOrCreate(
            ['login' => 'student26'],
            [
                'full_name' => 'Смирнова Анна Сергеевна',
                'phone' => '+7(912)345-67-89',
                'email' => 'smirnova@uchus-rf.ru',
                'password' => 'student123',
                'role' => UserRole::User,
                'email_verified_at' => now(),
            ],
        );

        $secondStudent = User::query()->updateOrCreate(
            ['login' => 'petrov2026'],
            [
                'full_name' => 'Петров Дмитрий Алексеевич',
                'phone' => '+7(905)765-43-21',
                'email' => 'petrov@uchus-rf.ru',
                'password' => 'student123',
                'role' => UserRole::User,
                'email_verified_at' => now(),
            ],
        );

        $courses = Course::query()->orderBy('id')->get();

        if ($courses->count() >= 3 && Application::query()->count() === 0) {
            $completedApp = Application::query()->create([
                'user_id' => $student->id,
                'course_id' => $courses[0]->id,
                'desired_start_date' => now()->subDays(20)->toDateString(),
                'preferred_time' => PreferredTime::Evening,
                'payment_method' => PaymentMethod::Card,
                'status' => ApplicationStatus::Completed,
                'admin_comment' => 'Обучение пройдено успешно, удостоверение направлено слушателю.',
            ]);

            Application::query()->create([
                'user_id' => $student->id,
                'course_id' => $courses[2]->id,
                'desired_start_date' => now()->subDays(3)->toDateString(),
                'preferred_time' => PreferredTime::Flexible,
                'payment_method' => PaymentMethod::PhoneTransfer,
                'status' => ApplicationStatus::InProgress,
                'admin_comment' => 'Доступ к дистанционной платформе открыт.',
            ]);

            Application::query()->create([
                'user_id' => $secondStudent->id,
                'course_id' => $courses[4]->id ?? $courses[1]->id,
                'desired_start_date' => now()->addDays(5)->toDateString(),
                'preferred_time' => PreferredTime::Morning,
                'payment_method' => PaymentMethod::Invoice,
                'status' => ApplicationStatus::New,
            ]);

            $secondCompleted = Application::query()->create([
                'user_id' => $secondStudent->id,
                'course_id' => $courses[2]->id,
                'desired_start_date' => now()->subDays(35)->toDateString(),
                'preferred_time' => PreferredTime::Afternoon,
                'payment_method' => PaymentMethod::Cash,
                'status' => ApplicationStatus::Completed,
                'admin_comment' => 'Итоговая аттестация сдана на отлично.',
            ]);

            Review::query()->create([
                'user_id' => $student->id,
                'application_id' => $completedApp->id,
                'course_id' => $completedApp->course_id,
                'rating' => 5,
                'comment' => 'Очень структурированная программа дистанционного обучения! Удобный личный кабинет и оперативная поддержка куратора.',
            ]);

            Review::query()->create([
                'user_id' => $secondStudent->id,
                'application_id' => $secondCompleted->id,
                'course_id' => $secondCompleted->course_id,
                'rating' => 5,
                'comment' => 'Проходил профессиональную переподготовку без отрыва от работы. Практические задания по проектированию БД и Laravel были максимально полезными.',
            ]);
        }
    }
}
