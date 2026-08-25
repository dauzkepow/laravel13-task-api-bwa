<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Resources\TaskResource;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // memulai query builder tanpa langsung execute
        $query = Task::query();

        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority if provided
        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        // Client bisa request GET /api/tasks?status=pending untuk hanya mendapatkan pending tasks.

        // search menggunakan LIKE query tasks by title, % di kedua sisi berarti match anywhere in string
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Sort by parameters sort dan direction (default: created_at desc)
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        // paginate result (default: 15 per page)
        $perPage = $request->get('per_page', 15);
        $tasks = $query->paginate($perPage);

        // wrap hasil pagination dengan API Resource, respon terformat sesuai di TaskResource
        return TaskResource::collection($tasks);
    }

    /**
     * Store a newly created resource in storage.
     */
    // otomatis menjalankan validation sebelum method body diseksekusi
    // jika validation gagal, return response 422 dengan error messages
    // karena create input data harus response 201
    public function store(StoreTaskRequest $request)
    {
        // return array hanya berisi fields yang sudah di-validate
        // lebih aman daripada $request->all()
        $task = Task::create($request->validated());

        // cara-1
        // return (new TaskResource($task))
        //     ->response()
        //     ->setStatusCode(201);

        // cara-2 lebih Laravel-ish
        return TaskResource::make($task)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    // $id diganti $task sesuai routes
    public function show(Task $task)
    {
        // $task->load(['comments', 'attachments']); // include related data comments atau attachments
        return new TaskResource($task);
    }

    /**
     * Update the specified resource in storage.
     */
    // $id diganti $task sesuai routes
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());

        return new TaskResource($task);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        // return dengan 200 OK dengan message
        return response()->json([
            'message' => 'Task deleted successfully'
        ]);

    }
}
