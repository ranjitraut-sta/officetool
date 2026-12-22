<?php

namespace App\Modules\LeaveManagement\Controllers;

use App\Core\Http\BaseController;
use App\Models\User;
use App\Modules\LeaveManagement\Requests\ApproveLeaveRequest;
use App\Modules\LeaveManagement\Requests\RejectLeaveRequest;
use App\Modules\LeaveManagement\Services\Interfaces\LeaveServiceInterface;
use App\Modules\LeaveManagement\Services\Interfaces\LeaveTypeServiceInterface;
use Illuminate\Http\Request;

class AdminLeaveController extends BaseController
{
    protected LeaveServiceInterface $service;
    protected LeaveTypeServiceInterface $typeService;

    public function __construct(
        LeaveServiceInterface $service,
        LeaveTypeServiceInterface $typeService
    ) {
        $this->service = $service;
        $this->typeService = $typeService;
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->input('length', 10);
        $filters = $request->only(['status', 'leave_type_id', 'user_id', 'search', 'from_date', 'to_date']);

        $data = $this->prepareCommonData('All Leave Requests');
        $data['records'] = $this->service->allLeaves($filters, $perPage);
        $data['leaveTypes'] = $this->typeService->getOptions();
        $data['users'] = User::select('id', 'name', 'email')->orderBy('name')->get();
        $data['filters'] = $filters;

        return view('leavemanagement::admin.index', ['data' => $data]);
    }

    public function show($id)
    {
        $data = $this->prepareCommonData('Leave Details');
        $data['leave'] = $this->service->findLeave($id);

        return view('leavemanagement::admin.show', ['data' => $data]);
    }

    public function approve(ApproveLeaveRequest $request, $id)
    {
        try {
            $this->service->approveLeave($id, $request->input('comment'));

            return $this->redirectBackWithSuccess('Leave request approved successfully.');
        } catch (\Exception $e) {
            return $this->redirectBackWithErrorMessage($e->getMessage());
        }
    }

    public function reject(RejectLeaveRequest $request, $id)
    {
        try {
            $this->service->rejectLeave($id, $request->input('comment'));

            return $this->redirectBackWithSuccess('Leave request rejected successfully.');
        } catch (\Exception $e) {
            return $this->redirectBackWithErrorMessage($e->getMessage());
        }
    }
}