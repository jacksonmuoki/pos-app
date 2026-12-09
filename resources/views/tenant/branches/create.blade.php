
@extends('layouts.app')

@section('title', 'Add Branch')
@section('page-heading', 'Add Branch')

@section('content')
<style>
.branch-page{--b-primary:#15803d;--b-dark:#14532d;--b-border:#e2e8f0;--b-muted:#64748b;color:var(--text-color,#1e293b)}
.branch-card{background:var(--card-bg,#fff);border:1px solid var(--b-border);border-radius:14px;padding:22px;margin-bottom:18px}
.branch-card h3{font-size:15px;font-weight:750;margin:0 0 18px}
.branch-subtitle{font-size:13px;color:var(--b-muted);margin:-10px 0 18px}
.branch-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:17px}
.branch-field{display:flex;flex-direction:column;gap:7px}
.branch-field.full{grid-column:1/-1}
.branch-field label{font-size:12px;font-weight:700;color:var(--text-color,#334155)}
.branch-field input,.branch-field select,.branch-field textarea{width:100%;border:1px solid var(--b-border);border-radius:9px;padding:11px 12px;background:var(--input-bg,var(--card-bg,#fff));color:var(--text-color,#1e293b);font-size:13px;outline:none}
.branch-field input:focus,.branch-field select:focus,.branch-field textarea:focus{border-color:var(--b-primary);box-shadow:0 0 0 3px rgba(21,128,61,.10)}
.branch-field textarea{min-height:95px;resize:vertical}
.branch-help{font-size:11px;color:var(--b-muted)}
.branch-checks{display:flex;flex-wrap:wrap;gap:12px;margin-top:5px}
.branch-check{display:flex;align-items:center;gap:9px;padding:12px 14px;border:1px solid var(--b-border);border-radius:10px;font-size:12px;font-weight:650;flex:1;min-width:190px}
.branch-check input{accent-color:var(--b-primary);width:16px;height:16px}
.branch-actions{display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;margin-top:20px}
.branch-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:0;border-radius:9px;padding:11px 17px;font-size:12px;font-weight:750;text-decoration:none;cursor:pointer}
.branch-btn-primary{background:var(--b-primary);color:#fff}
.branch-btn-primary:hover{background:var(--b-dark);color:#fff}
.branch-btn-light{background:var(--hover-bg,#f1f5f9);color:var(--text-color,#334155);border:1px solid var(--b-border)}
.branch-error{font-size:11px;color:#dc2626}
@media(max-width:700px){.branch-grid{grid-template-columns:1fr}.branch-field.full{grid-column:auto}.branch-card{padding:16px}}
</style>

<div class="branch-page">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px">
        <div>
            <div style="font-size:13px;color:var(--b-muted)">Branch Management / New Branch</div>
            <h2 style="font-size:21px;font-weight:800;margin:5px 0 0">Create a branch</h2>
            <p style="font-size:12px;color:var(--b-muted);margin:5px 0 0">Add another business location to your company.</p>
        </div>
        <a href="{{ route('branches.index') }}" class="branch-btn branch-btn-light">
            <i class="fa-solid fa-arrow-left"></i> Back to branches
        </a>
    </div>

    @if($errors->any())
        <div class="branch-card" style="border-color:#fecaca;background:rgba(220,38,38,.05);color:#b91c1c">
            <strong style="font-size:13px">Please correct the following:</strong>
            <ul style="margin:8px 0 0 18px;font-size:12px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('branches.store') }}">
        @csrf

        <div class="branch-card">
            <h3><i class="fa-solid fa-building" style="color:var(--b-primary);margin-right:8px"></i>Branch information</h3>
            <p class="branch-subtitle">Enter the branch name and its unique identification code.</p>

            <div class="branch-grid">
                <div class="branch-field">
                    <label for="name">Branch name <span style="color:#dc2626">*</span></label>
                    <input id="name" name="name" value="{{ old('name') }}" required maxlength="255" placeholder="e.g. Nairobi Branch">
                    @error('name')<span class="branch-error">{{ $message }}</span>@enderror
                </div>

                <div class="branch-field">
                    <label for="code">Branch code <span style="color:#dc2626">*</span></label>
                    <input id="code" name="code" value="{{ old('code') }}" required maxlength="50" placeholder="e.g. NBI-001">
                    <span class="branch-help">Must be unique within your company.</span>
                    @error('code')<span class="branch-error">{{ $message }}</span>@enderror
                </div>

                <div class="branch-field">
                    <label for="phone">Phone number</label>
                    <input id="phone" name="phone" value="{{ old('phone') }}" maxlength="30" placeholder="e.g. 07XX XXX XXX">
                    @error('phone')<span class="branch-error">{{ $message }}</span>@enderror
                </div>

                <div class="branch-field">
                    <label for="email">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255" placeholder="branch@company.com">
                    @error('email')<span class="branch-error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        <div class="branch-card">
            <h3><i class="fa-solid fa-location-dot" style="color:var(--b-primary);margin-right:8px"></i>Branch location</h3>
            <p class="branch-subtitle">Provide the physical location details for this branch.</p>

            <div class="branch-grid">
                <div class="branch-field">
                    <label for="country">Country</label>
                    <input id="country" name="country" value="{{ old('country', 'Kenya') }}" maxlength="255">
                    @error('country')<span class="branch-error">{{ $message }}</span>@enderror
                </div>

                <div class="branch-field">
                    <label for="county">County / State</label>
                    <input id="county" name="county" value="{{ old('county') }}" maxlength="255" placeholder="e.g. Nairobi">
                    @error('county')<span class="branch-error">{{ $message }}</span>@enderror
                </div>

                <div class="branch-field">
                    <label for="city">Town / City</label>
                    <input id="city" name="city" value="{{ old('city') }}" maxlength="255" placeholder="e.g. Westlands">
                    @error('city')<span class="branch-error">{{ $message }}</span>@enderror
                </div>

                <div class="branch-field">
                    <label for="postal_code">Postal code</label>
                    <input id="postal_code" name="postal_code" value="{{ old('postal_code') }}" maxlength="20" placeholder="Postal code">
                    @error('postal_code')<span class="branch-error">{{ $message }}</span>@enderror
                </div>

                <div class="branch-field full">
                    <label for="address">Physical address</label>
                    <textarea id="address" name="address" placeholder="Building, street, estate or other address details">{{ old('address') }}</textarea>
                    @error('address')<span class="branch-error">{{ $message }}</span>@enderror
                </div>

                <div class="branch-field full">
                    <label for="description">Description / Notes</label>
                    <textarea id="description" name="description" placeholder="Optional information about this branch">{{ old('description') }}</textarea>
                    @error('description')<span class="branch-error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        <div class="branch-card">
            <h3><i class="fa-solid fa-sliders" style="color:var(--b-primary);margin-right:8px"></i>Branch settings</h3>

            <div class="branch-checks">
                <label class="branch-check">
                    <input type="checkbox" name="is_main" value="1" {{ old('is_main') ? 'checked' : '' }}>
                    <span>
                        Main branch
                        <span style="display:block;font-size:10px;font-weight:400;color:var(--b-muted);margin-top:3px">Set this as the company's primary location.</span>
                    </span>
                </label>

                <label class="branch-check">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                    <span>
                        Active branch
                        <span style="display:block;font-size:10px;font-weight:400;color:var(--b-muted);margin-top:3px">Allow this branch to operate.</span>
                    </span>
                </label>
            </div>
        </div>

        <div class="branch-actions">
            <a href="{{ route('branches.index') }}" class="branch-btn branch-btn-light">Cancel</a>
            <button type="submit" class="branch-btn branch-btn-primary">
                <i class="fa-solid fa-check"></i> Create branch
            </button>
        </div>
    </form>
</div>
@endsection
