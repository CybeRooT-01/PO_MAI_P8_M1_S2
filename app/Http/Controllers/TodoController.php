<?php
// app/Http/Controllers/TodoController.php

namespace App\Http\Controllers;

use App\Services\TodoService;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    private TodoService $todoService;

    public function __construct(TodoService $todoService)
    {
        $this->todoService = $todoService;
    }

    public function index()
    {
        $todos = $this->todoService->getAllTodos();
        return view('todos.index', compact('todos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);

        $this->todoService->createTodo($request->only('title'));

        return redirect()->route('todos.index');
    }

    public function toggle(int $id)
    {
        $this->todoService->toggleTodo($id);
        return redirect()->route('todos.index');
    }

    public function destroy(int $id)
    {
        $this->todoService->deleteTodo($id);
        return redirect()->route('todos.index');
    }
}