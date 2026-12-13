@extends('layouts.app')

@section('title', 'Branch Details')
@section('page-heading', 'Branch Details')

@section('content')
@php
    use Illuminate\Support\Carbon;

    $createdAt = !empty($branch->created_at)
        ? Carbon::parse($branch->created_at)->format('d M Y')
        : '—';

    $updatedAt = !empty($branch->updated_at)
        ? Carbon::parse($branch->updated_at)->format('d M Y')
        : '—';

    $staffCount = $staffCount ?? 0;
@endphp

<style>
.branch-page {
    --b-primary: #15803d;
    --b-dark: #14532d;
    --b-border: var(--border-color, #e2e8f0);
    --b-muted: var(--text-muted, #64748b);
    --b-card: var(--card-bg, #fff);
    --b-text: var(--text-color, #1e293b);
    --b-soft: var(--hover-bg, #f1f5f9);

    width: calc(100% + 16px);
    margin: 0 0 0 -8px !important;
    padding: 0 !important;
    max-width: none;
    min-width: 0;
    color: var(--b-text);
    font-family: inherit;
}

.branch-page,
.branch-page * {
    box-sizing: border-box;
}

.branch-card {
    background: var(--b-card);
    border: 1px solid var(--b-border);
    border-radius: 12px;
    padding: 19px;
    margin-bottom: 15px;
}

.branch-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 16px;
}

.branch-name {
    font-size: 22px;
    font-weight: 800;
    margin: 0;
    line-height: 1.35;
    overflow-wrap: anywhere;
    color: var(--b-text);
}

.branch-code {
    font-size: 12px;
    color: var(--b-muted);
    margin-top: 6px;
}

.branch-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border-radius: 8px;
    padding: 9px 13px;
    min-height: 36px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    border: 1px solid var(--b-border);
    white-space: nowrap;
    font-family: inherit;
    transition: background .18s ease, border-color .18s ease, color .18s ease;
}

.branch-btn-primary {
    background: var(--b-primary);
    border-color: var(--b-primary);
    color: #fff;
}

.branch-btn-primary:hover {
    background: var(--b-dark);
    border-color: var(--b-dark);
    color: #fff;
}

.branch-btn-light {
    background: var(--b-soft);
    color: var(--b-text);
}

.branch-btn-light:hover {
    filter: brightness(.96);
    color: var(--b-text);
}

.branch-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 750;
}

.branch-active {
    background: rgba(22, 163, 74, .12);
    color: #16a34a;
}

.branch-inactive {
    background: rgba(220, 38, 38, .10);
    color: #dc2626;
}

.branch-main {
    background: rgba(21, 128, 61, .12);
    color: #15803d;
}

.branch-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 15px;
}

.branch-stat {
    background: var(--b-card);
    border: 1px solid var(--b-border);
    border-radius: 11px;
    padding: 15px;
    min-width: 0;
}

.branch-stat-label {
    font-size: 11px;
    color: var(--b-muted);
    font-weight: 650;
}

.branch-stat-value {
    font-size: 21px;
    font-weight: 800;
    margin-top: 7px;
    overflow-wrap: anywhere;
    color: var(--b-text);
}

.branch-section-title {
    font-size: 14px;
    font-weight: 800;
    margin: 0 0 16px;
    color: var(--b-text);
}

.branch-details {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}

.branch-detail {
    min-width: 0;
}

.branch-detail.full {
    grid-column: 1 / -1;
}

.branch-detail label {
    display: block;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: .5px;
    color: var(--b-muted);
    font-weight: 750;
    margin-bottom: 6px;
}

.branch-detail div {
    font-size: 13px;
    font-weight: 600;
    overflow-wrap: anywhere;
    color: var(--b-text);
    line-height: 1.55;
}

.branch-actions {
    display: flex;
    gap: 9px;
    flex-wrap: wrap;
    align-items: center;
}

.branch-actions form {
    display: inline-flex;
    margin: 0;
}

.branch-actions button {
    font-family: inherit;
}

.branch-page a:focus-visible,
.branch-page button:focus-visible {
    outline: 2px solid var(--b-primary);
    outline-offset: 2px;
}

@media (max-width: 650px) {
    .branch-page {
        width: 100%;
        margin: 0 !important;
        padding: 0 !important;
    }

    .branch-stats {
        grid-template-columns: 1fr;
        gap: 9px;
    }

    .branch-details {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .branch-detail.full {
        grid-column: auto;
    }

    .branch-card {
        padding: 15px;
        margin-bottom: 12px;
    }

    .branch-name {
        font-size: 20px;
    }

    .branch-actions {
        width: 100%;
    }

    .branch-actions > a,
    .branch-actions > form {
        flex: 1 1 auto;
    }

    .branch-actions > form button {
        width: 100%;
    }

    .branch-top > .branch-actions {
        width: 100%;
    }
}

@media (max-width: 380px) {
    .branch-btn {
        padding: 9px 10px;
        font-size: 11px;
    }
}

html.dark .branch-page,
body.dark .branch-page,
[data-theme="dark"] .branch-page {
    --b-card: #17231b;
    --b-text: #e5eee8;
    --b-muted: #9aaba0;
    --b-border: #2b3b30;
    --b-soft: #203329;
}
</style>

<div class="branch-page">

    {{-- Branch heading --}}
    <div class="branch-top">
        <div>
            <div style="font-size:12px;color:var(--b-muted);margin-bottom:8px">
                Branch Management / Branch Details
            </div>

            <h2 class="branch-name">
                {{ $branch->name ?? 'Unnamed branch' }}
            </h2>

            <div class="branch-code">
                Branch code: {{ $branch->code ?: 'Not assigned' }}
            </div>

            <div style="display:flex;gap:7px;flex-wrap:wrap;margin-top:11px">
                @if($branch->is_main)
                    <span class="branch-status branch-main">
                        <i class="fa-solid fa-star"></i>
                        Main branch
                    </span>
                @endif

                @if($branch->is_active)
                    <span class="branch-status branch-active">
                        <i class="fa-solid fa-circle-check"></i>
                        Active
                    </span>
                @else
                    <span class="branch-status branch-inactive">
                        <i class="fa-solid fa-circle-xmark"></i>
                        Inactive
                    </span>
                @endif
            </div>
        </div>

        <div class="branch-actions">
            <a href="{{ route('branches.index') }}" class="branch-btn branch-btn-light">
                <i class="fa-solid fa-arrow-left"></i>
                Back
            </a>

            <a href="{{ route('branches.edit', ['branch' => $branch->id]) }}"
               class="branch-btn branch-btn-primary">
                <i class="fa-solid fa-pen"></i>
                Edit branch
            </a>
        </div>
    </div>

    {{-- Branch statistics --}}
    <div class="branch-stats">

        <div class="branch-stat">
            <div class="branch-stat-label">
                <i class="fa-solid fa-users" style="color:var(--b-primary);margin-right:5px"></i>
                Assigned staff
            </div>

            <div class="branch-stat-value">
                {{ number_format($staffCount) }}
            </div>
        </div>

        <div class="branch-stat">
            <div class="branch-stat-label">
                <i class="fa-solid fa-calendar-plus" style="color:var(--b-primary);margin-right:5px"></i>
                Created
            </div>

            <div class="branch-stat-value" style="font-size:16px">
                {{ $createdAt }}
            </div>
        </div>

        <div class="branch-stat">
            <div class="branch-stat-label">
                <i class="fa-solid fa-clock" style="color:var(--b-primary);margin-right:5px"></i>
                Last updated
            </div>

            <div class="branch-stat-value" style="font-size:16px">
                {{ $updatedAt }}
            </div>
        </div>

    </div>

    {{-- Branch information --}}
    <div class="branch-card">
        <h3 class="branch-section-title">
            <i class="fa-solid fa-building" style="color:var(--b-primary);margin-right:8px"></i>
            Branch information
        </h3>

        <div class="branch-details">

            <div class="branch-detail">
                <label>Branch name</label>
                <div>{{ $branch->name ?: 'Not provided' }}</div>
            </div>

            <div class="branch-detail">
                <label>Branch code</label>
                <div>{{ $branch->code ?: 'Not provided' }}</div>
            </div>

            <div class="branch-detail">
                <label>Phone number</label>
                <div>{{ $branch->phone ?: 'Not provided' }}</div>
            </div>

            <div class="branch-detail">
                <label>Email address</label>
                <div>{{ $branch->email ?: 'Not provided' }}</div>
            </div>

        </div>
    </div>

    {{-- Location details --}}
    <div class="branch-card">
        <h3 class="branch-section-title">
            <i class="fa-solid fa-location-dot" style="color:var(--b-primary);margin-right:8px"></i>
            Location details
        </h3>

        <div class="branch-details">

            <div class="branch-detail">
                <label>Country</label>
                <div>{{ $branch->country ?: 'Not provided' }}</div>
            </div>

            <div class="branch-detail">
                <label>County / State</label>
                <div>{{ $branch->county ?: 'Not provided' }}</div>
            </div>

            <div class="branch-detail">
                <label>Town / City</label>
                <div>{{ $branch->city ?: 'Not provided' }}</div>
            </div>

            <div class="branch-detail">
                <label>Postal code</label>
                <div>{{ $branch->postal_code ?: 'Not provided' }}</div>
            </div>

            <div class="branch-detail full">
                <label>Physical address</label>
                <div>{{ $branch->address ?: 'No address provided' }}</div>
            </div>

            <div class="branch-detail full">
                <label>Description / Notes</label>
                <div style="font-weight:400;line-height:1.7">
                    {{ $branch->description ?: 'No additional notes.' }}
                </div>
            </div>

        </div>
    </div>

    {{-- Branch actions --}}
    <div class="branch-card">
        <h3 class="branch-section-title">
            <i class="fa-solid fa-sliders" style="color:var(--b-primary);margin-right:8px"></i>
            Branch actions
        </h3>

        <div class="branch-actions">

            <a href="{{ route('branches.edit', ['branch' => $branch->id]) }}"
               class="branch-btn branch-btn-primary">
                <i class="fa-solid fa-pen"></i>
                Edit branch
            </a>

            @if(!$branch->is_main && $branch->is_active)
                <form method="POST"
                      action="{{ route('branches.make-main', ['branch' => $branch->id]) }}"
                      onsubmit="return confirm('Make this the main branch?');">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="branch-btn branch-btn-light">
                        <i class="fa-solid fa-star"></i>
                        Make main branch
                    </button>
                </form>
            @endif

            @if(!$branch->is_main)
                <form method="POST"
                      action="{{ route('branches.toggle-status', ['branch' => $branch->id]) }}"
                      onsubmit="return confirm('Change this branch status?');">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="branch-btn branch-btn-light">
                        <i class="fa-solid fa-power-off"></i>
                        {{ $branch->is_active ? 'Deactivate branch' : 'Activate branch' }}
                    </button>
                </form>
            @endif

        </div>
    </div>

</div>
@endsection
