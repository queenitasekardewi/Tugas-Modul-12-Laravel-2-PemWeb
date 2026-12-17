<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    // Menampilkan semua data task
    public function index()
    {
        $tasks = Task::all();

        return view('index', compact('tasks'));
    }

    // Menyimpan task baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Task::create($validated);

        return redirect('/')->with('success', 'Tugas berhasil ditambahkan.');
    }

    // Menampilkan form edit task
    public function edit($id)
    {
        $task = Task::findOrFail($id);

        return view('edit', compact('task'));
    }

    // Memperbarui data task
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:pending,completed',
        ]);

        $task = Task::findOrFail($id);
        $task->update($validated);

        return redirect('/')->with('success', 'Tugas berhasil diperbarui.');
    }

    // Menghapus task
    public function delete($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect('/')->with('success', 'Tugas berhasil dihapus.');
    }
}