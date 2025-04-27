@extends('layouts.master')
@section('title', 'Branch Settings')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <h4>Branch Settings</h4>

        <!-- Inline filter, add button, and search -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <form action="" id="branch-settings-form">
                <div class="d-flex align-items-center">
                    <div class="mr-2">
                        <label for="branch" class="mb-0 mr-2">Select Branch:</label>
                        <select name="branch" id="branch" class="form-control">
                            <option value="all" {{ $selectedBranch == 'all' ? 'selected' : '' }}>All Branches</option>
                            @if ($branches)
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ $selectedBranch == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
    
                    <div>
                        <br>
                        <a href="{{ url('branch-settings/create') }}" class="btn btn-primary ml-2">Add Settings</a>
                    </div>
                </div>
            </form>

            <!-- Search box will stay automatically at the right by DataTables -->
        </div>


        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>  
        @endif

        <div class="QA_table mb-5">
            <table class="table branch_settings_table">
                <thead>
                    <tr>
                        <th scope="col">Branch ID</th>
                        <th scope="col">Branch Name</th>
                        <th scope="col">Key</th>
                        <th scope="col">Value</th>
                        <th scope="col">Remarks</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($branchSettings->count() > 0)
                        @foreach($branchSettings as $key)
                            <tr>
                                <td>{{ $key->branch->id }}</td>
                                <td>{{ $key->branch->name }}</td>
                                <td>{{ $key->key }}</td>
                                <td>{{ $key->value }}</td>
                                <td>{{ $key->remarks }}</td>
                                <td>
                                    <div class="btn-group dropup">
                                        <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Action
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('branch-settings.edit', $key->id) }}">Edit</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        if ($('.branch_settings_table').length) {
            $('.branch_settings_table').DataTable({
                bLengthChange: false,
                "bDestroy": true,
                language: {
                    search: "<i class='ti-search'></i>",
                    searchPlaceholder: 'Quick Search',
                    paginate: {
                        next: "<i class='ti-arrow-right'></i>",
                        previous: "<i class='ti-arrow-left'></i>"
                    }
                },
                columnDefs: [{
                    visible: false
                }],
                responsive: true,
                searching: true,
            });
        }

        $('#branch').change(function(){
            $('#branch-settings-form').submit();
        });
    });
</script>
@endsection