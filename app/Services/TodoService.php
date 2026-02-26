<?php
namespace App\Services;

use App\Interfaces\TodoRepositoryInterface;

class TodoService
{
    private TodoRepositoryInterface $todoRepository;

    public function __construct(TodoRepositoryInterface $todoRepository)
    {
        $this->todoRepository = $todoRepository;
    }

    public function getAllTodos()
    {
        return $this->todoRepository->all();
    }

    public function createTodo(array $data)
    {
        $data['completed'] = false;
        return $this->todoRepository->create($data);
    }

    public function toggleTodo(int $id)
    {
        $todo = $this->todoRepository->findById($id);

        return $this->todoRepository->update($id, [
            'completed' => !$todo->completed
        ]);
    }

    public function deleteTodo(int $id)
    {
        return $this->todoRepository->delete($id);
    }
}