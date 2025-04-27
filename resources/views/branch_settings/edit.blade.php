@extends('layouts.master')
@section('title', 'Edit Branch Settings')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Edit Branch Settings Form</h4>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <ul class="mb-0">
                    <li>{{ session('success') }}</li>
                </ul>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('branch-settings.update', $branchSetting->id) }}" class="mb-5">
            @csrf
            @method('PUT')
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="branch">Branch</label>
                    <select class="form-control @error('branch_id') is-invalid @enderror" name="branch_id" id="branch_id">
                        <option value="{{$branchSetting->branch->id}}" selected>{{ $branchSetting->branch->name }}</option>
                    </select>
                    @error('branch_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="key">Key</label>
                    <input type="text" class="form-control @error('key') is-invalid @enderror" name="key" id="key" placeholder="Enter key name" value="{{ old('key', $branchSetting->key) }}">
                    @error('key')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="value">Value</label>
                    <input type="text" class="form-control @error('value') is-invalid @enderror" name="value" id="value" placeholder="Enter key value" value="{{ old('value', $branchSetting->value) }}">
                    @error('value')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="remarks">Remarks</label>
                    <textarea class="form-control @error('value') is-invalid @enderror" name="remarks" id="remarks" cols="15" rows="5">{{ old('value', $branchSetting->remarks) }}</textarea>
                    @error('value')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <a href="{{ url('branch-settings') }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Update</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    
</script>
@endsection