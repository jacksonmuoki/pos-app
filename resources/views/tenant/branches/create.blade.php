@extends('layouts.app')

@section('title', 'Add Branch')
@section('page-heading', 'Add Branch')

@section('content')

<style>
.branch-page {
    --b-primary: #15803d;
    --b-dark: #14532d;
    --b-border: #e2e8f0;
    --b-muted: #64748b;
    --b-input: #ffffff;

    width: calc(100% + 16px);
    margin: 0 0 0 -8px !important;
    padding: 0 !important;
    max-width: none;
    min-width: 0;

    color: var(--text-color, #1e293b);
    font-family: Inter, system-ui, sans-serif;
}

.branch-page *,
.branch-page *::before,
.branch-page *::after {
    box-sizing: border-box;
}

.branch-page .branch-card {
    background: var(--card-bg, #fff);
    border: 1px solid var(--b-border);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 16px;
}

.branch-page .branch-card h3 {
    font-size: 14px;
    font-weight: 750;
    margin: 0 0 16px;
    color: var(--text-color, #1e293b);
}

.branch-page .branch-subtitle {
    font-size: 12px;
    color: var(--b-muted);
    margin: -9px 0 17px;
}

.branch-page .branch-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.branch-page .branch-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}

.branch-page .branch-field.full {
    grid-column: 1 / -1;
}

.branch-page .branch-field label {
    font-size: 12px;
    font-weight: 700;
    color: var(--text-color, #334155);
}

.branch-page .branch-field input,
.branch-page .branch-field select,
.branch-page .branch-field textarea {
    width: 100%;
    min-width: 0;
    border: 1px solid var(--b-border);
    border-radius: 8px;
    padding: 10px 12px;
    background: var(--input-bg, var(--card-bg, #fff));
    color: var(--text-color, #1e293b);
    font-family: inherit;
    font-size: 12px;
    outline: none;
    box-shadow: none;
    transition: border-color .15s ease, background .15s ease;
}

.branch-page .branch-field input,
.branch-page .branch-field select {
    min-height: 40px;
}

.branch-page .branch-field textarea {
    min-height: 92px;
    resize: vertical;
}

.branch-page .branch-field input:focus,
.branch-page .branch-field select:focus,
.branch-page .branch-field textarea:focus {
    border: 1px solid var(--b-primary);
    outline: none;
    box-shadow: none;
}

.branch-page .branch-field input::placeholder,
.branch-page .branch-field textarea::placeholder {
    color: var(--b-muted);
    opacity: .8;
}

.branch-page .branch-help {
    font-size: 11px;
    color: var(--b-muted);
}

.branch-page .branch-error {
    font-size: 11px;
    color: #dc2626;
}

.branch-page .branch-checks {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 5px;
}

.branch-page .branch-check {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 14px;
    border: 1px solid var(--b-border);
    border-radius: 9px;
    font-size: 12px;
    font-weight: 650;
    flex: 1;
    min-width: 190px;
    cursor: pointer;
    transition: border-color .15s ease, background .15s ease;
}

.branch-page .branch-check:hover {
    border-color: #86b99a;
    background: rgba(21, 128, 61, .035);
}

.branch-page .branch-check input {
    accent-color: var(--b-primary);
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    cursor: pointer;
}

.branch-page .branch-actions {
    display: flex;
    justify-content: flex-end;
    gap: 9px;
    flex-wrap: wrap;
    margin-top: 18px;
}

.branch-page .branch-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 1px solid transparent;
    border-radius: 8px;
    padding: 10px 15px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: background .15s ease, border-color .15s ease, color .15s ease;
}

.branch-page .branch-btn-primary {
    background: var(--b-primary);
    color: #fff;
}

.branch-page .branch-btn-primary:hover {
    background: var(--b-dark);
    color: #fff;
}

.branch-page .branch-btn-light {
    background: var(--hover-bg, #f1f5f9);
    color: var(--text-color, #334155);
    border-color: var(--b-border);
}

.branch-page .branch-btn-light:hover {
    background: rgba(21, 128, 61, .08);
    border-color: var(--b-primary);
    color: var(--b-primary);
}

.branch-page .branch-validation {
    border-color: #fecaca;
    background: rgba(220, 38, 38, .05);
    color: #b91c1c;
}

.branch-page .branch-validation strong {
    font-size: 12px;
}

.branch-page .branch-validation ul {
    margin: 8px 0 0 18px;
    padding: 0;
    font-size: 12px;
}

.dark .branch-page,
[data-theme="dark"] .branch-page {
    --b-border: #2b3b30;
    --b-muted: #9aaba0;
    --b-input: #17231b;
}

.dark .branch-page .branch-check:hover,
[data-theme="dark"] .branch-page .branch-check:hover {
    background: rgba(74, 222, 128, .06);
    border-color: #4ade80;
}

.dark .branch-page .branch-btn-light:hover,
[data-theme="dark"] .branch-page .branch-btn-light:hover {
    color: #4ade80;
    border-color: #4ade80;
}

@media (max-width: 700px) {
    .branch-page {
        width: 100%;
        margin: 0 !important;
        padding: 0 !important;
    }

    .branch-page .branch-grid {
        grid-template-columns: 1fr;
    }

    .branch-page .branch-field.full {
        grid-column: auto;
    }

    .branch-page .branch-card {
        padding: 15px;
    }

    .branch-page .branch-check {
        min-width: 100%;
    }

    .branch-page .branch-actions {
        justify-content: stretch;
    }

    .branch-page .branch-actions .branch-btn {
        flex: 1;
    }
}
</style>

<div class="branch-page">

    {{-- Page heading --}}
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:16px">
        <div>

            <h2 style="font-size:20px;font-weight:800;margin:5px 0 0">
                Create a branch
            </h2>
        </div>

        <a href="{{ route('branches.index') }}" class="branch-btn branch-btn-light">
            Back to branches
        </a>
    </div>

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="branch-card branch-validation">
            <strong>Please correct the following:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('branches.store') }}">
        @csrf

        {{-- Branch information --}}
        <div class="branch-card">
            <h3>
                <i class="fa-solid fa-building" style="color:var(--b-primary);margin-right:8px"></i>
                Branch information
            </h3>

            <div class="branch-grid">

                <div class="branch-field">
                    <label for="name">
                        Branch name <span style="color:#dc2626">*</span>
                    </label>

                    <input
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        maxlength="255"
                        placeholder="e.g. Nairobi Branch"
                    >

                    @error('name')
                        <span class="branch-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="branch-field">
                    <label for="code">
                        Branch code <span style="color:#dc2626">*</span>
                    </label>

                    <input
                        id="code"
                        name="code"
                        value="{{ old('code') }}"
                        required
                        maxlength="50"
                        placeholder="e.g. NBI-001"
                    >

                    <span class="branch-help">
                        Must be unique within your company.
                    </span>

                    @error('code')
                        <span class="branch-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="branch-field">
                    <label for="phone">Phone number</label>

                    <input
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        maxlength="30"
                        placeholder="e.g. 07XX XXX XXX"
                    >

                    @error('phone')
                        <span class="branch-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="branch-field">
                    <label for="email">Email address</label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        maxlength="255"
                        placeholder="branch@company.com"
                    >

                    @error('email')
                        <span class="branch-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Branch location --}}
        <div class="branch-card">
            <h3>
                <i class="fa-solid fa-location-dot" style="color:var(--b-primary);margin-right:8px"></i>
                Branch location
            </h3>

            <div class="branch-grid">

                <div class="branch-field">
                    <label for="country">Country</label>

                    <input
                        id="country"
                        name="country"
                        value="{{ old('country', 'Kenya') }}"
                        maxlength="255"
                    >

                    @error('country')
                        <span class="branch-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="branch-field">
                    <label for="county">County / State</label>

                    <input
                        id="county"
                        name="county"
                        value="{{ old('county') }}"
                        maxlength="255"
                        placeholder="e.g. Nairobi"
                    >

                    @error('county')
                        <span class="branch-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="branch-field">
                    <label for="city">Town / City</label>

                    <input
                        id="city"
                        name="city"
                        value="{{ old('city') }}"
                        maxlength="255"
                        placeholder="e.g. Westlands"
                    >

                    @error('city')
                        <span class="branch-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="branch-field">
                    <label for="postal_code">Postal code</label>

                    <input
                        id="postal_code"
                        name="postal_code"
                        value="{{ old('postal_code') }}"
                        maxlength="20"
                        placeholder="Postal code"
                    >

                    @error('postal_code')
                        <span class="branch-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="branch-field full">
                    <label for="address">Physical address</label>

                    <textarea
                        id="address"
                        name="address"
                        placeholder="Building, street, estate or other address details"
                    >{{ old('address') }}</textarea>

                    @error('address')
                        <span class="branch-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="branch-field full">
                    <label for="description">Description / Notes</label>

                    <textarea
                        id="description"
                        name="description"
                        placeholder="Optional information about this branch"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <span class="branch-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Branch settings --}}
        <div class="branch-card">
            <h3>
                <i class="fa-solid fa-sliders" style="color:var(--b-primary);margin-right:8px"></i>
                Branch settings
            </h3>

            <div class="branch-checks">

                <label class="branch-check">
                    <input
                        type="checkbox"
                        name="is_main"
                        value="1"
                        {{ old('is_main') ? 'checked' : '' }}
                    >

                    <span>
                        Main branch

                        <span style="display:block;font-size:10px;font-weight:400;color:var(--b-muted);margin-top:3px">
                            Set this as the company's primary location.
                        </span>
                    </span>
                </label>

                <label class="branch-check">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', '1') ? 'checked' : '' }}
                    >

                    <span>
                        Active branch

                        <span style="display:block;font-size:10px;font-weight:400;color:var(--b-muted);margin-top:3px">
                            Allow this branch to operate.
                        </span>
                    </span>
                </label>

            </div>
        </div>

        {{-- Form actions --}}
        <div class="branch-actions">

            <a href="{{ route('branches.index') }}" class="branch-btn branch-btn-light">
                Cancel
            </a>

            <button type="submit" class="branch-btn branch-btn-primary">
                <i class="fa-solid fa-check"></i>
                Create branch
            </button>

        </div>

    </form>
</div>

@endsection
