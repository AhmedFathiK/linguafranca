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
            <h4 class="content-title mb-0 my-auto">Quizzes</h4><span class="text-muted mt-1 tx-13 mx-2 mb-0">/ {{$quiz->name}}</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content"></div>
</div>
@endsection

@section('content')
    <!-- Main content -->
    <div class="content-container">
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
                                    <th class="searchable">Grammar</th>
                                    <th>Actions</th>
                                </tr>
                                <tr>
                                    <form autocomplete="off">
                                        <th><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Title" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Question" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Type" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Tags" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Vocab" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Grammar" type="text"></th>
                                        <th></th>
                                    </form>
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
                                                    <li>{{$tag->name}}</li>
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
                                        <td>
                                            <ul class="tags_list">
                                                @foreach ($question->grammar_rules as  $rule)
                                                    <li>{{$rule['text']}}</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <td class="actionsIcons">
                                            @if($hasAbility['edit_quizzes'] or $hasAbility['extend_quizzes'] and $quiz->creator_id == session()->get('user') and $question->creator_id == session()->get('user') and $question->native != "1")
                                                <a href="javascript:void(0)">
                                                    @if ($question->question_id){{--if the question is included in the quiz--}}
                                                        <span class="added-question add-btn btn btn-success" data-qid="{{$question->id}}">Added</span>
                                                    @else
                                                        <span class="add-btn btn btn-secondary" data-qid="{{$question->id}}">Add</span>
                                                    @endif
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
                                    <th class="searchable">Grammar</th>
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
    </div><!-- /.content-container -->
    <!-- /.content -->
@endsection
@section('js')
    <script>
        var table = $("#questions").DataTable({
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
        $('#questions thead tr:eq(1) th').each(function(i) {
            $(this).css({"text-align":"center", "padding":"12px"});

            $('input, select', this).on('keyup change', function() {
                if (table.column(i).search() !== this.value) {
                    table
                        .column(i)
                        .search(this.value)
                        .draw();
                }
            });
        });
        //reset table thead search inputs
        $("#reset_table_search").click(function(){
            $('.dataTable thead select2').val(null).trigger("change");
            $('.searchable input').val(null).trigger("change");
        });
        table.buttons().container().appendTo('.table-buttons');

        @if ($hasAbility['edit_quizzes'] or $hasAbility['extend_quizzes'] and $quiz->creator_id === session()->get('user'))
            $(document).on('click', '.add-btn',  function (event){
                event.preventDefault();
                var submitButton = $(event.target);
                submitButton.prop('disabled', true);
                var buttonHtml = submitButton.html();
                submitButton.html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
                    );
                var questionId = submitButton.data('qid');
                $.ajax({
                    url:"/admincp/quizzes/{{$quiz->id}}/question/" + questionId,
                    type: 'post',
                    data: {
                        '_token':'{{csrf_token()}}'
                        },
                    success: function(Messages){
                        for(var key in Messages){
                            if(key == "added"){
                                toastr.success(Messages[key]);
                                submitButton.removeClass('btn-secondary');
                                submitButton.addClass('btn-success');
                                submitButton.prop( 'disabled', false );
                                submitButton.html('Added');
                            }else if(key == "removed"){
                                toastr.success(Messages[key]);
                                submitButton.removeClass('btn-success');
                                submitButton.addClass('btn-secondary');
                                submitButton.prop( 'disabled', false );
                                submitButton.html('Add');
                            }else if(key == "error"){
                                toastr.error(Messages[key]);
                                submitButton.prop('disabled', false);
                                submitButton.html(buttonHtml);
                            }
                        }
                    },
                    error: function () {
                        submitButton.prop('disabled', false);
                        submitButton.html(buttonHtml);
                        toastr.error("Failed to complete the process.");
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
