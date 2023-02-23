@extends('layouts.admin-master',['datatable' => true])
@section('css')
    <style>
        .actionsIcons{
            text-align: center;
            min-width:140px;
        }
        td{
            text-align: center;
            
        }
    </style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Quizzes</h4><span class="text-muted mt-1 tx-13 mx-2 mb-0">/ Listing</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        
        <div class="pr-1 mb-3 mb-xl-0">
            <button type="button" id="refresh_table" class="btn btn-warning  btn-icon mr-2"><i class="mdi mdi-refresh"></i></button>
        </div>
        @if ($hasAbility['add_quizzes'])
            <div class="mb-3 mb-xl-0">
                <a class="btn btn-info float-right" href="{{route('create.quiz')}}">Create a new quiz</a>            
            </div>
        @endif
        
    </div>
</div>
@endsection
@section('content')
    <!-- Main content -->
    <div class="content-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="table-buttons"></div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body table-responsive">
                        <table id="quizzes" class="table table-bordered table-striped dataTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th class="searchable">Name</th>
                                    <th class="searchable">description</th>
                                    <th class="searchable">Questions</th>
                                    <th class="searchable">Price</th>
                                    <th class="searchable">Course</th>
                                    <th class="searchable">Created by</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($quizzes as $quiz)
                                    <tr id="quiz_{{$quiz->id}}">
                                        <td>{{ $index++ }}</td>
                                        <td>
                                            <a href="{{route('show.quiz', ['quiz'=> $quiz->id])}}">
                                                {{ $quiz['name'] }}
                                            </a>
                                        </td>
                                        <td>{{ $quiz->description }}</td>
                                        <td>{{ count($quiz->questions) }}</td>
                                        <td>{{ $quiz->price }}</td>
                                        <td>{{ $quiz->course->name }}</td>
                                        <td>
                                            <a class="{{suspendedClass($quiz->creator)}}" href="#">
                                                {{$quiz->creator->FullName}}
                                            </a>
                                        </td>
                                        
                                        <td class="actionsIcons">
                                            @if ($hasAbility['edit_quizzes'] or $hasAbility['extend_quizzes'] and $quiz->creator_id == session()->get('user') and $quiz->native != 1)
                                                <a href="{{route('edit.quiz', ['quiz'=> $quiz->id])}}">
                                                    <i style="color: rgb(255, 128, 0); " class="fas fa-edit fa-2x"></i>
                                                </a>
                                            @endif

                                            @if ($hasAbility['delete_quizzes'] or $hasAbility['extend_quizzes'] and $quiz->creator_id == session()->get('user') and $quiz->native != 1)
                                                <a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-quizid="{{$quiz['id']}}">
                                                    <i style="color: red;" class="fas fa-trash-alt fa-2x"></i>
                                                </a>
                                            @endif
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>#</th>
                                    <th class="searchable">Name</th>
                                    <th class="searchable">description</th>
                                    <th class="searchable">Questions</th>
                                    <th class="searchable">Price</th>
                                    <th class="searchable">Course</th>
                                    <th class="searchable">Created by</th>
                                    <th>Actions</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>
        @if ($hasAbility['delete_quizzes'])
            <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Delete</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to delete the quiz?
                        </div>
                        <div class="modal-footer">
                            <button id="close_modal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <form method="POST" >
                                @method('DELETE')
                                @csrf
                                <input type="hidden" id="quiz_id" name="quiz_id">
                                <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="delete_quiz()">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        
        
    </div><!-- /.content-container -->
    <!-- /.content -->
@endsection
@section('js')
    <script>
        var table = $("#quizzes").DataTable({
                orderCellsTop: true,
                fixedHeader: true,
                "order": [[ 0, "asc" ]],
                autoWidth: false,
                responsive: {
                    details: {
                        type: 'column'
                    }
                },
                "columnDefs": [
                    {
                        "targets": [1],
                        "searchable": false,
                        "sortable":true,
                    }
                ],
                buttons: ['excel', 'pdf', 'colvis' ],
                drawCallback: function () {
                    
                }
        });
        table.buttons().container().appendTo('.table-buttons');
        
        @if ($hasAbility['delete_quizzes'])
            $('#deleteModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var quiz_id = button.data('quizid'); // Extract info from data-* attributes
                var modal = $(this);
                modal.find('.modal-footer #quiz_id').val(quiz_id);
                modal.find('form').attr('action', '/admincp/quizzes/' + quiz_id);
            })
            function delete_quiz(){
                $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', true );
                $( 'button[type=submit], input[type=submit]' ).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                $.ajax({
                    url:"/admincp/quizzes/" + $("#quiz_id").val(),
                    type: 'post',
                    data: {
                        '_token':'{{csrf_token()}}',
                        '_method': 'DELETE'
                        },
                    success: function(response){
                        var rowID = $("#quiz_id").val()
                        $("#close_modal").click();
                        $('#quiz_'+rowID).fadeOut('slow', function(){
                            var table = $('#quizzes').DataTable();
                            table.row('#quiz_'+rowID).remove().draw();
                        });
                        
                        
                    }
                });
            }
        @endif

        
    </script>
@endsection
{{-- @section('body-classes',
'dark-mode => this is to activate dark mode
layout-navbar-fixed => this is to make the upper navbar fixed
sidebar-mini-xs => this is to prevent the sidebar from hiding on small screens
',) --}}
{{--
<!-- sidebar options -->
@section('sidebar-classes',
'
nav-child-indent => this puts indentation to a child <li> in the sidebar, however,
    if collapse is enebled so this is useless as it gets reset every collapse.
    nav-flat => These two classes make different background-colors to the children
<li></li>
nav-legacy
',)
<!-- /.sidebar options -->
--}}
