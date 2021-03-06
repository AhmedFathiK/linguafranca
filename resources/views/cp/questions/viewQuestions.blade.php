@extends('cp.layouts.adminMaster')
@section('head')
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
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Questions Bank</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">Questions Bank</li>
                    </ol>
                </div><!-- /.col -->
                
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
        
    </section>
    <!-- /.content-header -->
    
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Questions table</h3>
                            @if ($hasAbility['add_questions'])
                            <a class="btn btn-primary float-right" href="{{route('create.question')}}">
                                Create a new question
                            </a>
                            @endif
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <table id="questions" class="table table-bordered table-striped dataTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th class="searchable">Title</th>
                                        <th class="searchable">Question</th>
                                        <th class="searchable">Type</th>
                                        <th class="searchable">Tags</th>
                                        <th class="searchable">Vocab</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($questions as $question)
                                        <tr id="question_{{$question['id']}}">
                                            <td>{{ $index++ }}</td>
                                            <td>{{ $question->title }}</td>
                                            <td>{!! $question->question !!}</td>
                                            <td>{{ $question->type['name'] }}</td>
                                            <td>
                                                <ul class="tags_list">
                                                    @foreach ($question->tags as  $tag)
                                                        <li>{{$tag}}</li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                            <td>
                                                <ul class="tags_list">
                                                    @foreach ($question->vocab as  $word)
                                                        <li>{{$word['text']}}</li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                            <td class="actionsIcons">
                                                <a href="{{route('show.question', ['question'=> $question->id])}}">
                                                    <i style="color: dodgerblue;" class="fas fa-eye fa-2x"></i>
                                                </a>
                                                @if ($hasAbility['edit_questions'])
                                                    <a href="{{route('edit.question', ['question'=> $question->id])}}">
                                                        <i style="color: rgb(73, 192, 89); " class="fas fa-edit fa-2x"></i>
                                                    </a>
                                                @endif

                                                @if ($hasAbility['delete_questions'])
                                                <a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-questionid="{{$question['id']}}">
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
                                        <th class="searchable">Title</th>
                                        <th class="searchable">Question</th>
                                        <th class="searchable">Type</th>
                                        <th class="searchable">Tags</th>
                                        <th class="searchable">Vocab</th>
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
            @if ($hasAbility['delete_questions'])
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
                            Are you sure you want to delete the question?
                        </div>
                        <div class="modal-footer">
                            <button id="close_modal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <form method="POST" >
                                @method('DELETE')
                                @csrf
                                <input type="hidden" id="question_id" name="question_id">
                                <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="delete_question()">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection
@section('js-codes')
    <script>
        @if ($hasAbility['delete_questions'])
        $('#deleteModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var question_id = button.data('questionid'); // Extract info from data-* attributes
            var modal = $(this);
            modal.find('.modal-footer #question_id').val(question_id);
            modal.find('form').attr('action', '/admincp/questions/' + question_id);
        })
        function delete_question(){
            $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', true );
			$( 'button[type=submit], input[type=submit]' ).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
            $.ajax({
                url:"/admincp/questions/" + $("#question_id").val(),
                type: 'post',
                data: {
                    '_token':'{{csrf_token()}}',
                    '_method': 'DELETE'
                    },
                success: function(response){
                    var rowID = $("#question_id").val()
                    $("#close_modal").click();
                    $('#question_'+rowID).fadeOut('slow', function(){
                        var table = $('#questions').DataTable();
                        table.row('#question_'+rowID).remove().draw();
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
