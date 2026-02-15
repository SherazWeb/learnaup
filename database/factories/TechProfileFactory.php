<?php

namespace Database\Factories;

use App\Models\TechProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TechProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */

    protected $model = TechProfile::class;

    public function definition()
    {
        $fields = [
            'software_engineering',
            'web_development', 
            'app_development',
            'devops_cloud_computing',
            'machine_learning',
            'data_science',
            'project_management'
        ];  

        $skills = [
            'JavaScript, React, Node.js',
            'Python, Django, Data Analysis',
            'Java, Spring Boot, Microservices',
            'PHP, Laravel, MySQL',
            'C#, .NET, SQL Server',
            'Swift, iOS Development, Xcode',
            'Kotlin, Android Development, Firebase',
            'Ruby, Rails, PostgreSQL',
            'Go, Docker, Kubernetes',
            'TypeScript, Angular, MongoDB'
        ];

        $experiences = [
            '2 years of professional experience in web development',
            'Freelance developer with multiple completed projects',
            'Recent graduate with strong academic foundation',
            'Self-taught developer with portfolio projects',
            '5+ years in enterprise software development',
            'Experience in both frontend and backend development',
            'Specialized in mobile application development',
            'Focus on data engineering and analytics',
            'DevOps and cloud infrastructure specialist',
            'Full-stack developer with startup experience'
        ];

        return [
            'user_id' => User::factory(),
            'field_of_interest' => $this->faker->randomElement($fields),
            'semester' => $this->faker->numberBetween(1, 10),
            'skills' => $this->faker->optional(0.8)->randomElement($skills),
            'experience' => $this->faker->optional(0.7)->randomElement($experiences),
            'links' => $this->faker->optional(0.5)->url,
        ];
    }

    /**
     * Indicate that the tech profile is for a specific field.
     *
     * @param  string  $field
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function forField($field)
    {
        return $this->state(function (array $attributes) use ($field) {
            return [
                'field_of_interest' => $field,
            ];
        });
    }

    /**
     * Indicate that the tech profile is for a specific semester.
     *
     * @param  int  $semester
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function forSemester($semester)
    {
        return $this->state(function (array $attributes) use ($semester) {
            return [
                'semester' => $semester,
            ];
        });
    }

    /**
     * Indicate that the tech profile has no skills.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function noSkills()
    {
        return $this->state(function (array $attributes) {
            return [
                'skills' => null,
            ];
        });
    }

    /**
     * Indicate that the tech profile has no experience.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function noExperience()
    {
        return $this->state(function (array $attributes) {
            return [
                'experience' => null,
            ];
        });
    }
}