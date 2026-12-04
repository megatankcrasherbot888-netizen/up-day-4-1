<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AuthRegistrationAndLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_renders_required_fields_and_back_link(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk()
            ->assertSee('Регистрация нового пользователя')
            ->assertSee('Уже зарегистрированы? Войти');
    }

    public function test_login_page_renders_link_to_registration(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('Еще не зарегистрированы? Регистрация');
    }

    public function test_user_can_register_with_valid_data(): void
    {
        $payload = [
            'full_name' => 'Кузнецова Ольга Викторовна',
            'login' => 'olga2026',
            'phone' => '+7(912)555-44-33',
            'email' => 'olga@example.ru',
            'password' => 'StrongPass123',
        ];

        $response = $this->post(route('register.store'), $payload);

        $response->assertRedirect(route('cabinet'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'login' => 'olga2026',
            'full_name' => 'Кузнецова Ольга Викторовна',
            'phone' => '+7(912)555-44-33',
            'email' => 'olga@example.ru',
            'role' => UserRole::User->value,
        ]);
    }

    public function test_registration_requires_all_mandatory_fields(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), []);

        $response->assertRedirect(route('register'))
            ->assertSessionHasErrors(['full_name', 'login', 'phone', 'email', 'password']);
        $this->assertGuest();
    }

    #[TestWith(['abc12'])]
    #[TestWith(['иван123'])]
    #[TestWith(['user_name'])]
    #[TestWith(['Admin26'])]
    public function test_registration_rejects_invalid_or_reserved_logins(string $invalidLogin): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'full_name' => 'Тестов Тест Тестович',
            'login' => $invalidLogin,
            'phone' => '+7(999)111-22-33',
            'email' => 'test@example.ru',
            'password' => 'Password123',
        ]);

        $response->assertRedirect(route('register'))
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_registration_rejects_short_password_and_duplicate_login_or_email(): void
    {
        User::factory()->create([
            'login' => 'existing1',
            'email' => 'existing@example.ru',
        ]);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'full_name' => 'Новиков Сергей',
            'login' => 'existing1',
            'phone' => '+7(999)111-22-33',
            'email' => 'existing@example.ru',
            'password' => 'short77',
        ]);

        $response->assertRedirect(route('register'))
            ->assertSessionHasErrors(['login', 'email', 'password']);
    }

    public function test_registered_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'login' => 'student99',
            'password' => 'SecretPass1',
        ]);

        $loginResponse = $this->post(route('login.store'), [
            'login' => 'student99',
            'password' => 'SecretPass1',
        ]);

        $loginResponse->assertRedirect(route('cabinet'));
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post(route('logout'));

        $logoutResponse->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_login_with_wrong_password_returns_informative_error(): void
    {
        User::factory()->create([
            'login' => 'student88',
            'password' => 'CorrectPass1',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'login' => 'student88',
            'password' => 'WrongPass',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }
}
