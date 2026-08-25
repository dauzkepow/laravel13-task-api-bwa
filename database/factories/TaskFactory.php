<?php

			namespace Database\Factories;

			use App\Models\Task;
			use Illuminate\Database\Eloquent\Factories\Factory;

			/**
			 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
			 */
			class TaskFactory extends Factory
			{
				/**
				 * Define the model's default state.
				 *
				 * @return array<string, mixed>
				 */
				public function definition(): array
				{
					return [
						'title' => fake()->sentence(4),
						'description' => fake()->paragraph(),
						'status' => fake()->randomElement([
							Task::STATUS_PENDING,
							Task::STATUS_IN_PROGRESS,
							Task::STATUS_COMPLETED,
						]),
						'priority' => fake()->numberBetween(1, 5),
						'due_date' => fake()->optional(0.7)->dateTimeBetween('now', '+30 days'),
					];
				}

				/**
				 * Indicate that the task is pending.
				 */
				public function pending(): static
				{
					return $this->state(fn (array $attributes) => [
						'status' => Task::STATUS_PENDING,
					]);
				}

				/**
				 * Indicate that the task is completed.
				 */
				public function completed(): static
				{
					return $this->state(fn (array $attributes) => [
						'status' => Task::STATUS_COMPLETED,
					]);
				}

				/**
				 * Indicate that the task is overdue.
				 */
				public function overdue(): static
				{
					return $this->state(fn (array $attributes) => [
						'status' => Task::STATUS_PENDING,
						'due_date' => fake()->dateTimeBetween('-30 days', '-1 day'),
					]);
				}
			}
