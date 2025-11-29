<?php

namespace App\Services;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class TaskService
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepository
    ) {}

    public function getAllTasks(): LengthAwarePaginator
    {
        return $this->taskRepository->paginate(15);
    }

    public function getTaskById(int $id): Task
    {
        $task = $this->taskRepository->find($id);

        if (!$task) {
            throw new ModelNotFoundException("Task with ID {$id} not found.");
        }

        return $task;
    }

    public function createTask(array $data): Task
    {
        // Ensure default status if not provided (though DB handles it, being explicit is safe)
        $data['status'] = $data['status'] ?? 'pending';
        
        return $this->taskRepository->create($data);
    }

    public function updateTask(int $id, array $data): Task
    {
        $task = $this->getTaskById($id);
        
        $this->taskRepository->update($task, $data);
        
        return $task->refresh();
    }

    public function deleteTask(int $id): void
    {
        $task = $this->getTaskById($id);
        $this->taskRepository->delete($task);
    }
}
