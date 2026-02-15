<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $departments = [
            'Computer Science',
            'Software Engineering',
            'Information Technology',
            'Artificial Intelligence',
            'Data Science',
            'Cyber Security',
            'Electrical Engineering',
            'Business & IT'
        ];

        $semesters = ['Spring 2024', 'Fall 2024', 'Spring 2023', 'Fall 2023', 'Spring 2022', null];
        $statuses = ['scheduled', 'cancelled', 'completed'];

        return [
            'user_id' => User::factory(),
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraphs(3, true),
            'date' => $this->faker->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
            'time' => $this->faker->time('H:i:s'),
            'location' => $this->faker->address,
            'link' => $this->faker->optional(0.3)->url, // 30% chance of having a link
            'status' => $this->faker->randomElement($statuses),
            'department' => $this->faker->randomElement($departments),
            'semester' => $this->faker->randomElement($semesters),
            'image' => $this->faker->optional(0.4)->imageUrl(640, 480, 'events', true), // 40% chance of having an image
        ];
    }

    /**
     * Indicate that the event is scheduled.
     */
    public function scheduled(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'scheduled',
        ]);
    }

    /**
     * Indicate that the event is cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'cancelled',
        ]);
    }

    /**
     * Indicate that the event is completed.
     */
    public function completed(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'completed',
        ]);
    }

    /**
     * Indicate that the event has a specific department.
     */
    public function forDepartment(string $department): static
    {
        return $this->state(fn(array $attributes) => [
            'department' => $department,
        ]);
    }

    /**
     * Indicate that the event has a specific semester.
     */
    public function forSemester(string $semester): static
    {
        return $this->state(fn(array $attributes) => [
            'semester' => $semester,
        ]);
    }

    /**
     * Indicate that the event has a link.
     */
    public function withLink(): static
    {
        return $this->state(fn(array $attributes) => [
            'link' => $this->faker->url,
        ]);
    }

    /**
     * Indicate that the event has an image.
     */
    public function withImage(): static
    {
        return $this->state(fn(array $attributes) => [
            'image' => $this->faker->imageUrl(640, 480, 'events', true),
        ]);
    }
}
