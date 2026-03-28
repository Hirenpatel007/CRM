@extends('layouts.app')

@section('title', 'Create Deal')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('deals.index') }}">Deals</a>
    <span class="separator">/</span>
    <span class="current">Create</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-handshake"></i> Create New Deal</h1>
        <a href="{{ route('deals.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <form method="POST" action="{{ route('deals.store') }}">
        @csrf
        <div class="form-grid-layout">
            <div class="form-main-column">
                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-info-circle"></i> Deal Information</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Deal Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title') }}" placeholder="e.g. Enterprise License Agreement" required>
                            @error('title')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-row-3">
                            <div class="form-group">
                                <label><i class="fas fa-dollar-sign"></i> Value</label>
                                <input type="number" name="value" class="form-control" value="{{ old('value', 0) }}" step="0.01" min="0">
                            </div>
                            <div class="form-group">
                                <label>Currency</label>
                                <select name="currency" class="form-control">
                                    @foreach(['USD','EUR','GBP','INR','JPY'] as $c)
                                        <option value="{{ $c }}" {{ old('currency','USD') === $c ? 'selected' : '' }}>{{ $c }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Probability (%)</label>
                                <input type="number" name="probability" class="form-control" value="{{ old('probability', 10) }}" min="0" max="100">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Deal description...">{{ old('description') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Notes</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-link"></i> Relationships</h3></div>
                    <div class="card-body">
                        <div class="form-row-3">
                            <div class="form-group">
                                <label>Contact</label>
                                <select name="contact_id" class="form-control">
                                    <option value="">Select Contact</option>
                                    @foreach($contacts as $id => $name)
                                        <option value="{{ $id }}" {{ old('contact_id', $preselectedContact ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Company</label>
                                <select name="company_id" class="form-control">
                                    <option value="">Select Company</option>
                                    @foreach($companies as $id => $name)
                                        <option value="{{ $id }}" {{ old('company_id', $preselectedCompany ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>From Lead</label>
                                <select name="lead_id" class="form-control">
                                    <option value="">None</option>
                                    @foreach($leads as $id => $title)
                                        <option value="{{ $id }}" {{ old('lead_id', $preselectedLead ?? '') == $id ? 'selected' : '' }}>{{ $title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-side-column">
                <div class="card mb-3">
                    <div class="card-header"><h3>Deal Settings</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Stage</label>
                            <select name="stage" class="form-control" id="stageSelect" onchange="updateProbability()">
                                @foreach(['prospecting'=>'Prospecting','qualification'=>'Qualification','proposal'=>'Proposal','negotiation'=>'Negotiation'] as $val => $label)
                                    <option value="{{ $val }}" {{ old('stage','prospecting') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Priority</label>
                            <select name="priority" class="form-control">
                                @foreach(['low','medium','high','urgent'] as $p)
                                    <option value="{{ $p }}" {{ old('priority','medium') === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Expected Close Date</label>
                            <input type="date" name="expected_close_date" class="form-control" value="{{ old('expected_close_date') }}">
                        </div>
                        <div class="form-group">
                            <label>Assigned To</label>
                            <select name="assigned_to" class="form-control">
                                <option value="">Select</option>
                                @foreach($users as $id => $name)
                                    <option value="{{ $id }}" {{ old('assigned_to', auth()->id()) == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><h3>Tags</h3></div>
                    <div class="card-body">
                        <div class="tags-checkbox-list">
                            @foreach($tags as $tag)
                                <label class="checkbox-label">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags',[])) ? 'checked' : '' }}>
                                    <span class="tag" style="border-color:{{ $tag->color }};color:{{ $tag->color }};"><span class="badge-dot" style="background:{{ $tag->color }};"></span> {{ $tag->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-block mb-1"><i class="fas fa-save"></i> Create Deal</button>
                        <a href="{{ route('deals.index') }}" class="btn btn-secondary btn-block">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('styles')
<style>
    .form-grid-layout{display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start}
    .tags-checkbox-list{display:flex;flex-direction:column;gap:8px}
    @media(max-width:1024px){.form-grid-layout{grid-template-columns:1fr}}
</style>
@endpush

@push('scripts')
<script>
function updateProbability(){
    const map={prospecting:10,qualification:25,proposal:50,negotiation:75};
    const stage=document.getElementById('stageSelect').value;
    const probInput=document.querySelector('input[name="probability"]');
    if(map[stage]!==undefined) probInput.value=map[stage];
}
</script>
@endpush