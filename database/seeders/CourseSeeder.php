<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Seed the three required course categories and their distance courses.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Курсы повышения квалификации',
                'slug' => 'qualification',
                'description' => 'Актуализация профессиональных знаний и освоение современных цифровых инструментов с выдачей удостоверения.',
                'courses' => [
                    [
                        'title' => 'Современные технологии веб-разработки и проектирования ИС',
                        'description' => 'Углубленная программа по архитектуре веб-приложений, проектированию реляционных баз данных, REST API и стандартам безопасности.',
                        'duration_hours' => 72,
                        'price' => 14500.00,
                        'image_path' => 'images/course-qualification-1.jpg',
                    ],
                    [
                        'title' => 'Цифровые инструменты управления проектами и ИТ-командами',
                        'description' => 'Практический курс по гибким методологиям, системам контроля версий, планированию спринтов и оценке рисков.',
                        'duration_hours' => 48,
                        'price' => 11900.00,
                        'image_path' => 'images/course-qualification-2.jpg',
                    ],
                ],
            ],
            [
                'name' => 'Курсы переподготовки',
                'slug' => 'retraining',
                'description' => 'Комплексное дистанционное обучение для получения новой востребованной квалификации и диплома установленного образца.',
                'courses' => [
                    [
                        'title' => 'Разработчик веб и мультимедийных приложений',
                        'description' => 'Полный технологический стек веб-разработки: проектирование БД, бэкенд на PHP/Laravel, адаптивный фронтенд на Bootstrap 5 и тестирование.',
                        'duration_hours' => 256,
                        'price' => 29900.00,
                        'image_path' => 'images/course-retraining-1.jpg',
                    ],
                    [
                        'title' => 'Специалист по информационным системам и базам данных',
                        'description' => 'Моделирование предметной области, построение ER-диаграмм, оптимизация SQL-запросов и администрирование корпоративных систем.',
                        'duration_hours' => 320,
                        'price' => 34500.00,
                        'image_path' => 'images/course-retraining-2.jpg',
                    ],
                ],
            ],
            [
                'name' => 'Курсы по охране труда',
                'slug' => 'occupational-safety',
                'description' => 'Обязательное обучение и проверка знаний требований охраны труда для руководителей, специалистов и сотрудников.',
                'courses' => [
                    [
                        'title' => 'Охрана труда для руководителей и специалистов организаций',
                        'description' => 'Актуальные нормативные требования охраны труда, оценка профессиональных рисков, расследование несчастных случаев и СОУТ.',
                        'duration_hours' => 40,
                        'price' => 4900.00,
                        'image_path' => 'images/course-safety-2.png',
                    ],
                    [
                        'title' => 'Электробезопасность и безопасные методы выполнения работ',
                        'description' => 'Правила технической эксплуатации электроустановок, средства защиты, оказание первой помощи пострадавшим на производстве.',
                        'duration_hours' => 72,
                        'price' => 6500.00,
                        'image_path' => 'images/course-safety-1.webp',
                    ],
                ],
            ],
        ];

        foreach ($categories as $categoryData) {
            $coursesData = $categoryData['courses'];
            unset($categoryData['courses']);

            $category = CourseCategory::query()->updateOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData,
            );

            foreach ($coursesData as $courseData) {
                Course::query()->updateOrCreate(
                    [
                        'course_category_id' => $category->id,
                        'title' => $courseData['title'],
                    ],
                    $courseData + ['is_active' => true],
                );
            }
        }
    }
}
