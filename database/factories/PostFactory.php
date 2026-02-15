<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Category;
use App\Models\TechProfile;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $title = $this->faker->sentence();

        // Predefined category names
        $categories = [
            'Web Development',
            'App Development',
            'Artificial Intelligence',
            'Machine Learning',
            'Data Science',
            'Cybersecurity',
            'Cloud Computing',
            'UI/UX Design',
            'DevOps',
            'Software Engineering',
        ];

        // Pick one category
        $categoryName = $this->faker->randomElement($categories);

        // Find or create the category
        $category = Category::firstOrCreate(
            ['slug' => Str::slug($categoryName)],
            ['name' => $categoryName]
        );

        return [
            'user_id' => User::factory()->has(
                TechProfile::factory(), 'techProfile'
            ),
            'category_id' => $category->id,
            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::random(5), // avoid duplicates
            'content' => $this->faker->paragraphs(10, true),
            'excerpt' => $this->faker->text(350),
            'media' => $this->faker->optional(0.7)->imageUrl(640, 480, 'technics'),
            'published_at' => $this->faker->optional(0.8)->dateTimeBetween('-1 year', '+1 month'),
            'created_at' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'updated_at' => function (array $attributes) {
                return $this->faker->dateTimeBetween($attributes['created_at'], 'now');
            },
        ];
    }

    public function published()
    {
        return $this->state(fn (array $attributes) => [
            'published_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ]);
    }

    public function unpublished()
    {
        return $this->state(fn (array $attributes) => [
            'published_at' => null,
        ]);
    }

    public function scheduled()
    {
        return $this->state(fn (array $attributes) => [
            'published_at' => $this->faker->dateTimeBetween('+1 day', '+1 year'),
        ]);
    }
}
