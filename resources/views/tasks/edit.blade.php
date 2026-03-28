@extends('layouts.app')

@section('title', 'Edit Task')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tasks.index') }}">Tasks</a><span class="separator">/</span>
    <a href="{{ route('tasks.show',$task) }}">{{ Str::limit($task->title,20) }}</a><span class="separator">/</span>
    <span class="current">Edit</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-edit"></i> Edit Task</h1>
        <a href="{{ route('tasks.show',$task) }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <form method="POST" action="{{ route('tasks.update',$task) }}">
        @csrf @method('PUT')
        <div class="form-grid-layout">
            <div class="form-main-column">
                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-info-circle"></i> Task Information</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ old('title',$task->title) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description',$task->description) }}</textarea>
                        </div>
                        <div class="form-row-3">
                            <div class="form-group"><label>Due Date</label><input type="date" name="due_date" class="form-control" value="{{ old('due_date',$task->due_date?->format('Y-m-d')) }}"></div>
                            <div class="form-group"><label>Due Time</label><input type="time" name="due_time" class="form-control" value="{{ old('due_time',$task->due_time) }}"></div>
                            <div class="form-group">
                                <label>Reminder</label>
                                <select name="reminder_minutes" class="form-control">
                                    <option value="">No reminder</option>
                                    @foreach([15=>'15 min',30=>'30 min',60=>'1 hour',120=>'2 hours',1440=>'1 day'] as $val=>$label)
                                        <option value="{{$val}}" {{ old('reminder_minutes',$task->reminder_minutes)==$val?'selected':'' }}>{{$label}}</option>
                                    @endforeach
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
                                    @php $currentType = $task->taskable_type ? strtolower(class_basename($task->taskable_type)) : ''; @endphp
                                    <option value="contact" {{ $currentType==='contact'?'selected':'' }}>Contact</option>
                                    <option value="deal" {{ $currentType==='deal'?'selected':'' }}>Deal</option>
                                    <option value="lead" {{ $currentType==='lead'?'selected':'' }}>Lead</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Select</label>
                                <select name="related_id" class="form-control" id="relatedId"></select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-side-column">
                <div class="card mb-3"><div class="card-header"><h3>Settings</h3></div><div class="card-body">
                    <div class="form-group"><label>Status</label><select name="status" class="form-control">@foreach(['pending','in_progress','completed','cancelled'] as $s)<option value="{{$s}}" {{ old('status',$task->status)===$s?'selected':'' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>@endforeach</select></div>
                    <div class="form-group"><label>Priority</label><select name="priority" class="form-control">@foreach(['low','medium','high','urgent'] as $p)<option value="{{$p}}" {{ old('priority',$task->priority)===$p?'selected':'' }}>{{ ucfirst($p) }}</option>@endforeach</select></div>
                    <div class="form-group"><label>Type</label><select name="type" class="form-control">@foreach(['call','email','meeting','follow_up','task','deadline','other'] as $t)<option value="{{$t}}" {{ old('type',$task->type)===$t?'selected':'' }}>{{ ucwords(str_replace('_',' ',$t)) }}</option>@endforeach</select></div>
                    <div class="form-group"><label>Assigned To</label><select name="assigned_to" class="form-control"><option value="">Select</option>@foreach($users as $id=>$name)<option value="{{$id}}" {{ old('assigned_to',$task->assigned_to)==$id?'selected':'' }}>{{$name}}</option>@endforeach</select></div>
                </div></div>
                <div class="card"><div class="card-body">
                    <button type="submit" class="btn btn-primary btn-block mb-1"><i class="fas fa-save"></i> Update Task</button>
                    <a href="{{ route('tasks.show',$task) }}" class="btn btn-secondary btn-block">Cancel</a>
                </div></div>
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
const relatedData={
    contact:@json($contacts->map(fn($name,$id)=>['id'=>$id,'name'=>$name])->values()),
    deal:@json($deals->map(fn($name,$id)=>['id'=>$id,'name'=>$name])->values()),
    lead:@json($leads->map(fn($name,$id)=>['id'=>$id,'name'=>$name])->values()),
};
function updateRelatedOptions(){
    const type=document.getElementById('relatedType').value;
    const select=document.getElementById('relatedId');
    select.innerHTML='<option value="">Choose</option>';
    if(type&&relatedData[type]){
        relatedData[type].forEach(i=>{const o=document.createElement('option');o.value=i.id;o.textContent=i.name;select.appendChild(o)});
    }
    @if($task->taskable_id)
        select.value='{{ $task->taskable_id }}';
    @endif
}
document.addEventListener('DOMContentLoaded',updateRelatedOptions);
</script>
@endpush