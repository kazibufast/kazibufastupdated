@extends('layouts.master')
@section('title', 'Update Plan')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Update Plan Form</h4>
        </div>
        <form method="POST" action="{{ url('plans/update', $plan->id) }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="planName">Name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="planName" placeholder="Enter plan name" value="{{ old('name', $plan->name) }}">
                    @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="planDescription">Description</label>
                    <input type="text" class="form-control @error('description') is-invalid @enderror" name="description" id="planDescription" placeholder="Enter plan description" value="{{ old('description', $plan->description) }}">
                    @error('description')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="planPrice">Price</label>
                    <input type="number" steps="1" class="form-control @error('price') is-invalid @enderror" name="price" id="planPrice" placeholder="Enter plan price" value="{{ old('price', $plan->price) }}">
                    @error('price')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            

            <a href="{{ url('plans') }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Update</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    
</script>
@endsection