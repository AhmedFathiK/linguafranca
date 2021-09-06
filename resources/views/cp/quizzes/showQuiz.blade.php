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
                        <li class="breadcrumb-item"><a href="{{route('view.quizzes')}}">Quizzes</a></li>
                        <li class="breadcrumb-item active">{{$quiz->name}}</li>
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
                                                <a href="javascript:void(0)">
                                                    @if ($question->question_id)
                                                        <span class="added-question add-btn btn btn-success" data-qid="{{$question->id}}">Added</span>
                                                    @else 
                                                        <span class="add-btn btn btn-secondary" data-qid="{{$question->id}}">Add</span>
                                                    @endif
                                                </a>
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
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection
@section('js-codes')
    <script>
        @if ($hasAbility['edit_quizzes'])
            $(document).on('click', '.add-btn',  function (event){
                var questionId = $(event.target).data('qid');
                $( '.add-btn[data-qid="'+ questionId +'"]' ).prop( 'disabled', true );
                $( '.add-btn[data-qid="'+ questionId +'"]' ).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                $.ajax({
                    url:"/admincp/quizzes/{{$quiz->id}}/question/" + questionId,
                    type: 'post',
                    data: {
                        '_token':'{{csrf_token()}}'
                        },
                    success: function(Messages){
                        for(var Key in Messages){
                            if(Key == "added"){
                                toastr.success(Messages[Key]);
                                $('.add-btn[data-qid="'+ questionId +'"]').removeClass('btn-secondary');
                                $('.add-btn[data-qid="'+ questionId +'"]').addClass('btn-success');
                                $('.add-btn[data-qid="'+ questionId +'"]').prop( 'disabled', false );
                                $('.add-btn[data-qid="'+ questionId +'"]').html('Added');
                            }else if(Key == "removed"){
                                toastr.success(Messages[Key]);
                                $('.add-btn[data-qid="'+ questionId +'"]').removeClass('btn-success');
                                $('.add-btn[data-qid="'+ questionId +'"]').addClass('btn-secondary');
                                $('.add-btn[data-qid="'+ questionId +'"]').prop( 'disabled', false );
                                $('.add-btn[data-qid="'+ questionId +'"]').html('Add');
                            }else if(Key == "error"){
                                toastr.error(Messages[Key]);
                            }
                        }
                    },
                    error: function () {
                        toastr.error("There was an error adding the question.");
                    }
                });
            });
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
