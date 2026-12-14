@extends('layouts.app')
@section('content')

<style>
    .menu-item {
        transition: 0.25s ease;
    }

    .menu-item:hover {
        border-radius: 6px;
        cursor: pointer;
        padding-left: 40px;
        transform: scale(1.03);
    }
</style>

<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Workarea</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Appzia</a></li>
                            <li class="breadcrumb-item active">Workarea</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-6 col-lg-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h4 class="card-title text-muted">Board areas</h4>
                        <h2 class="mt-3 mb-2"><i class="ri-layout-column-line text-primary me-2"></i><b>{{ $summary['areas'] }}</b></h2>
                        <p class="text-muted mb-0 mt-3">Columns in this workspace</p>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h4 class="card-title text-muted mb-0">Tickets</h4>
                        <h2 class="mt-3 mb-2"><i class="ri-ticket-line text-success me-2"></i><b>{{ $summary['tickets'] }}</b></h2>
                        <p class="text-muted mb-0 mt-3">Tickets on the board</p>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h4 class="card-title text-muted mb-0">Assigned</h4>
                        <h2 class="mt-3 mb-2"><i class="ri-user-follow-line text-info me-2"></i><b>{{ $summary['assigned'] }}</b></h2>
                        <p class="text-muted mb-0 mt-3">Tickets with an assignee</p>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h4 class="card-title text-muted mb-0">Members</h4>
                        <h2 class="mt-3 mb-2"><i class="ri-team-line text-warning me-2"></i><b>{{ $summary['members'] }}</b></h2>
                        <p class="text-muted mb-0 mt-3">People in this workspace</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="rounded shadow-sm p-4">
                    <div class="border-bottom mb-2">
                        <small class="text-muted fw-bold text-uppercase">Select Option</small>
                    </div>

                    <ul class="list-unstyled m-0">
                        <li class="py-2 menu-item">
                            <a href="{{ route('board.index') }}" class="text-decoration-none d-flex align-items-center">
                                <i class="ri-layout-column-line me-2 fs-5"></i> Board
                            </a>
                        </li>
                        <li class="py-2 menu-item">
                            <a href="{{ route('board.create') }}" class="text-decoration-none d-flex align-items-center">
                                <i class="ri-add-line me-2 fs-5"></i> New board area
                            </a>
                        </li>
                        <li class="py-2 menu-item">
                            <a href="{{ route('tickets.index') }}" class="text-decoration-none d-flex align-items-center">
                                <i class="ri-file-list-line me-2 fs-5"></i> Tickets
                            </a>
                        </li>
                        <li class="py-2 menu-item">
                            <a href="{{ route('sprint.index') }}" class="text-decoration-none d-flex align-items-center">
                                <i class="ri-timer-line me-2 fs-5"></i> Sprints
                            </a>
                        </li>
                        <li class="py-2 menu-item">
                            <a href="{{ route('sprint.create') }}" class="text-decoration-none d-flex align-items-center">
                                <i class="ri-add-circle-line me-2 fs-5"></i> New sprint
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

@stop
