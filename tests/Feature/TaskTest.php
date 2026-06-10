<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_bisa_melihat_tugas() {
        $tasks = Task::factory(20)->create();

        $response = $this->get('/task');

        $response->assertSee($tasks[0]->deskripsi);
    }

    public function test_user_bisa_membuat_tugas() {
        $response = $this->post('task', ['deskripsi' => 'Tugas']);

        $response->assertRedirectBack();

        $this->assertDatabaseHas('tasks', ['deskripsi' => 'Tugas']);
    }

    public function test_user_mengedit_tugas() {
        $tasks = Task::factory(10)->create();

        $task = $tasks[0];

        $response = $this->put('/task/' . $task->id, ['deskripsi' => 'Mengubah']);

        $response->assertRedirectBack();

        $this->assertDatabaseHas('tasks', ['deskripsi' => 'Mengubah']);
    }

    public function test_user_menghapus_tugas() {
        $tasks = Task::factory(10)->create();

        $task = $tasks[0];

        $response = $this->delete('/task/' . $task->id);
        $response->assertRedirectBack();
        $this->assertDatabaseMissing('tasks', ['deskripsi' => $task->deskripsi]);
    }

    public function test_user_menandai_selesai() {
        $tasks = Task::factory(10)->create();

        $task = $tasks[0];

        $response = $this->patch('/task/' . $task->id);
        $response->assertRedirectBack();
        $this->assertDatabaseHas('tasks', ['diselesaikan_pada' => now()]);
    }
}
