@extends('layouts.app')

@section('title', 'Create Task')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tasks.index') }}">Tasks</a><span class="separator">/</span>
    <span class="current">Create</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-tasks"></i> Create New Task</h1>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <div class="form-grid-layout">
            <div class="form-main-column">
                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-info-circle"></i> Task Information</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Task Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title') }}" placeholder="e.g. Follow up with client" required>
                            @error('title')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Task details...">{{ old('description') }}</textarea>
                        </div>
                        <div class="form-row-3">
                            <div class="form-group">
                                <label>Due Date</label>
                                <input type="date" name="due_date" class="form-control" value="{{ old('due_date') }}">
                            </div>
                            <div class="form-group">
                                <label>Due Time</label>
                                <input type="time" name="due_time" class="form-control" value="{{ old('due_time') }}">
                            </div>
                            <div class="form-group">
                                <label>Reminder (minutes before)</label>
                                <select name="reminder_minutes" class="form-control">
                                    <option value="">No reminder</option>
                                    <option value="15">15 minutes</option>
                                    <option value="30">30 minutes</option>
                                    <option value="60">1 hour</option>
                                    <option value="120">2 hours</option>
                                    <option value="1440">1 day</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-link"></i> Related To</h3></div>
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Type</label>
                                <select name="related_type" class="form-control" id="relatedType" onchange="updateRelatedOptions()">
                                    <option value="">None</option>
                                    <option value="contact" {{ ($taskableType??old('related_type'))==='contact'?'selected':'' }}>Contact</option>
                                    <option value="deal" {{ ($taskableType??old('related_type'))==='deal'?'selected':'' }}>Deal</option>
                                    <option value="lead" {{ ($taskableType??old('related_type'))==='lead'?'selected':'' }}>Lead</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Select</label>
                                <select name="related_id" class="form-control" id="relatedId">
                                    <option value="">Choose related item</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-side-column">
                <div class="card mb-3">
                    <div class="card-header"><h3>Settings</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="pending" {{ old('status','pending')==='pending'?'selected':'' }}>Pending</option>
                                <option value="in_progress" {{ old('status')==='in_progress'?'selected':'' }}>In Progress</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Priority</label>
                            <select name="priority" class="form-control">
                                @foreach(['low','medium','high','urgent'] as $p)
                                    <option value="{{ $p }}" {{ old('priority','medium')===$p?'selected':'' }}>{{ ucfirst($p) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Type</label>
                            <select name="type" class="form-control">
                                @foreach(['call','email','meeting','follow_up','task','deadline','other'] as $t)
                                    <option value="{{ $t }}" {{ old('type','task')===$t?'selected':'' }}>{{ ucwords(str_replace('_',' ',$t)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Assigned To</label>
                            <select name="assigned_to" class="form-control">
                                <option value="">Select</option>
                                @foreach($users as $id=>$name)
                                    <option value="{{$id}}" {{ old('assigned_to',auth()->id())==$id?'selected':'' }}>{{$name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-block mb-1"><i class="fas fa-save"></i> Create Task</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary btn-block">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('styles')
<style>
    .form-grid-layout{display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start}
    @media(max-width:1024px){.form-grid-layout{grid-template-columns:1fr}}
</style>
@endpush

@push('scripts')
<script>
const relatedData = {
    contact: @json($contacts->map(fn($name,$id)=>['id'=>$id,'name'=>$name])->values()),
    deal: @json($deals->map(fn($name,$id)=>['id'=>$id,'name'=>$name])->values()),
    lead: @json($leads->map(fn($name,$id)=>['id'=>$id,'name'=>$name])->values()),
};

function updateRelatedOptions(){
    const type = document.getElementById('relatedType').value;
    const select = document.getElementById('relatedId');
    select.innerHTML = '<option value="">Choose related item</option>';
    if(type && relatedData[type]){
        relatedData[type].forEach(item=>{
            const opt = document.createElement('option');
            opt.value = item.id;
            opt.textContent = item.name;
            select.appendChild(opt);
        });
    }
    // Pre-select if taskableId is set
    @if(isset($taskableId) && $taskableId)
        if(type) select.value = '{{ $taskableId }}';
    @endif
}

document.addEventListener('DOMContentLoaded', updateRelatedOptions);
</script>
@endpush