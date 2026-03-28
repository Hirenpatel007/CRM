@extends('layouts.app')

@section('title', 'Import Contacts')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('contacts.index') }}">Contacts</a>
    <span class="separator">/</span>
    <span class="current">Import</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-upload"></i> Import Contacts</h1>
        <a href="{{ route('contacts.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div class="card" style="max-width:700px;">
        <div class="card-body">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <div>
                    <strong>CSV Format Required</strong>
                    <p class="mb-0 mt-1 text-sm">Your CSV file should include headers: first_name, last_name, email, phone, mobile, job_title, department, address, city, state, country, zip_code, source</p>
                </div>
            </div>

            <form method="POST" action="{{ route('contacts.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="csv_file"><i class="fas fa-file-csv"></i> CSV File</label>
                    <input type="file" id="csv_file" name="csv_file" class="form-control"
                           accept=".csv,.txt" required>
                    <span class="form-text">Max file size: 10MB</span>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Import Contacts
                </button>
            </form>

            @if(session('import_errors'))
                <div class="mt-3">
                    <h4 class="text-danger"><i class="fas fa-exclamation-triangle"></i> Import Errors:</h4>
                    <ul class="alert-list" style="list-style:disc;padding-left:20px;">
                        @foreach(session('import_errors') as $error)
                            <li class="text-sm text-danger">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
@endsection