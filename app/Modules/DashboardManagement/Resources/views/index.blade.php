@extends('admin.main.app')
@section('content')

    <div class="row g-4 p-3 align-items-stretch">
        <div class="col-lg-12 col-md-12">
            <div class="amd-card shadow-sm p-4 h-100 rounded-4" style="background: #fff;">
                <div class="row g-4">
                    @include('dashboardmanagement::Partials.userStat', $data['userReport'])
                </div>
            </div>
        </div>
    </div>

@endsection
