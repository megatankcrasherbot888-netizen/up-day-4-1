<?php

namespace Tests\Feature;

use Database\Seeders\CourseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_courses_and_categories(): void
    {
        $this->seed(CourseSeeder::class);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Учусь.РФ')
            ->assertSee('Курсы повышения квалификации')
            ->assertSee('Курсы переподготовки')
            ->assertSee('Курсы по охране труда');
    }

    public function test_home_page_filters_courses_by_category_slug(): void
    {
        $this->seed(CourseSeeder::class);

        $response = $this->get('/?category=occupational-safety');

        $response->assertOk()
            ->assertSee('Охрана труда для руководителей и специалистов организаций')
            ->assertDontSee('Современные технологии веб-разработки и проектирования ИС');
    }
}
