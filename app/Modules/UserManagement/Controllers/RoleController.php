<?php

namespace App\Modules\UserManagement\Controllers;

use App\Core\Http\BaseCrudController;
use App\Modules\UserManagement\DTOs\Role\RoleDto;
use App\Modules\UserManagement\Repositories\Implementations\PermissionRepository;
use App\Modules\UserManagement\Requests\role\create;
use App\Modules\UserManagement\Services\Interfaces\RoleServiceInterface;
use Illuminate\Http\Request;

class RoleController extends BaseCrudController
{
    protected string $viewPrefix = 'UserManagement::role.';
    protected string $routePrefix = 'role.';
    protected string $entityName = 'Role';
    protected string $dtoClass = RoleDto::class;

    protected $service, $permissionRepo;

    public function __construct(RoleServiceInterface $service, PermissionRepository $permissionRepo)
    {
        $this->service = $service;
        $this->permissionRepo = $permissionRepo;
    }

    public function index(Request $request)
    {
        $perPage = $request->input('length') ?? config('usermanagement.role', 10);
        $searchTerm = $request->input('search');

        return parent::dataIndex($perPage, $searchTerm);
    }

    public function create()
    {
        return $this->dataCreate();
    }

    public function store(create $request)
    {
        try {
            $response = $this->service->createRecord($request->all());

            if (!$response['status']) {
                return back()
                    ->withInput()
                    ->with('error', $response['message']);
            }

            return redirect()
                ->route($this->routePrefix . 'index')
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        return $this->dataEdit($id);
    }

    public function update(create $request, $id)
    {
        try {
            $response = $this->service->updateRecord($request->all(), $id);

            if (!$response['status']) {
                return back()
                    ->withInput()
                    ->with('error', $response['message']);
            }

            return redirect()
                ->route($this->routePrefix . 'index')
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        $response = $this->service->deleteRecord($id);

        if (!$response['status']) {
            return back()->with('error', $response['message']);
        }

        return back()->with('success', $response['message']);
    }

    public function updateOrder(Request $request)
    {
        return $this->updateOrderInternal($request, 'roles', 'id', 'display_order');
    }

    public function addPermission($id)
    {
        $data = $this->prepareCommonData('Add Permission');
        $data['RoleId'] = $id;

        $data['permissions'] = $this->permissionRepo->getAllPermission();

        $data['getRollName'] = $this->service->getRoleNameByRoleId($id); // Get the role name

        // Get the permission IDs and convert to an array
        $data['roleHasPermissions'] = $this->service->getPermissionIdsByRoleId($id);// Fetch permission IDs for the role

        return view($this->viewPrefix . '.add-permission', ['data' => $data]);
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        return $this->dataDelete($ids);
    }


    public function updateSingleStatus(Request $request)
    {
        $id = $request->input('id');

        $status = $request->input('status');

        // normalize to 1 or 0
        $statusValue = ($status === 'active') ? 1 : 0;

        $data = $this->updateStatus('roles', $id, $statusValue);

        return $data;
    }


    public function sortByAlphabet()
    {
        $updated = $this->service->sortByAlphabet('name', 'display_order');
        if ($updated) {
            return redirect()->route($this->routePrefix . 'index')->with('success', $this->entityName . ' sorted by alphabetically successfully.');
        } else {
            return redirect()->route($this->routePrefix . 'index')->with('error', 'Failed to sort ' . $this->entityName . ' by alphabet.');
        }
    }


}
