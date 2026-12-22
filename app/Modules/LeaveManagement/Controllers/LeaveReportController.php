<?php

namespace App\Modules\LeaveManagement\Controllers;

use App\Core\Http\BaseController;
use App\Modules\LeaveManagement\Services\Interfaces\LeaveReportServiceInterface;
use App\Models\User;
use Illuminate\Http\Request;

class LeaveReportController extends BaseController
{
    protected LeaveReportServiceInterface $service;

    public function __construct(LeaveReportServiceInterface $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);

        if ($year < 2000 || $year > 2100) {
            $year = now()->year;
        }

        if ($month < 1 || $month > 12) {
            $month = now()->month;
        }

        $data = $this->prepareCommonData('Monthly Leave Report');
        $data['report'] = $this->service->monthlyReport($year, $month);
        $data['selectedYear'] = $year;
        $data['selectedMonth'] = $month;

        return view('leavemanagement::report.index', ['data' => $data]);
    }

    public function singleUser(Request $request, int $userId)
    {
        $user = User::find($userId);

        if (! $user) {
            abort(404, 'User not found.');
        }

        $from = $request->input('from', now()->firstOfMonth()->toDateString());
        $to = $request->input('to', now()->endOfMonth()->toDateString());

        if ($from > $to) {
            $tmp = $from;
            $from = $to;
            $to = $tmp;
        }

        $data = $this->prepareCommonData("Leave Report – {$user->name}");
        $data['report'] = $this->service->singleUserReportByRange($userId, $from, $to);
        $data['user'] = $user;
        $data['from'] = $from;
        $data['to'] = $to;

        return view('leavemanagement::report.single-user', ['data' => $data]);
    }

    public function users(Request $request)
    {
        $search = $request->input('search', '');

        $query = User::select('id', 'name', 'email', 'role_id')
            ->when($search, fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            }))
            ->orderBy('name');

        $data = $this->prepareCommonData('Select Employee – Leave Report');
        $data['users'] = $query->get();
        $data['search'] = $search;

        return view('leavemanagement::report.users', ['data' => $data]);
    }
}