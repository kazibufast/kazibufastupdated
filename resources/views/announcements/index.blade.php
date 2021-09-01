@extends('layouts.master')
@section('title', 'Announcements')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Announcements</h4>
            <div class="box_right d-flex lms_block">
                <div class="add_button ml-10">
                    <a href="{{ url('announcements/create') }}" class="btn_1">Add New</a>
                </div>
            </div> 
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
            <table class="table announcement_table">
                <thead>
                    <tr>
                        <th scope="col">Content</th>
                        <th scope="col">Start Date</th>
                        <th scope="col">End Date</th>
                        <th scope="col">Addded By</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($announcements as $announcement)
                    <tr>
                        <th scope="row"> <a href="#" class="question_content"> {{ $announcement->content }}</a></th>
                        <td>{{ \Carbon\Carbon::parse($announcement->created_date)->format('F d, Y H:i A') }}</td>
                        <td>{{ \Carbon\Carbon::parse($announcement->ended_date)->format('F d, Y H:i A') }}</td>
                        <td>{{ $announcement->user->name }}</td>
                        <td>
                            <span class="badge badge-pill 
                                    @if($announcement->status == 'ended') badge-danger @endif
                                    @if($announcement->status == 'active') badge-warning @endif
                                ">
                                    {{ ucfirst($announcement->status) }}
                                </span>
                        </td>
                        <td>
                            <div class="btn-group dropup">
                                <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Action
                                </button>
                                <div class="dropdown-menu">
                                    @if($announcement->status == 'active')
                                    <a class="dropdown-item" href="{{ url('announcements/edit', $announcement->id) }}">Edit</a>
                                    <a class="dropdown-item btnEndAnnouncement" data-id="{{ $announcement->id }}" data-token="{{ csrf_token() }}" href="#">End Announcement</a>
                                    @endif
                                    <a class="dropdown-item btnDelete" data-id="{{ $announcement->id }}" data-token="{{ csrf_token() }}" href="#">Delete</a>
                                </div>
                            </div>
                        </td>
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
    $(document).ready(function(){
        if ($('.announcement_table').length) {
            $('.announcement_table').DataTable({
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

        $('.announcement_table').on('click','.btnDelete',function(){

            var id      = $(this).data('id');
            var token   = $(this).data("token");

            swal({
                text: "Are you sure you want to delete this announcement?",
                icon: "warning",
                buttons: ["Cancel", "Yes"],
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete){

                    $.ajax({
                        url: '/announcements/destroy/'+id,
                        type: 'POST',
                        data:{_method: 'post', _token:token, id: id},
                        success: function(){
                            swal("Announcement deleted successfully.",{
                            icon: "success",
                            timer: 2000
                            }).then(() => {

                                setTimeout(function(){ location.reload(1); }, 500); 
                            });
                        },
                    });

                }
            });
        });

        $('.announcement_table').on('click','.btnEndAnnouncement',function(){

            var id      = $(this).data('id');
            var token   = $(this).data("token");

            swal({
                text: "Are you sure you want to end this announcement?",
                icon: "warning",
                buttons: ["Cancel", "Yes"],
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete){

                    $.ajax({
                        url: '/announcements/end-announcement/'+id,
                        type: 'POST',
                        data:{_method: 'post', _token:token, id: id},
                        success: function(){
                            swal("Announcement ended successfully.",{
                            icon: "success",
                            timer: 2000
                            }).then(() => {

                                setTimeout(function(){ location.reload(1); }, 500); 
                            });
                        },
                    });

                }
            });
        });
    });
</script>
@endsection