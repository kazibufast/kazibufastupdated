@extends('layouts.master')
@section('title', 'Text Blast')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <div class="box_left lms_block">
                <h4>Messages</h4>
            </div>
            <div class="box_right d-flex lms_block">
                <div class="add_button ml-10">
                    <a href="{{ url('text-blasts/create') }}" class="btn_1">Add New Message</a>
                </div>
            </div>
        </div>

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Oops!</strong> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        <div class="QA_table mb-5">
            <table class="table text-blast-table">
                <thead>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Title</th>
                        <th scope="col">Message</th>
                        <th scope="col">Barangay</th>
                        <th scope="col">Sent</th>
                        @if(\Auth::user()->user_type == 'admin')
                        <th scope="col">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($textBlasts as $text)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($text->created_at)->format('F d, Y H:i A') }}</td>
                        <td>{{ $text->title }}</td>
                        <td>{{ $text->message }}</td>
                        <td>{{ $text->barangay }}</td>
                        <td>{{ $text->messages->count() }} message(s)</td>
                        @if(\Auth::user()->user_type == 'admin')
                        <td>
                            <div class="btn-group dropup">
                                <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Action
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item btnResend" data-id="{{ $text->id }}" data-name="{{ $text->title }}" data-token="{{ csrf_token() }}" href="#">Resend</a>
                                    <a class="dropdown-item btnDelete" data-id="{{ $text->id }}" data-name="{{ $text->title }}" data-token="{{ csrf_token() }}" href="#">Delete</a>
                                </div>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        if ($('.text-blast-table').length) {
            $('.text-blast-table').DataTable({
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
                ordering: false,
            });
        }


        $('.text-blast-table').on('click', '.btnDelete', function() {

            var id = $(this).data('id');
            var token = $(this).data("token");
            var name = $(this).data("name");

            swal({
                    text: "Are you sure you want to delete this sms record titled " + name + "?",
                    icon: "warning",
                    buttons: ["Cancel", "Yes"],
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {

                        $.ajax({
                            url: '/text-blasts/destroy/' + id,
                            type: 'POST',
                            data: {
                                _method: 'post',
                                _token: token,
                                id: id
                            },
                            success: function() {
                                swal("Record " + name + " deleted successfully.", {
                                    icon: "success",
                                    timer: 2000
                                }).then(() => {

                                    setTimeout(function() {
                                        location.reload(1);
                                    }, 500);
                                });
                            },
                        });

                    }
                });
        });

        $('.text-blast-table').on('click', '.btnResend', function() {

            var id = $(this).data('id');
            var token = $(this).data("token");
            var name = $(this).data("name");

            swal({
                    text: "Are you sure you want to resend this sms record titled " + name + "?",
                    icon: "warning",
                    buttons: ["Cancel", "Yes, Resend!"],
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {

                        $.ajax({
                            url: '/text-blasts/resend/' + id,
                            type: 'POST',
                            data: {
                                _method: 'post',
                                _token: token,
                                id: id
                            },
                            success: function() {
                                swal("Processing messages in the background.", {
                                    icon: "success",
                                    timer: 2000
                                }).then(() => {

                                    setTimeout(function() {
                                        location.reload(1);
                                    }, 500);
                                });
                            },
                        });

                    }
                });
        });


    });
</script>
@endsection