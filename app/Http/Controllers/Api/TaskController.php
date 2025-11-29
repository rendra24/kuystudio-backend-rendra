<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateRequest;
use App\Http\Resources\TaskResource;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class TaskController extends Controller
{
    public function __construct(
        protected TaskService $taskService
    ) {}

    public function index(): JsonResponse
    {
        try {
            $tasks = $this->taskService->getAllTasks();
            
            return response()->json([
                'success' => true,
                'data' => TaskResource::collection($tasks)->response()->getData(true),
                'message' => 'Tasks retrieved successfully.'
            ]);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function store(TaskStoreRequest $request): JsonResponse
    {
        try {
            $task = $this->taskService->createTask($request->validated());

            return response()->json([
                'success' => true,
                'data' => new TaskResource($task),
                'message' => 'Task created successfully.'
            ], 201);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $task = $this->taskService->getTaskById($id);

            return response()->json([
                'success' => true,
                'data' => new TaskResource($task),
                'message' => 'Task details retrieved.'
            ]);
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Task not found.', 404);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function update(TaskUpdateRequest $request, int $id): JsonResponse
    {
        try {
            $task = $this->taskService->updateTask($id, $request->validated());

            return response()->json([
                'success' => true,
                'data' => new TaskResource($task),
                'message' => 'Task updated successfully.'
            ]);
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Task not found.', 404);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->taskService->deleteTask($id);

            return response()->json([
                'success' => true,
                'message' => 'Task deleted successfully.'
            ]);
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Task not found.', 404);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * Helper for consistent error responses
     */
    private function errorResponse(string $message, int $statusCode = 500): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null
        ], $statusCode);
    }
}
