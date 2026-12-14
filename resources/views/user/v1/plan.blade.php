@extends('layouts.app')
@section('content')

@php
    $roleLabels = [
        'owner' => 'Owner',
        'hr' => 'HR',
        'accountant' => 'Accountant',
        'inventory_manager' => 'Inventory manager',
    ];
    $fullName = function ($person) {
        return trim($person->name . ' ' . ($person->last_name ?? ''));
    };
@endphp

<style>
    .plan-hero {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 20px;
    }
    .plan-price {
        font-size: 40px;
        font-weight: 600;
        letter-spacing: -0.03em;
        line-height: 1;
    }
    .plan-price span {
        font-size: 15px;
        font-weight: 500;
        color: var(--bs-secondary-color);
    }
    .plan-features {
        list-style: none;
        margin: 16px 0 0;
        padding: 0;
        display: grid;
        gap: 8px;
    }
    .plan-features li {
        display: flex;
        gap: 8px;
        align-items: flex-start;
    }
    .plan-stat {
        min-width: 140px;
        padding: 14px 16px;
        border: 1px solid var(--bs-border-color);
        border-radius: 12px;
    }
    .plan-stat b {
        display: block;
        font-size: 22px;
        line-height: 1.1;
    }
    .upgrade-card {
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .upgrade-card.is-current {
        border-color: var(--bs-primary);
    }
    .workspace-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        flex-shrink: 0;
    }
    .employee-face {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
    }
</style>

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">My plan</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Appzia</a></li>
                            <li class="breadcrumb-item active">My plan</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <div class="plan-hero">
                    <div>
                        <small class="text-muted fw-bold">CURRENT PLAN</small>
                        @if($plan)
                            <h3 class="mt-2 mb-1">{{ $plan->title }}</h3>
                            <p class="text-muted mb-2">{{ $plan->description }}</p>
                            <div class="plan-price">${{ number_format($plan->price, 0) }} <span>/month</span></div>
                        @else
                            <h3 class="mt-2 mb-1">No plan on file</h3>
                            <p class="text-muted mb-0">Choose a plan below. New purchases are saved on your account.</p>
                        @endif
                        @if(count($features))
                            <ul class="plan-features">
                                @foreach($features as $feature)
                                    <li><i class="fa-solid fa-check text-success mt-1"></i><span>{{ $feature }}</span></li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <div class="d-flex flex-wrap gap-2 align-self-start">
                        <div class="plan-stat">
                            <b>{{ $workspaces->count() }}</b>
                            <span class="text-muted small">Workspaces created</span>
                        </div>
                        <div class="plan-stat">
                            <b>{{ $employees->count() }}</b>
                            <span class="text-muted small">Employees</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 border-bottom pb-2 mb-3">
                    <i class="ri-arrow-up-circle-line fs-5"></i>
                    <small class="text-muted fw-bold">UPGRADE</small>
                </div>
                @error('plan_id')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                @if($plans->isEmpty())
                    <p class="text-muted mb-0">No plans are available right now.</p>
                @else
                    <div class="row g-3">
                        @foreach($plans as $option)
                            @php
                                $isCurrent = $plan && (int) $option->id === (int) $plan->id;
                                $canUpgrade = !$plan || (int) $option->price > (int) $plan->price;
                                $optionFeatures = preg_split('/\r\n|\r|\n/', trim((string) $option->instructions));
                                $optionFeatures = array_values(array_filter(array_map(function ($line) {
                                    return trim(ltrim(trim($line), "-•*"));
                                }, $optionFeatures ?: [])));
                            @endphp
                            <div class="col-md-6 col-xl-4">
                                <div class="card upgrade-card mb-0 {{ $isCurrent ? 'is-current' : '' }}">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex justify-content-between gap-2">
                                            <h5 class="mb-1">{{ $option->title }}</h5>
                                            @if($isCurrent)
                                                <span class="badge bg-primary">Current</span>
                                            @endif
                                        </div>
                                        <p class="text-muted small mb-2">{{ $option->description }}</p>
                                        <div class="fw-semibold mb-2">${{ number_format($option->price, 0) }} <span class="fw-normal text-muted">/month</span></div>
                                        @if(count($optionFeatures))
                                            <ul class="plan-features small mb-3">
                                                @foreach($optionFeatures as $feature)
                                                    <li><i class="fa-solid fa-check text-success mt-1"></i><span>{{ $feature }}</span></li>
                                                @endforeach
                                            </ul>
                                        @endif
                                        <div class="mt-auto">
                                            @if($isCurrent)
                                                <button type="button" class="btn btn-light w-100" disabled>Current plan</button>
                                            @elseif($canUpgrade)
                                                <form method="POST" action="{{ route('purchase.plan') }}">
                                                    @csrf
                                                    <input type="hidden" name="plan_id" value="{{ $option->id }}">
                                                    <button type="submit" class="btn btn-primary w-100">{{ $plan ? 'Upgrade' : 'Choose plan' }}</button>
                                                </form>
                                            @else
                                                <button type="button" class="btn btn-light w-100" disabled>Lower than your plan</button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 border-bottom pb-2 mb-3">
                    <i class="ri-building-line fs-5"></i>
                    <small class="text-muted fw-bold">CREATED WORKSPACES</small>
                </div>
                @if($workspaces->isEmpty())
                    <p class="text-muted mb-0">You have not created a workspace yet.</p>
                @else
                    <div class="row g-3">
                        @foreach($workspaces as $workspace)
                            @php
                                $icon = preg_match('/^fa-solid fa-[a-z0-9-]+$/', (string) $workspace->icon) ? $workspace->icon : 'fa-solid fa-building';
                                $memberCount = $workspace->users->reject(function ($member) {
                                    return (int) $member->id === (int) auth()->id();
                                })->count();
                            @endphp
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <div class="d-flex gap-3">
                                        <span class="workspace-icon"><i class="{{ $icon }}"></i></span>
                                        <div>
                                            <h5 class="mb-1">{{ $workspace->name }}</h5>
                                            <div class="text-muted small">{{ $memberCount }} {{ $memberCount === 1 ? 'employee' : 'employees' }}</div>
                                        </div>
                                    </div>
                                    <div class="row g-2 mt-3 small">
                                        <div class="col-sm-6"><span class="text-muted">Email</span><div>{{ $workspace->email ?: '—' }}</div></div>
                                        <div class="col-sm-6"><span class="text-muted">Phone</span><div>{{ $workspace->phone ?: '—' }}</div></div>
                                        <div class="col-sm-6"><span class="text-muted">Website</span><div>{{ $workspace->website ?: '—' }}</div></div>
                                        <div class="col-sm-6"><span class="text-muted">Location</span><div>{{ trim(($workspace->city ?: '') . ($workspace->city && $workspace->country ? ', ' : '') . ($workspace->country ?: '')) ?: '—' }}</div></div>
                                        <div class="col-12"><span class="text-muted">Address</span><div>{{ $workspace->address ?: '—' }}</div></div>
                                        <div class="col-12"><span class="text-muted">Created</span><div>{{ optional($workspace->created_at)->format('d M Y') }}</div></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 border-bottom pb-2 mb-3">
                    <i class="ri-team-line fs-5"></i>
                    <small class="text-muted fw-bold">EMPLOYEES</small>
                </div>
                @if($employees->isEmpty())
                    <p class="text-muted mb-0">No employees are in the workspaces you created.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Contact</th>
                                    <th>Number</th>
                                    <th>Role</th>
                                    <th>Workspace</th>
                                    <th>Status</th>
                                    <th>Location</th>
                                    <th>ID card</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($employees as $row)
                                    @php
                                        $person = $row['user'];
                                        $photo = $person->profile_image && $person->profile_image !== 'default.svg'
                                            ? asset('web/uploads/profile_image/' . $person->profile_image)
                                            : null;
                                        $status = $person->status ?: 'inactive';
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if($photo)
                                                    <img class="employee-face" src="{{ $photo }}" alt="">
                                                @else
                                                    <span class="employee-face d-inline-flex align-items-center justify-content-center bg-light"><i class="fa-solid fa-user text-muted"></i></span>
                                                @endif
                                                <div>
                                                    <div class="fw-semibold">{{ $fullName($person) }}</div>
                                                    <div class="text-muted small text-capitalize">{{ $person->gender ?: 'Gender not set' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>{{ $person->email }}</div>
                                            <div class="text-muted small">{{ $person->phone ?: 'No phone' }}</div>
                                        </td>
                                        <td>{{ $person->employe_number ?: '—' }}</td>
                                        <td>{{ $roleLabels[$row['role']] ?? ucfirst(str_replace('_', ' ', (string) $row['role'])) }}</td>
                                        <td>{{ $row['workspace']->name }}</td>
                                        <td><span class="badge {{ $status === 'active' ? 'bg-success' : ($status === 'terminated' ? 'bg-danger' : 'bg-secondary') }}">{{ ucfirst($status) }}</span></td>
                                        <td>
                                            <div>{{ trim(($person->city ?: '') . ($person->city && $person->country ? ', ' : '') . ($person->country ?: '')) ?: '—' }}</div>
                                            <div class="text-muted small">{{ $person->address ?: 'No address' }}</div>
                                        </td>
                                        <td>{{ $person->id_card ?: '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@stop
