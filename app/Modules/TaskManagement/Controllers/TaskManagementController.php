<?php

namespace App\Modules\TaskManagement\Controllers;

use App\Core\Http\BaseController;
use App\Models\User;
use App\Modules\TaskManagement\Requests\StoreTaskRequest;
use App\Modules\TaskManagement\Requests\UpdateTaskRequest;
use App\Modules\TaskManagement\Services\Interfaces\TaskManagementServiceInterface;
use Illuminate\Http\Request;

class TaskManagementController extends BaseController
{
    protected TaskManagementServiceInterface $service;

    public function __construct(TaskManagementServiceInterface $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->input('length', 10);
        $filters = $request->only(['status', 'priority', 'search']);

        $data = $this->prepareCommonData('My Tasks');
        $data['records'] = $this->service->getMyTasks($this->getCurrentLoginUserId(), $filters, $perPage);
        $data['filters'] = $filters;

        return view('taskmanagement::index', ['data' => $data]);
    }

    public function all(Request $request)
    {
        $perPage = (int) $request->input('length', 10);
        $filters = $request->only(['status', 'priority', 'assigned_to', 'search']);

        $data = $this->prepareCommonData('All Tasks');
        $data['records'] = $this->service->getAllTasks($filters, $perPage);
        $data['users'] = User::select('id', 'name', 'email')->orderBy('name')->get();
        $data['filters'] = $filters;

        return view('taskmanagement::all', ['data' => $data]);
    }

    public function create()
    {
        $data = $this->prepareCommonData('Create Task');
        $data['users'] = User::select('id', 'name', 'email')->orderBy('name')->get();

        return view('taskmanagement::create', ['data' => $data]);
    }

    public function store(StoreTaskRequest $request)
    {
        try {
            $this->service->createTask($request->validated(), $this->getCurrentLoginUserId());

            return $this->redirectWithSuccess('task.index', 'Task created and assigned successfully.');
        } catch (\Exception $e) {
            return $this->redirectBackWithErrorMessage($e->getMessage());
        }
    }

    public function show($id)
    {
        $data = $this->prepareCommonData('Task Details');
        $data['task'] = $this->service->findTask($id);

        return view('taskmanagement::show', ['data' => $data]);
    }

    public function edit($id)
    {
        $data = $this->prepareCommonData('Edit Task');
        $data['task'] = $this->service->findTask($id);
        $data['users'] = User::select('id', 'name', 'email')->orderBy('name')->get();

        return view('taskmanagement::create', ['data' => $data]);
    }

    public function update(UpdateTaskRequest $request, $id)
    {
        try {
            $this->service->updateTask($id, $request->validated(), $this->getCurrentLoginUserId());

            return $this->redirectWithSuccess('task.index', 'Task updated successfully.');
        } catch (\Exception $e) {
            return $this->redirectBackWithErrorMessage($e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $this->service->deleteTask($id);

            return $this->redirectWithSuccess('task.index', 'Task deleted successfully.');
        } catch (\Exception $e) {
            return $this->redirectBackWithErrorMessage($e->getMessage());
        }
    }

    public function complete($id)
    {
        try {
            $this->service->markComplete($id, $this->getCurrentLoginUserId());

            return $this->redirectWithSuccess('task.index', 'Task marked as completed.');
        } catch (\Exception $e) {
            return $this->redirectBackWithErrorMessage($e->getMessage());
        }
    }

    public function start($id)
    {
        try {
            $this->service->markInProgress($id, $this->getCurrentLoginUserId());

            return $this->redirectWithSuccess('task.index', 'Task started.');
        } catch (\Exception $e) {
            return $this->redirectBackWithErrorMessage($e->getMessage());
        }
    }

    public function cancel($id)
    {
        try {
            $this->service->cancelTask($id, $this->getCurrentLoginUserId());

            return $this->redirectWithSuccess('task.index', 'Task cancelled.');
        } catch (\Exception $e) {
            return $this->redirectBackWithErrorMessage($e->getMessage());
        }
    }

    private function getCurrentLoginUserId(): int
    {
        return auth()->id();
    }
}
