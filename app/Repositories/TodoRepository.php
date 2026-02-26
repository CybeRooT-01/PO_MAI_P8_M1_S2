<?php

namespace App\Repositories;

use App\Models\Todo;
use App\Interfaces\TodoRepositoryInterface;

class TodoRepository implements TodoRepositoryInterface
{
    public function all()
    {
        return Todo::all();
    }

    public function findById(int $id)
    {
        return Todo::findOrFail($id);
    }

    public function create(array $data)
    {
        return Todo::create($data);
    }

    public function update(int $id, array $data)
    {
        $todo = $this->findById($id);
        $todo->update($data);
        return $todo;
    }

    public function delete(int $id)
    {
        $todo = $this->findById($id);
        return $todo->delete();
    }
}