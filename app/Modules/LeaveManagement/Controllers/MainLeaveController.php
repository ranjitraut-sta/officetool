<?php

namespace App\Modules\LeaveManagement\Controllers;

use App\Core\Http\BaseController;
use App\Modules\LeaveManagement\DTOs\LeaveRequestDTO;
use App\Modules\LeaveManagement\Requests\StoreLeaveRequest;
use App\Modules\LeaveManagement\Requests\UpdateLeaveRequest;
use App\Modules\LeaveManagement\Services\Interfaces\LeaveServiceInterface;
use App\Modules\LeaveManagement\Services\Interfaces\LeaveTypeServiceInterface;
use Illuminate\Http\Request;

class MainLeaveController extends BaseController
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
        $filters = $request->only(['status', 'leave_type_id', 'search', 'from_date', 'to_date']);

        $data = $this->prepareCommonData('My Leaves');
        $data['records'] = $this->service->myLeaves($this->getCurrentLoginUserId(), $filters, $perPage);
        $data['leaveTypes'] = $this->typeService->getOptions();
        $data['filters'] = $filters;

        return view('leavemanagement::leave.index', ['data' => $data]);
    }

    public function create()
    {
        $data = $this->prepareCommonData('Apply Leave');
        $data['leaveTypes'] = $this->typeService->getOptions();
        $data['record'] = null;

        return view('leavemanagement::leave.create', ['data' => $data]);
    }

    public function store(StoreLeaveRequest $request)
    {
        try {
            $dto = LeaveRequestDTO::fromArray($request->validated());
            $this->service->applyLeave($dto, $request->file('attachment'));

            return $this->redirectWithSuccess('leave.index', 'Leave request submitted successfully.');
        } catch (\Exception $e) {
            return $this->redirectBackWithErrorMessage($e->getMessage());
        }
    }

    public function show($id)
    {
        $leave = $this->service->findLeave($id);

        if ((int) $leave->user_id !== $this->getCurrentLoginUserId()) {
            abort(403, 'Unauthorized action.');
        }

        $data = $this->prepareCommonData('Leave Details');
        $data['leave'] = $leave;

        return view('leavemanagement::leave.show', ['data' => $data]);
    }

    public function edit($id)
    {
        $leave = $this->service->findLeave($id);

        if ((int) $leave->user_id !== $this->getCurrentLoginUserId()) {
            abort(403, 'Unauthorized action.');
        }

        if ($leave->status !== 'pending') {
            return redirect()->route('leave.show', $id)->with('error', 'Only pending leave requests can be edited.');
        }

        $data = $this->prepareCommonData('Edit Leave');
        $data['leaveTypes'] = $this->typeService->getOptions();
        $data['record'] = $leave;

        return view('leavemanagement::leave.create', ['data' => $data]);
    }

    public function update(UpdateLeaveRequest $request, $id)
    {
        try {
            $dto = LeaveRequestDTO::fromArray($request->validated());
            $this->service->updateLeave($id, $dto, $request->file('attachment'));

            return $this->redirectWithSuccess('leave.index', 'Leave request updated successfully.');
        } catch (\Exception $e) {
            return $this->redirectBackWithErrorMessage($e->getMessage());
        }
    }

    public function cancel($id)
    {
        try {
            $this->service->cancelLeave($id, $this->getCurrentLoginUserId());

            return $this->redirectWithSuccess('leave.index', 'Leave request cancelled successfully.');
        } catch (\Exception $e) {
            return $this->redirectBackWithErrorMessage($e->getMessage());
        }
    }

    private function getCurrentLoginUserId(): int
    {
        return auth()->id();
    }
}
