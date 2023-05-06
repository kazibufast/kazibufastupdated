@extends('layouts.master')
@section('title', 'Create New Message')

@section('content')
    <div class="col-12">
        <div class="QA_section">
            <div class="white_box_tittle list_header">
                <h4>New Message Form</h4>
            </div>
            {{-- <div style="margin-bottom: 15px;">
                <span style="color: red; font-weight: 700; font-size: 11px;">NOTE: Messages are auto-generated based on your
                    selected title</span>
            </div> --}}
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show col-md-6" role="alert">
                    <strong>Oops!</strong> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            <form method="POST" action="{{ url('text-blasts/store') }}" class="mb-5">
                @csrf
                {{-- <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="title">Title</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" id="title" value="{{ old('title') }}" placeholder="Enter message title" required>
                    @error('title')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div> --}}
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="title">Title</label>
                        <select name="title" id="title" class="form-control @error('title') is-invalid @enderror" required>
                            <option value="" selected disabled>Select Title</option>
                            <option value="Fiber Break Advisory" {{ old('title') == 'Fiber Break Advisory' ? 'selected' : '' }}>Fiber Break Advisory</option>
                            <option value="High Latency Main ISP Advisory" {{ old('title') == 'High Latency Main ISP Advisory' ? 'selected' : '' }}>High Latency Main ISP Advisory</option>
                            <option value="High Power Loss Advisory" {{ old('title') == 'High Power Loss Advisory' ? 'selected' : '' }}>High Power Loss Advisory</option>
                            <option value="Server Maintenance" {{ old('title') == 'Server Maintenance' ? 'selected' : '' }}> Server Maintenance</option>
                            <option value="Disconnection Notice" {{ old('title') == 'Disconnection Notice' ? 'selected' : '' }}>Disconnection Notice</option>
                            <option value="Others" {{ old('title') == 'Others' ? 'selected' : '' }}>Others</option>
                        </select>

                        @error('title')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="branch">Branch</label>
                        <select name="branch" id="branch"
                            class="form-control select2 @error('branch') is-invalid @enderror" required>
                            <option value="" selected disabled>Select Branch</option>
                            <option value="All" {{ old('branch') == 'All' ? 'selected' : '' }}>All</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}" {{ old('branch') == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}</option>
                            @endforeach
                        </select>

                        @error('branch')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="barangay">Barangay</label>
                        <select name="barangay" id="barangay"
                            class="form-control select2 @error('barangay') is-invalid @enderror" required>
                            <option value="" selected disabled>Select barangay</option>
                        </select>

                        @error('barangay')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="message">Message</label>
                        <textarea name="message" id="message" class="form-control @error('message') is-invalid @enderror" rows="5" placeholder="Enter message content" required>{{ old('message') }}</textarea>
                        @error('message')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>

                <a href="{{ url('text-blasts') }}" class="btn btn-secondary mt-3">Cancel</a>
                <button type="submit" class="btn btn-primary mt-3">Save and Send</button>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Initialize Select2 for branch select element
            $('#branch').select2();
            // Bind an event listener to the branch select element
            $('#branch').on('select2:select', function(e) {
                var branchName = e.params.data.text;
                var branchId = e.params.data.id;
                // Make an AJAX request to fetch the barangays for the selected branch
                if (branchName === 'All') {
                    // If "All" is selected, hide the barangay select element
                    $('#barangay').prop('disabled', true);
                    // $('#barangay').select2('close');
                    // $('#barangay').select2('data', null);
                } else {
                    // If a branch name is selected, make an AJAX request to fetch the corresponding barangays
                    $.ajax({
                        type: "GET",
                        url: "/text-blasts/get-barangays/"+ branchId,
                        success: function(response) {
                            var barangays = response.barangays;
                            // Map the barangays array to an array of barangay names
                            var barangayNames = $.map(barangays, function (barangay) {
                                 return barangay.barangay;
                            });

                            // Prepend an "All" option to the list of barangays if there are barangays
                            if (barangayNames.length > 0) {
                                barangayNames.unshift("All");
                            }

                            // Populate the select2 dropdown with the barangay names
                            $('#barangay').empty();
                            $.each(barangayNames, function (index, value) {
                                $('#barangay').append('<option value="' + value + '">' + value + '</option>');
                            });

                            // Refresh the select2 dropdown
                            $('#barangay').prop('disabled', false);
                            $('#barangay').trigger('change');
                        }
                    });
                }
            });

            $('#title').change(function() {
                // Get the selected value
                var title = $(this).val();
                // Set the text in the textarea based on the selected value
                if (title === 'Fiber Break Advisory') {
                    $('#message').prop('disabled', false);
                    $('#message').val("A fiber break occurs in your area. Sorry for the inconvenience it may cause.\nWe will do our best to restore your internet as soon as possible.");
                } else if (title === 'High Latency Main ISP Advisory') {
                    $('#message').prop('disabled', false);
                    $('#message').val('High latency main ISP advisory:\nOur system detected a high latency with our main ISP, in this case some have experience intermittent or no internet connection. We are currently using our back up ISP.');
                } else if (title === 'High Power Loss Advisory') {
                    $('#message').prop('disabled', false);
                    $('#message').val('Our system detected a high loss of power optical in your area, in this case some have experience intermittent or no internet connection. Our field tech will conduct line checking.');
                } else if (title === 'Server Maintenance') {
                    $('#message').prop('disabled', false);
                    $('#message').val('We are conducting a server maintenance update at "Date and Time". With this update you might experience intermittent or no internet connection. We are working our best to provide our valued clients a more seamless internet experience. Thank you!');
                } else if (title == "Disconnection Notice") {
                    $('#message').prop('disabled', true);
                    $('#message').val('');
                } else {
                    $('#message').prop('disabled', false);
                    $('#message').val('');
                }
            });
        });
    </script>
@endsection
