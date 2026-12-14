@extends('layouts.app')
@section('content')
@php
    $style = is_array($company->style) ? $company->style : [];
    $hex = function ($value, $fallback) {
        return preg_match('/^#[0-9A-Fa-f]{6}$/', (string) $value) ? $value : $fallback;
    };
    $luma = function ($value) {
        $value = ltrim((string) $value, '#');
        $red = hexdec(substr($value, 0, 2));
        $green = hexdec(substr($value, 2, 2));
        $blue = hexdec(substr($value, 4, 2));

        return (0.299 * $red + 0.587 * $green + 0.114 * $blue) / 255;
    };
    $accent = $hex($style['backgroundColor'] ?? null, $hex($style['color'] ?? null, '#04a2b3'));
    $iconColor = $hex($style['color'] ?? null, '#ffffff');
    $tileColor = $hex($style['backgroundColor'] ?? null, $luma($iconColor) > 0.62 ? '#0f172a' : '#f8fafc');
    if (abs($luma($iconColor) - $luma($tileColor)) < 0.2) {
        $tileColor = $luma($iconColor) > 0.55 ? '#0f172a' : '#ffffff';
        $iconColor = $tileColor === '#ffffff' ? '#0f172a' : '#ffffff';
    }
    $icon = preg_match('/^fa-solid fa-[a-z0-9-]+$/', (string) $company->icon) ? $company->icon : 'fa-solid fa-building';
    $place = collect([$company->city, $company->country])->filter()->implode(', ');
    $website = trim((string) $company->website);
    $websiteUrl = $website === '' ? '' : (preg_match('/^https?:\/\//i', $website) ? $website : 'https://' . $website);
    $you = $members->firstWhere('id', auth()->id());
    $yourRole = $you ? $you->pivot->role : null;
    $opened = optional($company->created_at)->format('d M Y');

    $face = function ($user) {
        $name = trim($user->name . ' ' . ($user->last_name ?? ''));
        $image = $user->profile_image ?? null;
        $hasPhoto = $image && $image !== 'default.svg';
        $parts = preg_split('/\s+/', $name);
        $initials = count($parts) > 1
            ? strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1))
            : strtoupper(substr($name, 0, 2));
        $colors = ['#0d6efd', '#6610f2', '#6f42c1', '#d63384', '#dc3545', '#fd7e14', '#198754', '#20c997', '#0aa2c0'];

        return [
            'name' => $name !== '' ? $name : 'Unknown',
            'photo' => $hasPhoto ? asset('web/uploads/profile_image/' . $image) : null,
            'initials' => $initials ?: '?',
            'color' => $colors[abs(crc32($name)) % count($colors)],
        ];
    };
@endphp

<style>
    .co-stage {
        --co: {{ $accent }};
    }

    .co-hero {
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        padding: 28px;
        color: #e8eef7;
        background:
            radial-gradient(520px 240px at 100% 0%, color-mix(in srgb, var(--co) 55%, transparent), transparent 62%),
            linear-gradient(155deg, #0b1220 0%, #121a2b 58%, #0e1726 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 24px 50px rgba(8, 15, 30, 0.28);
    }

    .co-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.045) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
        background-size: 32px 32px;
        mask-image: linear-gradient(180deg, #000 20%, transparent 88%);
        pointer-events: none;
    }

    .co-hero-inner,
    .co-stats,
    .co-panel {
        position: relative;
        z-index: 1;
    }

    .co-kicker {
        letter-spacing: 0.16em;
        text-transform: uppercase;
        font-size: 11px;
        color: rgba(232, 238, 247, 0.62);
    }

    .co-title {
        margin: 8px 0 0;
        font-size: clamp(28px, 4vw, 42px);
        line-height: 1.05;
        letter-spacing: -0.04em;
        font-weight: 600;
        color: #fff;
    }

    .co-mark {
        width: 74px;
        height: 74px;
        border-radius: 22px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        box-shadow: 0 0 0 6px color-mix(in srgb, var(--co) 22%, transparent), 0 16px 30px rgba(0, 0, 0, 0.28);
        flex-shrink: 0;
    }

    .co-mark i {
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        font-style: normal;
        line-height: 1;
        color: inherit;
    }

    .co-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 16px;
    }

    .co-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 999px;
        padding: 6px 12px;
        font-size: 12px;
        color: #e8eef7;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .co-edit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border-radius: 999px;
        padding: 9px 16px;
        color: #fff;
        text-decoration: none;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.18);
        transition: background 0.2s ease, color 0.2s ease;
    }

    .co-edit:hover {
        background: #fff;
        color: #0f172a;
    }

    .co-stat {
        position: relative;
        overflow: hidden;
        height: 100%;
        border-radius: 18px;
        padding: 16px 16px 18px;
        background: var(--bs-secondary-bg);
        border: 1px solid var(--bs-border-color);
    }

    .co-stat::after {
        content: "";
        position: absolute;
        left: 16px;
        right: 16px;
        bottom: 0;
        height: 2px;
        background: linear-gradient(90deg, var(--co), transparent);
    }

    .co-stat small {
        display: block;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        font-size: 11px;
        color: var(--bs-secondary-color);
    }

    .co-stat strong {
        display: block;
        margin-top: 6px;
        font-size: 32px;
        line-height: 1;
        letter-spacing: -0.04em;
        font-variant-numeric: tabular-nums;
        color: var(--bs-emphasis-color);
    }

    .co-panel {
        height: 100%;
        border-radius: 22px;
        padding: 22px;
        background: var(--bs-secondary-bg);
        border: 1px solid var(--bs-border-color);
    }

    .co-label {
        letter-spacing: 0.14em;
        text-transform: uppercase;
        font-size: 11px;
        color: var(--bs-secondary-color);
    }

    .co-ring {
        width: 64px;
        height: 64px;
        padding: 3px;
        border-radius: 50%;
        background: linear-gradient(145deg, var(--co), transparent 72%);
        flex-shrink: 0;
    }

    .co-avatar,
    .co-initials {
        width: 100%;
        height: 100%;
        border-radius: 50%;
    }

    .co-avatar {
        object-fit: cover;
        display: block;
    }

    .co-initials {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
    }

    .co-mini .co-ring {
        width: 46px;
        height: 46px;
    }

    .co-mini .co-initials {
        font-size: 14px;
    }

    .co-spec {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
    }

    @media (min-width: 768px) {
        .co-spec {
            grid-template-columns: 1fr 1fr;
        }

        .co-spec .co-span {
            grid-column: 1 / -1;
        }
    }

    .co-field {
        border-radius: 14px;
        padding: 12px 14px;
        background: var(--bs-tertiary-bg);
    }

    .co-field i {
        color: var(--co);
    }

    .co-field a {
        color: inherit;
        text-decoration: none;
    }

    .co-field a:hover {
        color: var(--co);
    }

    .co-team {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 12px;
    }

    .co-member {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        border-radius: 16px;
        padding: 12px;
        background: var(--bs-secondary-bg);
        border: 1px solid var(--bs-border-color);
        transition: transform 0.2s ease, border-color 0.2s ease;
    }

    .co-member:hover {
        transform: translateY(-2px);
        border-color: color-mix(in srgb, var(--co) 55%, var(--bs-border-color));
    }

    .co-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #94a3b8;
        box-shadow: 0 0 0 4px rgba(148, 163, 184, 0.16);
    }

    .co-dot.active {
        background: #22c55e;
        box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.16);
    }

    .co-dot.terminated {
        background: #ef4444;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.16);
    }

    .co-owner + .co-owner {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid var(--bs-border-color);
    }
</style>

<div class="page-content">
    <div class="container-fluid co-stage">
        <section class="co-hero mb-3">
            <div class="co-hero-inner d-flex flex-wrap align-items-start justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="co-mark" style="background: {{ $tileColor }}; color: {{ $iconColor }};"><i class="{{ $icon }}"></i></span>
                    <div>
                        <div class="co-kicker">Workspace</div>
                        <h1 class="co-title">{{ $company->name }}</h1>
                    </div>
                </div>
                @if(auth()->user()->role($company->id) === 'owner')
                    <a href="{{ route('user.settings') }}" class="co-edit">
                        <i class="ri-edit-line"></i> Edit workspace
                    </a>
                @endif
            </div>
            <div class="co-chips">
                <span class="co-chip"><i class="ri-map-pin-line"></i> {{ $place !== '' ? $place : 'Location not added' }}</span>
                @if($yourRole)
                    <span class="co-chip"><i class="ri-user-star-line"></i> Your role · {{ $roles[$yourRole] ?? ucfirst($yourRole) }}</span>
                @endif
                <span class="co-chip"><i class="ri-calendar-line"></i> Opened {{ $opened ?: '—' }}</span>
                <span class="co-chip"><i class="ri-team-line"></i> {{ $members->count() }} employees</span>
            </div>
        </section>

        <div class="row g-2 mb-3 co-stats">
            <div class="col-6 col-md-4 col-xl">
                <div class="co-stat">
                    <small>Employees</small>
                    <strong>{{ $members->count() }}</strong>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <div class="co-stat">
                    <small>Owners</small>
                    <strong>{{ $roleCounts['owner'] }}</strong>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <div class="co-stat">
                    <small>HR</small>
                    <strong>{{ $roleCounts['hr'] }}</strong>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <div class="co-stat">
                    <small>Accountants</small>
                    <strong>{{ $roleCounts['accountant'] }}</strong>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <div class="co-stat">
                    <small>Inventory</small>
                    <strong>{{ $roleCounts['inventory_manager'] }}</strong>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-lg-5">
                <section class="co-panel">
                    <div class="co-label mb-3">Owner</div>
                    @forelse($owners as $owner)
                        @php $person = $face($owner); @endphp
                        <div class="co-owner d-flex gap-3">
                            <span class="co-ring">
                                @if($person['photo'])
                                    <img class="co-avatar" src="{{ $person['photo'] }}" alt="{{ $person['name'] }}">
                                @else
                                    <span class="co-initials" style="background: {{ $person['color'] }}">{{ $person['initials'] }}</span>
                                @endif
                            </span>
                            <div class="min-w-0">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-semibold">{{ $person['name'] }}</span>
                                    <span class="co-dot {{ $owner->status }}"></span>
                                </div>
                                <div class="text-muted small mb-2 text-capitalize">Owner · {{ $owner->status ?: 'status unknown' }}</div>
                                <div class="small text-truncate">{{ $owner->email ?: '—' }}</div>
                                <div class="small">{{ $owner->phone ?: '—' }}</div>
                                <div class="small text-muted">{{ $owner->employe_number ?: 'No employee number' }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted">No owner is assigned to this workspace.</div>
                    @endforelse
                </section>
            </div>

            <div class="col-lg-7">
                <section class="co-panel">
                    <div class="co-label mb-3">Company details</div>
                    <div class="co-spec">
                        <div class="co-field">
                            <div class="co-label mb-1"><i class="ri-mail-line"></i> Email</div>
                            @if($company->email)
                                <a href="mailto:{{ $company->email }}">{{ $company->email }}</a>
                            @else
                                —
                            @endif
                        </div>
                        <div class="co-field">
                            <div class="co-label mb-1"><i class="ri-phone-line"></i> Phone</div>
                            @if($company->phone)
                                <a href="tel:{{ $company->phone }}">{{ $company->phone }}</a>
                            @else
                                —
                            @endif
                        </div>
                        <div class="co-field">
                            <div class="co-label mb-1"><i class="ri-global-line"></i> Website</div>
                            @if($websiteUrl)
                                <a href="{{ $websiteUrl }}" target="_blank" rel="noopener">{{ $website }}</a>
                            @else
                                —
                            @endif
                        </div>
                        <div class="co-field">
                            <div class="co-label mb-1"><i class="ri-calendar-line"></i> Opened</div>
                            <div>{{ $opened ?: '—' }}</div>
                        </div>
                        <div class="co-field">
                            <div class="co-label mb-1"><i class="ri-flag-line"></i> Country</div>
                            <div>{{ $company->country ?: '—' }}</div>
                        </div>
                        <div class="co-field">
                            <div class="co-label mb-1"><i class="ri-building-2-line"></i> City</div>
                            <div>{{ $company->city ?: '—' }}</div>
                        </div>
                        <div class="co-field co-span">
                            <div class="co-label mb-1"><i class="ri-map-pin-line"></i> Address</div>
                            <div>{{ $company->address ?: '—' }}</div>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <section class="co-panel">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="co-label">Employees</div>
                <div class="text-muted small">{{ $members->count() }}</div>
            </div>
            @if($members->isEmpty())
                <div class="text-muted">No employees are in this workspace yet.</div>
            @else
                <div class="co-team">
                    @foreach($members as $member)
                        @php
                            $person = $face($member);
                            $roleKey = $member->pivot->role;
                        @endphp
                        <article class="co-member co-mini">
                            <span class="co-ring">
                                @if($person['photo'])
                                    <img class="co-avatar" src="{{ $person['photo'] }}" alt="{{ $person['name'] }}">
                                @else
                                    <span class="co-initials" style="background: {{ $person['color'] }}">{{ $person['initials'] }}</span>
                                @endif
                            </span>
                            <div class="min-w-0">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-semibold text-truncate">{{ $person['name'] }}</span>
                                    <span class="co-dot {{ $member->status }}"></span>
                                </div>
                                <div class="text-muted small text-truncate">{{ $roles[$roleKey] ?? ucfirst((string) $roleKey) }}</div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</div>
@stop
