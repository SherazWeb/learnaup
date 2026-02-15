<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $name = $this->faker->unique()->word();
        
        // Predefined color palettes for consistent styling
        $colorPalettes = [
            ['text' => '#1E40AF', 'bg' => '#DBEAFE'], // Blue
            ['text' => '#7E22CE', 'bg' => '#F3E8FF'], // Purple
            ['text' => '#C2410C', 'bg' => '#FFEDD5'], // Orange
            ['text' => '#15803D', 'bg' => '#DCFCE7'], // Green
            ['text' => '#B91C1C', 'bg' => '#FEE2E2'], // Red
            ['text' => '#713F12', 'bg' => '#FEF3C7'], // Yellow
            ['text' => '#0F766E', 'bg' => '#CCFBF1'], // Teal
            ['text' => '#BE185D', 'bg' => '#FCE7F3'], // Pink
        ];
        
        $colors = $this->faker->randomElement($colorPalettes);
        
        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'text_color' => $colors['text'],
            'bg_color' => $colors['bg'],
            'description' => $this->faker->optional(0.7)->sentence(),
        ];
    }

    /**
     * Indicate that the category has no description.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function noDescription()
    {
        return $this->state(function (array $attributes) {
            return [
                'description' => null,
            ];
        });
    }

    /**
     * Indicate that the category has no colors.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function noColors()
    {
        return $this->state(function (array $attributes) {
            return [
                'text_color' => null,
                'bg_color' => null,
            ];
        });
    }

    /**
     * Indicate that the category has specific colors.
     *
     * @param  string  $textColor
     * @param  string  $bgColor
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function withColors($textColor, $bgColor)
    {
        return $this->state(function (array $attributes) use ($textColor, $bgColor) {
            return [
                'text_color' => $textColor,
                'bg_color' => $bgColor,
            ];
        });
    }

    /**
     * Create categories for common IT fields.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function commonITCategories()
    {
        $commonCategories = [
            ['name' => 'Web Development', 'text' => '#1E40AF', 'bg' => '#DBEAFE'],
            ['name' => 'Mobile Development', 'text' => '#7E22CE', 'bg' => '#F3E8FF'],
            ['name' => 'Data Science', 'text' => '#C2410C', 'bg' => '#FFEDD5'],
            ['name' => 'Machine Learning', 'text' => '#15803D', 'bg' => '#DCFCE7'],
            ['name' => 'Artificial Intelligence', 'text' => '#B91C1C', 'bg' => '#FEE2E2'],
            ['name' => 'DevOps', 'text' => '#713F12', 'bg' => '#FEF3C7'],
            ['name' => 'Cloud Computing', 'text' => '#0F766E', 'bg' => '#CCFBF1'],
            ['name' => 'Cybersecurity', 'text' => '#BE185D', 'bg' => '#FCE7F3'],
            ['name' => 'Programming', 'text' => '#1E40AF', 'bg' => '#DBEAFE'],
            ['name' => 'Database', 'text' => '#7E22CE', 'bg' => '#F3E8FF'],
        ];

        return $this->state(function (array $attributes) use ($commonCategories) {
            $category = $this->faker->unique()->randomElement($commonCategories);
            return [
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'text_color' => $category['text'],
                'bg_color' => $category['bg'],
                'description' => "Articles and tutorials about {$category['name']}",
            ];
        });
    }
}