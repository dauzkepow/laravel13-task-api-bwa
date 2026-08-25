<?php

		namespace Tests\Feature;

		use App\Models\Task;
		use Illuminate\Foundation\Testing\RefreshDatabase;
		use Tests\TestCase;

		class TaskApiTest extends TestCase
		{
			use RefreshDatabase;

			/**
			 * Test can get all tasks.
			 */
			public function test_can_get_all_tasks(): void
			{
				// Arrange: Create some tasks
				Task::factory()->count(5)->create();

				// Act: Make request
				$response = $this->getJson('/api/tasks');

				// Assert: Check response
				$response->assertStatus(200)
						 ->assertJsonStructure([
							 'data' => [
								 '*' => [
									 'id',
									 'title',
									 'description',
									 'status',
									 'priority',
									 'due_date',
									 'created_at',
									 'update_at',
								 ]
							 ],
							 'links',
							 'meta',
						 ]);
			}

			/**
			 * Test can create a task.
			 */
			public function test_can_create_task(): void
			{
				$taskData = [
					'title' => 'Test Task',
					'description' => 'Test Description',
					'status' => 'pending',
					'priority' => 3,
					'due_date' => '2026-08-25',
				];

				$response = $this->postJson('/api/tasks', $taskData);

				$response->assertStatus(201)
						 ->assertJsonFragment([
							 'title' => 'Test Task',
							 'status' => 'pending',
							 'priority' => 3,
						 ]);

				$this->assertDatabaseHas('tasks', [
					'title' => 'Test Task',
				]);
			}

			/**
			 * Test validation error when creating task without title.
			 */
			public function test_cannot_create_task_without_title(): void
			{
				$taskData = [
					'description' => 'Task without title',
					'priority' => 3,
				];

				$response = $this->postJson('/api/tasks', $taskData);

				$response->assertStatus(422)
						 ->assertJsonValidationErrors(['title']);
			}

			/**
			 * Test validation error for invalid priority.
			 */
			public function test_cannot_create_task_with_invalid_priority(): void
			{
				$taskData = [
					'title' => 'Test Task',
					'priority' => 10, // Invalid: should be 1-5
				];

				$response = $this->postJson('/api/tasks', $taskData);

				$response->assertStatus(422)
						 ->assertJsonValidationErrors(['priority']);
			}

			/**
			 * Test can get single task.
			 */
			public function test_can_get_single_task(): void
			{
				$task = Task::factory()->create([
					'title' => 'Specific Task',
				]);

				$response = $this->getJson("/api/tasks/{$task->id}");

				$response->assertStatus(200)
						 ->assertJsonFragment([
							 'id' => $task->id,
							 'title' => 'Specific Task',
						 ]);
			}

			/**
			 * Test returns 404 for non-existent task.
			 */
			public function test_returns_404_for_nonexistent_task(): void
			{
				$response = $this->getJson('/api/tasks/99999');

				$response->assertStatus(404);
			}

			/**
			 * Test can update task.
			 */
			public function test_can_update_task(): void
			{
				$task = Task::factory()->create([
					'title' => 'Original Title',
					'status' => 'pending',
				]);

				$updateData = [
					'title' => 'Updated Title',
					'status' => 'in_progress',
				];

				$response = $this->putJson("/api/tasks/{$task->id}", $updateData);

				$response->assertStatus(200)
						 ->assertJsonFragment([
							 'title' => 'Updated Title',
							 'status' => 'in_progress',
						 ]);

				$this->assertDatabaseHas('tasks', [
					'id' => $task->id,
					'title' => 'Updated Title',
					'status' => 'in_progress',
				]);
			}

			/**
			 * Test can partially update task.
			 */
			public function test_can_partially_update_task(): void
			{
				$task = Task::factory()->create([
					'title' => 'Original Title',
					'priority' => 1,
				]);

				$response = $this->patchJson("/api/tasks/{$task->id}", [
					'priority' => 5,
				]);

				$response->assertStatus(200)
						 ->assertJsonFragment([
							 'title' => 'Original Title', // Unchanged
							 'priority' => 5, // Changed
						 ]);
			}

			/**
			 * Test can delete task.
			 */
			public function test_can_delete_task(): void
			{
				$task = Task::factory()->create();

				$response = $this->deleteJson("/api/tasks/{$task->id}");

				$response->assertStatus(200)
						 ->assertJsonFragment([
							 'message' => 'Task deleted successfully',
						 ]);

				// With soft deletes
				$this->assertSoftDeleted('tasks', ['id' => $task->id]);

				// Without soft deletes, use this instead:
				// $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
			}

			/**
			 * Test can filter tasks by status.
			 */
			public function test_can_filter_tasks_by_status(): void
			{
				Task::factory()->create(['status' => 'pending']);
				Task::factory()->create(['status' => 'completed']);
				Task::factory()->create(['status' => 'pending']);

				$response = $this->getJson('/api/tasks?status=pending');

				$response->assertStatus(200);

				$data = $response->json('data');
				$this->assertCount(2, $data);

				foreach ($data as $task) {
					$this->assertEquals('pending', $task['status']);
				}
			}
		}
