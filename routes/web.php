<?php

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/task', function () {
    $tasks = Task::all();
    return view('tugas', compact('tasks'));
});

Route::post('/task', function (Request $request) {
    $validasi = $request->validate([
        'deskripsi' => ['required', 'string']
    ]);
    $task = Task::create([
        'deskripsi' => $validasi['deskripsi'],
    ]);
    return back();
});

Route::put('/task/{task:id}', function (Task $task, Request $request) {
    $validasi = $request->validate([
        'deskripsi' => ['required', 'string']
    ]);
    $task->deskripsi = $validasi['deskripsi'];
    $task->save();
    return back();
});

Route::delete('/task/{task:id}', function (Task $task) {
    $task->delete();

    return back();
});

Route::patch('/task/{task:id}', function (Task $task) {
    $task->diselesaikan_pada = now();

    $task->save();
    return back();
});