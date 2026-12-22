@extends('admin.main.app')
@section('content')
    {{-- Search Filter --}}
    <form action="{{ route('user.index') }}" method="GET" class="position-relative">
        {{-- Close / Cross Icon --}}
        <button type="button"
            class="toggle-filter-btn-close position-absolute top-0 end-0 m-3 d-none amd-btn amd-btn-danger amd-btn-square-sm"
            aria-label="Close">
            <i class="fas fa-times"></i>
        </button>

        <div id="filterCard" class="amd-fillter-card p-4 border rounded-4 mb-4 d-none">
            <div class="row g-3 align-items-end">

                <div class="col-md-6">
                    <x-form.smart-date id="fromDate" name="from_date" label="From Date" :value="old('from_date', $data['searchCriteria']['from_date'] ?? '')"
                        :format="$data['setting']->features['ui']['date_format'] ?? 'english'" />
                </div>

                <div class="col-md-6">
                    <x-form.smart-date id="toDate" name="to_date" label="To Date" :value="old('to_date', $data['searchCriteria']['to_date'] ?? '')" :format="$data['setting']->features['ui']['date_format'] ?? 'english'" />
                </div>

                <div class="col-md-6">
                    <x-form.select-input id="userRole" label="User Role" name="role_id" :options="$data['roles']->pluck('name', 'id')"
                        :value="old('role_id', $data['searchCriteria']['role_id'] ?? '')" />
                </div>

                <div class="col-md-6">
                    <x-form.select-input id="registerVia" label="Register Via" name="is_system_created" :options="['1' => 'System', '0' => 'Manual']"
                        :value="old('is_system_created', $data['searchCriteria']['is_system_created'] ?? '')" />
                </div>

                <div class="col-md-6">
                    <x-form.select-input id="userStatus" label="User Status" name="status" :options="$data['statuses']"
                        :value="old('status', $data['searchCriteria']['status'] ?? '')" />
                </div>


                <div class="col-md-6">
                    <x-form.text-input id="keywords" label="Keywords" name="keywords" :value="old('keywords', $data['searchCriteria']['keywords'] ?? '')"
                        :placeholder="'email address, name etc..'" />
                </div>

                <div class="col-12 d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('user.index') }}"
                        class="btn btn-outline-danger amd-btn-small rounded-pill px-4">Reset</a>
                    <button type="submit" class="amd-btn amd-btn-primary amd-btn-sm rounded-pill px-4">Apply</button>
                </div>

            </div>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        {{-- Header Section --}}
        <x-table.top-header title="User list" :createRoute="route('user.create')" createLabel="Add New" :isSearch="true" :column="true"
            columnLabel="Columns Manage" :tableId="'manualUserList'" />

        <div class="card-body">
            <!-- Bulk Actions will be dynamically created by JS -->

            <!-- Table -->
            <div class="amd-soft-table-wrapper bulk-enabled" data-bulk-delete-url="{{ route('user.bulk.delete') }}">
                {{-- Filter --}}
                <x-table.filter :action="route('user.index')" :search="false" :placeholder="'Search Users'" />

                <table class="amd-soft-table" role="grid" aria-describedby="table-description" data-column-manage="true"
                    id="manualUserList">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="select-all"
                                    class="form-check-input amd-colored-check primary checkedAll">
                            </th>
                            <th>S.N.</th>
                            <th>Role</th>
                            <th>User Name</th>
                            <th>Email</th>
                            <th>Last Login</th>
                            <th>Registered Via</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="sortable-table" data-sort-url="{{ route('user.order') }}">
                        @foreach ($data['records'] as $item)
                            <tr data-id="{{ $item['id'] }}" data-display-order="{{ $item['display_order'] ?? '' }}">
                                <td>
                                    <input type="checkbox" class="row-select form-check-input amd-colored-check primary"
                                        value="{{ $item['id'] }}">
                                </td>
                                <td class="serial-number">
                                    {{ ($data['records']->currentPage() - 1) * $data['records']->perPage() + $loop->iteration }}
                                </td>
                                <td>{{ $item['role_name'] }}</td>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ $item['email'] }}</td>
                                <td>{{ $item['last_login'] }}</td>
                                <td>
                                    <x-table.smart-badge :value="$item['is_system_created']" :map="[
                                        1 => 'System',
                                        0 => 'Manual',
                                    ]" />
                                </td>

                                <td>
                                    <span class="badge {{ $item['status']['status_color'] }}">
                                        {{ $item['status']['status_label'] }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light dropdown-toggle" type="button"
                                            id="moduleAction{{ $item['id'] }}" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            <i class="fas fa-cog text-amd-primary me-1"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end"
                                            aria-labelledby="moduleAction{{ $item['id'] }}">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('user.edit', $item['id']) }}">
                                                    <i class="fas fa-edit me-2"></i>
                                                    Edit
                                                </a>
                                            </li>

                                            <li>
                                                <a class="dropdown-item" href="{{ route('user.suspend', $item['id']) }}">
                                                    @if ($item['status']['value'] == 'suspended')
                                                        <i class="fas fa-ban me-2"></i>
                                                        Active User Account
                                                    @else
                                                        <i class="fas fa-ban me-2"></i>
                                                        Suspend user account
                                                    @endif
                                                </a>
                                            </li>


                                            @if ($item['status']['value'] === 'confirmationPending')
                                                <li>
                                                    <a class="dropdown-item text-success"
                                                        href="{{ route('user.active', $item['id']) }}">
                                                        <i class="fas fa-check me-2"></i>
                                                        Confirm Account
                                                    </a>
                                                </li>
                                            @endif

                                            <li>
                                                <form action="{{ route('user.destroy', $item['id']) }}" method="POST"
                                                    class="delete-form">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button class="dropdown-item text-danger" type="submit">
                                                        <i class="fas fa-trash me-2"></i>
                                                        Delete
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{-- Pagination --}}
                <x-table.pagination :records="$data['records']" />
            </div>
        </div>
    </div>
    <!-- Column Manager Modal -->
    <x-table.manage-columns-modal />
@endsection
