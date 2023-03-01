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
        tr.dtrg-start .clickable{
                background-color: #ecf0fb !important;
                cursor: pointer;
                text-align: left;
                position: relative;
            }
            tr.dtrg-start .clickable:hover {
                background-color: #ecf0fb8f !important;
            }
            tr.dtrg-start .toggle-arrow {
                position: relative;
                right: 0;
                font-family: "Font Awesome 5 Free";
                font-weight: 900;
            }

            tr.collapsed.dtrg-start .toggle-arrow::before {
                content: "\f078";
            }

            tr.dtrg-start .toggle-arrow::before {
                content: "\f077";
            }
            .modal-fullscreen{
                max-width: 100%;
            }

            .added_question{
                background-color: #ccfbd4 !important;
            }
            
            .not-in-section{
                background-color: #22c03c;
                color: white;
                padding: 5px;
                border-radius: 4px;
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
    <div class="d-flex my-xl-auto right-content">
        <div class="{{'p' . themeRTL("r") . '-1'}} mb-3 mb-xl-0">
            <button type="button" id="refresh_table" class="btn btn-warning  btn-icon mr-2"><i class="mdi mdi-refresh"></i></button>
        </div>

        <div class="{{'p' . themeRTL("r") . '-1'}} mb-3 mb-xl-0">
            <button title="Bulk Change Section" type="button" id="changeSectionBtn" class="btn btn-info  btn-icon">
                <i class="fas fa-edit fa-2x"></i>
            </button>
        </div>

        <div class="{{'p' . themeRTL("r") . '-1'}} mb-3 mb-xl-0">
            <button title="Add Section" type="button" data-process="new" class="btn btn-info  btn-icon" data-toggle="modal" data-target="#quizSectionModal">
                <i class="fas fa-folder-plus fa-2x"></i>
            </button>
        </div>
        <div class="mb-3 mb-xl-0">
            <button title="Add Question" type="button" data-sectionid="no-section" class="btn btn-info  btn-icon" data-toggle="modal" data-target="#questionsModal">
                <i class="fas fa-plus fa-2x"></i>
            </button>
        </div>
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
                        <h3 class="card-title">Quiz Questions</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body table-responsive">
                        <table id="quiz_questions" class="table table-bordered table-striped dataTable">
                            <thead>
                                <tr>
                                    <th><abbr title="Quiz Question ID">QQID</abbr></th>
                                    <th class="searchable">Title</th>
                                    <th class="searchable">Question</th>
                                    <th class="searchable">Type</th>
                                    <th class="searchable">Tags</th>
                                    <th class="searchable">Vocab</th>
                                    <th class="searchable">Grammar</th>
                                    <th>Section</th>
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
                                        <th class="searchable"><input class="form-control" placeholder="Search Section" type="text"></th>
                                    </form>
                                </tr>
                            </thead>
                            <tbody>
                                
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
                                    <th>Section</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                
                <!-- /.card -->
            </div>
        </div>
        @if ($hasAbility['edit_quizzes'] or $hasAbility['extend_quizzes'])
            <div class="modal fade" id="quizSectionModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="quizSectionForm" method="post">
                    @method('POST')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="quizSectionModalLabel">Create a quiz section</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <Label for="group_name">Name</Label>
                                            <input type="text" name="section_name" id="section_name" required="required" class="form-control">
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label for="group_description">Description</Label>
                                            <textarea type="text" name="section_description" id="section_description" class="form-control"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeQuizSectionModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success" onclick="">Create</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal fade" id="bulkSectionChange" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="bulkSectionChangeForm" action="{{route('bulk.quiz.questions.section.change', ['quiz'=> $quiz->id])}}" method="post">
                    @method('Patch')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="bulkSectionChangeModalLabel">Change section</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <Label for="group_name">Move To:</Label>
                                            <select name="section" id="section" class="form-control">

                                            </select>                                        
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeQuizBulkSectionChangeModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary" onclick="">Move</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal fade" id="questionsModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-fullscreen">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="quizSectionModalLabel">Add/Remove Questions</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div id="questions_bank_table_buttons" class="mb-1"></div>
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="table-responsive" >
                                            <table id="questions" class="table table-bordered table-striped dataTable">
                                                <thead>
                                                    <tr>
                                                        <th>Actions</th>
                                                        <th class="searchable">Title</th>
                                                        <th class="searchable">Question</th>
                                                        <th class="searchable">Type</th>
                                                        <th class="searchable">Tags</th>
                                                        <th class="searchable">Vocab</th>
                                                        <th class="searchable">Grammar</th>
                                                        <th class="searchable">Created By</th>
                                                        <th class="searchable">Updated By</th>
                                                    </tr>
                                                    {{-- <tr>
                                                        <form autocomplete="off">
                                                            <th><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                                            <th class="searchable"><input class="form-control" placeholder="Search Title" type="text"></th>
                                                            <th class="searchable"><input class="form-control" placeholder="Search Question" type="text"></th>
                                                            <th class="searchable"><input class="form-control" placeholder="Search Type" type="text"></th>
                                                            <th class="searchable"><input class="form-control" placeholder="Search Tags" type="text"></th>
                                                            <th class="searchable"><input class="form-control" placeholder="Search Vocab" type="text"></th>
                                                            <th class="searchable"><input class="form-control" placeholder="Search Grammar" type="text"></th>
                                                            <th class="searchable"><input class="form-control" placeholder="Search Created By" type="text"></th>
                                                            <th class="searchable"><input class="form-control" placeholder="Search Updated By" type="text"></th>
                                                        </form>
                                                    </tr> --}}
                                                </thead>
                                                <tbody>
                                                    
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th>Actions</th>
                                                        <th class="searchable">Title</th>
                                                        <th class="searchable">Question</th>
                                                        <th class="searchable">Type</th>
                                                        <th class="searchable">Tags</th>
                                                        <th class="searchable">Vocab</th>
                                                        <th class="searchable">Grammar</th>
                                                        <th class="searchable">Created By</th>
                                                        <th class="searchable">Updated By</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" id="selected_section" name="section" value="">
                            <button id="closeQuizQuestionsModal" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="deleteSectionModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Delete Section</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to delete the section?
                        </div>
                        <div class="modal-footer">
                            <button id="close_delete_section_modal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <form id="deleteSectionForm" method="POST" >
                                @method('DELETE')
                                @csrf
                                <input type="hidden" id="section_id" name="section_id">
                                <button type="submit" class="btn btn-danger">Delete</button>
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
        $(document).ready(function() {
            //{{-- ############################# <table_options> ############################# --}}
                var collapsedGroups = {};
                var quizQuestionsTable = $('#quiz_questions').DataTable({
                    orderCellsTop: true,
                    "processing": true,
                    "lengthMenu": [
                        [10, 20, 50, 100, -1],
                        ["10", "20", "50", "100", "All"]
                    ],
                    pageLength: 50,
                    ajax:{
                        url:"{{route('get.quiz.questions.ajax', ['quiz'=> $quiz->id])}}",
                        data:{
                            "_token": "{{csrf_token()}}"
                        },
                        "dataSrc": "",
                        type:"post"
                    },
                    fixedHeader: true,
                    "searching": true,
                    orderFixed: [
                        [7, 'asc']
                    ],
                    select: {
                        style: 'multi'
                    },
                    autoWidth: false,
                    rowGroup: {
                        endRender: null,
                        startRender: function(rows, group) {
                            var collapsed = !!collapsedGroups[group];
                            rows.nodes().each(function(r) {
                                r.style.display = collapsed ? 'none' : '';
                            });
                            
                            // salesGroupSum = $.fn.dataTable.render.number('.', ',', 2, '', ' €').display(
                            //     salesGroupSum);

                            // var qty = rows
                            //     .data()
                            //     .pluck(3)
                            //     .sum();
                            // qty = $.fn.dataTable.render.number('.', ',', 0, '', ' Stk.').display(qty);
                            var first_row_data = quizQuestionsTable.row( rows.nodes()[0] ).data();
                            var section_id = first_row_data["section_id"];
                            if(section_id == null) {
                                section_id = "no-section";
                            }
                            
                            //show delete button only on sections rows
                            var deleteBtn = "";
                            if(section_id && section_id != "no-section"){
                                deleteBtn = '<a class="action-btn" data-sectionid="'+section_id+'" data-toggle="modal" data-target="#deleteSectionModal" href="javascript:void(0)" title="Delete Section">'+
                                            '<span class="fa-stack" style="vertical-align: top;">'+
                                                '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                '<i  class="fas fa-trash-alt fa-stack-1x"></i>'+
                                            '</span>'+
                                        '</a>';
                            }
                            return $('<tr/>')
                                .append('<td colspan="7" class="clickable"> <b>' + group + " (" + rows.count() + ")" +
                                    ' <span class="toggle-arrow"></span></b></td><td>' +
                                    '<a class="action-btn" data-sectionid="'+section_id+'" data-toggle="modal" data-target="#questionsModal" href="javascript:void(0)" title="View Questions">'+
                                            '<span class="fa-stack" style="vertical-align: top;">'+
                                                '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                '<i  class="fas fa-list fa-stack-1x"></i>'+
                                            '</span>'+
                                        '</a> '+
                                        deleteBtn + 
                                        '</td>')
                                .attr('data-name', group)
                                .toggleClass('collapsed', collapsed);
                            
                        },

                        dataSrc: 'section'
                    },
                    
                    "columns":[
                        {
                            data: 'id',
                            title: '<abbr title="Quiz Question ID">QQID</abbr>'
                        },
                        {
                            data: 'question.title',
                            title: 'Title',
                        },
                        {
                            data: 'question.question',
                            title: 'Question',
                        },
                        {
                            data: 'question.type',
                            title: 'Type',
                            render: function ( data, type, row ) {
                                return data["name"];
                                return row["question"]["type"]["name"];
                            }
                        },
                        {
                            data: 'question.tags',
                            title: 'Tags',
                            render: function ( data, type, row ) {
                                var tags = '<ul class="tags_list">';
                                for (var key in data) {
                                    tags += '<li>'+data[key]["name"]+'</li>';
                                }
                                tags += '</ul>';
                                return tags;
                            }
                        },
                        {
                            data: 'question.vocab',
                            title: 'Vocab',
                            render: function ( data, type, row ) {
                                var vocab = '<ul class="tags_list">';
                                for (var key in data) {
                                    vocab += '<li>'+data[key]["word"]+'</li>';
                                }
                                vocab += '</ul>';
                                return vocab;
                            }
                        },
                        {
                            data: 'question.grammar_rules',
                            render: function ( data, type, row ) {
                                var grammar_rules = '<ul class="tags_list">';
                                for (var key in data) {
                                    grammar_rules += '<li>'+data[key]["name"]+'</li>';
                                }
                                grammar_rules += '</ul>';
                                return grammar_rules;
                            }
                        },
                        {
                            data: 'section.id',
                            title: 'Section',
                            render: function ( data, type, row ) {
                                if(data){
                                    return row["section"]["name"];
                                }else{
                                    return ["No Section"];
                                }
                                
                            }
                        },
                        
                    ],
                    "columnDefs": [
                        
                    ],
                    buttons: ['print', 'excel', 'pdf'],
                    "createdRow": function( row, data, dataIndex ) {
                        
                    },
                    drawCallback: function() {
                        
                    },
                    "initComplete": function (oSettings, json) {
                        // Collapse Groups
                        $('#quiz_questions tbody tr.dtrg-start').each(function() {
                            var name = $(this).data('name');
                            collapsedGroups[name] = !collapsedGroups[name];
                        });
                        quizQuestionsTable.draw(false);
                    }
                });

                //####################grouping
                quizQuestionsTable.rowGroup().dataSrc("section.name");

                $('#quiz_questions tbody').on('click', 'tr.dtrg-start .clickable', function() {
                    if($(this).hasClass("")){
                        alert("sdfvsdvs");
                    }

                    var name = $(this).closest("tr").data('name');
                    collapsedGroups[name] = !collapsedGroups[name];
                    quizQuestionsTable.draw(false);
                });

                //####################search
                $('#quiz_questions thead tr:eq(1) th').each(function(i) {
                    $(this).css({"text-align":"center", "padding":"12px"});

                    $('input, select', this).on('keyup change', function() {
                        if (quizQuestionsTable.column(i).search() !== this.value) {
                            quizQuestionsTable
                                .column(i)
                                .search(this.value)
                                .draw();
                        }
                    });
                });

                //refresh table button
                $(document).on("click", "#refresh_table", function () {
                    $('.dataTable thead select').val(null).trigger("change");
                    $('.searchable input').val(null).trigger("change");
                    quizQuestionsTable.search('').draw();
                    quizQuestionsTable.columns('').search('').ajax.reload();
                })
                //reset table thead search inputs
                $("#reset_table_search").click(function(){
                    $('#quiz_questions thead select2').val(null).trigger("change");
                    $('#quiz_questions .searchable input').val(null).trigger("change");
                });

                quizQuestionsTable.buttons().container().appendTo('.table-buttons');
            //{{-- ############################# </table_options> ############################# --}}


            //{{-- ############################# <question_bank_table_options> ############################# --}}
                var QuestionsBank = $("#questions").DataTable({
                        orderCellsTop: true,
                        fixedHeader: true,
                        serverSide: true,
                        autoWidth: false,
                        ajax:   {
                            url:"{{route('get.quiz.questions.with.all.other.questions', ['quiz'=> $quiz->id])}}",
                            data:{
                                "_token": "{{csrf_token()}}"
                            },
                            "dataSrc": "data",
                            type:"post"
                        },
                        "ordering": false,
                        "columns":[
                            {
                                data: 'id',
                                render: function ( data, type, row ) {
                                    html = "";
                                    @if($hasAbility['edit_quizzes'])
                                        
                                        html += '<a href="javascript:void(0)">';
                                            if (row.question_id){ //{{--if the question is included in the quiz--}}
                                                var selected_section = $("#selected_section").val();
                                        
                                                if( selected_section == ""){
                                                    selected_section = null;
                                                }

                                                if(row.section_id == selected_section){
                                                    html += '<span class="added-question add-btn btn btn-success" data-qid="' + data + '">Added</span>';
                                                }else if(!row.section_id && selected_section == "no-section") {
                                                    html += '<span class="added-question add-btn btn btn-success" data-qid="' + data + '">Added</span>';
                                                }else{
                                                    html += '<span class="not-in-section">Not In Section</span>';
                                                }
                                            }else{
                                                html += '<span class="add-btn btn btn-secondary" data-qid="' + data + '">Add</span>';
                                            }
                                        html += '</a>';
                                        
                                    @elseif($hasAbility['extend_quizzes'] and $quiz->creator_id == session()->get('user'))
                                        if(row.creator_id == {{session()->get('user')}} && row.native != "1"){
                                            html += '<a href="javascript:void(0)">';
                                            if (row.question_id) { //{{--if the question is included in the quiz--}}
                                                html += '<span class="added-question add-btn btn btn-success" data-qid="' + data + '">Added</span>';
                                            }else{
                                                html += '<span class="add-btn btn btn-secondary" data-qid="' + data + '">Add</span>';
                                            }
                                            html += '</a>';
                                        }
                                    @endif
                                    
                                    

                                    return html;
                                },
                                className: "actionsIcons",
                                title: 'Actions', 
                            },
                            {
                                data: 'title',
                                title: 'Title'
                            },
                            {
                                data: 'question',
                                title: 'Question'
                            },
                            {
                                data: 'type.name',
                                title: 'Type'
                            },
                            {
                                data: 'tags',
                                title: 'Tags',
                                render: function (data, type, row) {
                                    var tags = '<ul class="tags_list">';
                                    for (var key in data) {
                                        tags += '<li>'+data[key]['name']+'</li>';
                                    }
                                    tags += '</ul>';
                                    return tags;
                                }
                            },
                            {
                                data: 'vocab',
                                title: 'Vocab',
                                render: function (data, type, row) {
                                    var vocab = '<ul class="tags_list">';
                                    for (var key in data) {
                                        vocab += '<li>'+data[key]['word']+'</li>';
                                    }
                                    vocab += '</ul>';
                                    return vocab;
                                }
                            },
                            {
                                data: 'grammar_rules',
                                title: 'Grammar',
                                render: function (data, type, row) {
                                    var tags = '<ul class="tags_list">';
                                    for (var key in data) {
                                        tags += '<li>'+data[key]['name']+'</li>';
                                    }
                                    tags += '</ul>';
                                    return tags;
                                }
                            },
                            {
                                data: 'creator.fullname',
                                title: 'Created By'
                            },
                            {
                                data: 'updated_user.fullname',
                                title: 'Updated By'
                            },
                        ],
                        createdRow: function( row, data, dataIndex ) {
                            // Set the data attributes
                            if(data.question_id){
                                $( row ).addClass('added_question');
                            }
                            
                        },
                        buttons: ['excel', 'pdf', 'colvis' ],
                        "initComplete": function() {
                            $("#questions_bank_table_buttons").append(QuestionsBank.buttons().container());
                        },
                });


                $('#questions thead tr:eq(1) th').each(function(i) {
                    $(this).css({"text-align":"center", "padding":"12px"});

                    $('input, select', this).on('keyup change', function() {
                        if (QuestionsBank.column(i).search() !== this.value) {
                            QuestionsBank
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
                
                $(document).on('show.bs.modal','#questionsModal', function (event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var modal = $(this);
                    var section_id = button.data('sectionid');
                    $("#selected_section").val(section_id);
                    if(section_id == "null" || section_id == ""){
                        var url = "{{route('get.quiz.questions.with.all.other.questions', ['quiz'=> $quiz->id])}}";
                    }else{
                        var url = "{{route('get.quiz.questions.with.all.other.questions', ['quiz'=> $quiz->id])}}/" + section_id;
                    }
                    QuestionsBank.ajax.url(url).load( null, false );
                    
                });
                @if ($hasAbility['edit_quizzes'] or $hasAbility['extend_quizzes'] and $quiz->creator_id === session()->get('user'))
                    $(document).on('click', '.add-btn',  function (event){
                        event.preventDefault();

                        var submitButton = $(event.target);
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                    
                        var questionId = submitButton.data('qid');
                        var url = "/admincp/quizzes/{{$quiz->id}}/question/" + questionId;
                        if($("#selected_section").val() && $("#selected_section").val() != "no-section"){
                            url += "/" + $("#selected_section").val();
                        }
                        $.ajax({
                            url: url,
                            type: 'post',
                            data: {
                                '_token':'{{csrf_token()}}'
                                },
                            success: function(Messages){
                                for(var key in Messages){
                                    if(key == "added"){
                                        $('#quiz_questions').DataTable().ajax.reload(null, false);
                                        toastr.success(Messages[key]);
                                        submitButton.removeClass('btn-secondary');
                                        submitButton.addClass('btn-success');
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html('Added');
                                    }else if(key == "removed"){
                                        $('#quiz_questions').DataTable().ajax.reload(null, false);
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
            //{{-- ############################# </question_bank_table_options> ############################# --}}

            //{{-- ############################# <create_Edit_section> ############################# --}}
                $("#quizSectionForm").submit(function(e){
                    e.preventDefault();
                    var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                    var formData = new FormData(this);
                    /* {{--change the text of the submit button--}} */
                    submitButton.prop( 'disabled', true );
                    var buttonText = submitButton.text();
                    submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                    //{{--submit user data--}}
                    $.ajax({
                        url: $(this).attr('action'),
                        type: "post",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function (Messages) {
                            for (var key in Messages) {
                                if (key == "success"){//{{--if there is no error--}}
                                    toastr.success(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                    $("#closeQuizSectionModal").click();
                                }else if (key == "error") {//{{--if there is a handeled error--}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                }else {//{{--if there is another validation error or an unhandeled one--}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                }
                            }
                        },
                        error:function (Messages) {
                            toastr.error("Failed to create the user.");
                            submitButton.prop( 'disabled', false );
                            submitButton.html(buttonText);
                        }

                    });
                });

                $('#quizSectionModal').on('show.bs.modal', function(event) {
                    var button  = $(event.relatedTarget) // Button that triggered the modal
                    var process = button.data('process') // Extract info from data-* attributes
                    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
                    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
                    var modal = $(this)
                    if (process == "new"){
                        modal.find('form').attr('action', "{{route('store.quiz.section', ['quiz'=> $quiz->id])}}");
                        modal.find('input[name="_method"]').val('POST');
                        modal.find('form').trigger('reset');
                        
                        $("#quizSectionModalLabel").html('Add a new section');
                        $("#AddAndEditModalSubmitBtn").html("Create");
                    }else if(process == "edit"){
                        @if($hasAbility['edit_quizzes'] or $hasAbility['extend_quizzes'])
                            var lead_id = button.data('leadid'); // Extract info from data-* attributes
                            var row =   table.row( button.closest("tr") );
                            var row_data =   row.data();
                            modal.find('form').attr('action', '/admincp/leads/' + lead_id);
                            modal.find('input[name="_method"]').val('PATCH');
                            $("#state_col").show();
                            $("#state").val(row_data["state"].toLowerCase()).trigger("change");
                            $("#AddAndEditModalLabel").html('Edit a lead');
                            if(row_data['sales_employee']){
                                $("#sales_employee").append("<option value='" + row_data['sales_employee']['id'] + "'>" + row_data['sales_employee']['fullname'] + "</option>");
                                $("#sales_employee").val(row_data['sales_employee']['id']).trigger("change");
                            }else{
                                $("#sales_employee").val(null).trigger("change");
                                $("#sales_employee").html("");
                            }
                            if(row_data['courses']){
                                $("#courses").html("");
                                for (let i = 0; i < row_data["courses"].length; i++) {
                                    const course = row_data["courses"][i];
                                    $("#courses").append("<option value='" + course['id'] + "' selected>" + course['name'] + "</option>");
                                }
                                $("#courses").trigger("change");
                            }else{
                                $("#course").val(null).trigger("change");
                                $("#course").html("");
                            }
                            $("#first_name").val(row_data["first_name"]);
                            $("#surname").val(row_data["surname"]);
                            $("#phone1").val(row_data["phone1"]);
                            $("#phone2").val(row_data["phone2"]);
                            $("#address").val(row_data["address"]);
                            $("#university").val(row_data["university"]);
                            $("#faculty").val(row_data["faculty"]);
                            $("#national_id").val(row_data["national id"]);
                            $("#AddAndEditModalSubmitBtn").html("Update");
                        @endif
                    }
                });
            //{{-- ############################# </create_Edit_section> ############################# --}}

            
            //{{-- ############################# <bulk_section_change> ############################# --}}
                $("#section").select2({
                    theme: 'bootstrap4',
                    placeholder: "Select A Course",
                    allowClear: true,
                    ajax: {
                        url: function (params) {
                            if(params.term == null){
                                return '/admincp/quizzes/' + {{$quiz->id}} +'/sections';
                            }else{
                                var term = params.term.trim();
                                if(term == ""){
                                    return '/admincp/quizzes/' + {{$quiz->id}} +'/sections';
                                }else{
                                    return '/admincp/quizzes/' + {{$quiz->id}} + '/sections/' + term;
                                }
                            }
                        },
                        data: {
                            "_token" : "{{csrf_token()}}"
                        },
                        type:"post",
                        processResults:function(response){
                            return {results: response}
                        },
                        delay:250
                    }
                });

                $("#bulkSectionChangeForm").submit(function(e){
                    e.preventDefault();
                    var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                    var formData = new FormData(this);
                    /* {{--change the text of the submit button--}} */
                    submitButton.prop( 'disabled', true );
                    var buttonText = submitButton.text();
                    submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                    
                    var selected_questions = quizQuestionsTable.rows( { selected: true } ).data().pluck("id").toArray();
                    $.ajax({
                        url: "{{route('bulk.quiz.questions.section.change', ['quiz'=> $quiz->id])}}",
                        type: "post",
                        data: {
                            "_token": "{{csrf_token()}}",
                            "_method": "PATCH",
                            "questions_ids": selected_questions,
                            "section_id": $("#section").val()
                        },
                        success: function (Messages) {
                            for (var key in Messages) {
                                if (key == "success"){//{{--if there is no error--}}
                                    toastr.success(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                    $("#closeQuizBulkSectionChangeModal").click();
                                    $('#quiz_questions').DataTable().ajax.reload(null, false);
                                }else if (key == "error") {//{{--if there is a handeled error--}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                }else {//{{--if there is another validation error or an unhandeled one--}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                }
                            }
                        },
                        error:function (Messages) {
                            toastr.error("Failed to complete the process.");
                            submitButton.prop( 'disabled', false );
                            submitButton.html(buttonText);
                        }

                    });
                });
                
                $('#changeSectionBtn').on('click', function(event) {
                    var selected_questions = quizQuestionsTable.rows( { selected: true } ).data().pluck("id").toArray();
                    console.log(selected_questions);
                    if(selected_questions.length < 1){
                        toastr.warning("No Selected Leads");
                    }else{
                        $('#bulkSectionChange').modal('show');
                    }
                });
            //{{-- ############################# </bulk_section_change> ############################# --}}
        });
        
            //{{-- ############################# <delete_section> ############################# --}}
                $('#deleteSectionModal').on('show.bs.modal', function (event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var section_id = button.data('sectionid'); // Extract info from data-* attributes
                    var modal = $(this);
                    modal.find('.modal-footer #section_id').val(section_id);
                    modal.find('form').attr('action', '{{route("delete.quiz.section", ["quiz"=> $quiz->id])}}');
                })

                $("#deleteSectionForm").submit(function(e){
                    e.preventDefault();
                    var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                    var formData = new FormData(this);
                    /* {{--change the text of the submit button--}} */
                    submitButton.prop( 'disabled', true );
                    var buttonText = submitButton.text();
                    submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );

                    $.ajax({
                        url: "{{route('delete.quiz.section', ['quiz'=> $quiz->id])}}",
                        type: "post",
                        data: {
                            "_token": "{{csrf_token()}}",
                            "_method": "DELETE",
                            "section_id": $("#section_id").val()
                        },
                        success: function (Messages) {
                            for (var key in Messages) {
                                if (key == "success"){//{{--if there is no error--}}
                                    toastr.success(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                    $("#close_delete_section_modal").click();
                                    $('#quiz_questions').DataTable().ajax.reload(null, false);
                                }else if (key == "error") {//{{--if there is a handeled error--}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                }else {//{{--if there is another validation error or an unhandeled one--}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                }
                            }
                        },
                        error:function (Messages) {
                            toastr.error("Failed to complete the process.");
                            submitButton.prop( 'disabled', false );
                            submitButton.html(buttonText);
                        }

                    });
                });

            //{{-- ############################# </delete_section> ############################# --}}

        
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
