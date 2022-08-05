@extends('layouts.admin-master',['datatable' => true])
@section('css')
    <style>
        .actionsIcons{
            width: 70px !important;
            max-width: 70px !important;
            padding: 5px !important;
        }
        .fa-stack{
            margin: 2px -3px;
            
        }
        .fa-stack .fas.fa-stack-1x{
            color: #363636;
        }
        .fa-stack .fas.fa-circle{
            color: rgb(148, 165, 182);
        }
        .fa-stack:hover .fas.fa-circle{
            color: lightslategray;
        }
        .fa-stack:hover .fas.fa-stack-1x{
            color: white;
        }
        td{
            text-align: center; 
        }
        .valid-voucher{
            background-color: #a1d6a1  !important;
        }
            
    </style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Dictionaries</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Grammar </span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        @if ($hasAbility['extend_dictionaries'])
            <button data-toggle="modal" data-target="#addAndEditModal" data-process="new" class="btn rounded-button btn-info"><i class="fas fa-plus"></i> Create a new Rule</button>
        @endif
    </div>
</div>
@endsection

@section('content')
    <!-- Main content -->
    <div class="container-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="table-buttons"></div>
                        <div class="mt-3">Rules type: </div>
                        {{-- <div>
                            
                            <input class="filter" type="radio" name="rules_filter[]" id="rules_filter_primary" value="{{route('view.grammar.rules.ajax', ['dictionary' => $dictionary->id, 'type'=>'primary_rules'])}}">
                            <label for="rules_filter_primary">Primary Rule: </label>
                            <label for="rules_filter_sub">Sub Rule: </label>
                            <input class="filter" type="radio" name="rules_filter[]" id="rules_filter_sub" value="{{route('view.grammar.rules.ajax', ['dictionary' => $dictionary->id, 'type'=>'sub_rules'])}}" checked>
                        </div> --}}
                        <div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input name="rules_filter" id="rules_filter_primary" type="radio"
                                    required="required" class="custom-control-input filter" value="{{route('view.grammar.rules.ajax', ['dictionary' => $dictionary->id, 'type'=>'primary_rules'])}}">
                                <label for="rules_filter_primary" class="custom-control-label">Primary Rule</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input name="rules_filter" id="rules_filter_sub" type="radio"
                                    required="required" class="custom-control-input filter" value="{{route('view.grammar.rules.ajax', ['dictionary' => $dictionary->id, 'type'=>'sub_rules'])}}" checked>
                                <label for="rules_filter_sub" class="custom-control-label">Sub Rule</label>
                            </div>
                        </div>   
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body table-responsive">
                        <table id="grammar_table" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th style="min-width: 70px;">Actions</th>
                                    <th class="searchable" style="width: 20%">Rule</th>
                                    <th class="searchable" style="width: 15%">Rule State</th>
                                    <th class="searchable">Sub To</th>
                                </tr>
                                <tr>
                                    <form autocomplete="off">
                                        <th></th>
                                        <th><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Rule Names" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Main Rules" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search categories" type="text" ></th>
                                    </form>
                                </tr>
                            </thead>
                            <tbody>
                                
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th></th>
                                    <th style="min-width: 70px;">Actions</th>
                                    <th class="searchable" style="width: 20%">Rule</th>
                                    <th class="searchable" style="width: 15%">Rule State</th>
                                    <th class="searchable">Sub To</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>

        {{-- @if ($hasAbility['delete_vouchers'])
            <div class="modal fade" id="deleteVoucherModal" tabindex="-1" role="dialog"
                aria-labelledby="deleteVoucherModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteVoucherModalLabel">Delete</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to delete the voucher?
                        </div>
                        <div class="modal-footer">
                            <button id="close_modal" type="button" class="btn btn-secondary"
                                data-dismiss="modal">Cancel</button>

                            <form method="POST">
                                @method('DELETE')
                                @csrf
                                <input type="hidden" id="voucher_id" name="voucher_id">
                                <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="delete_voucher()">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        --}}
        @if($hasAbility["extend_dictionaries"])
            <div class="modal fade" id="addAndEditModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="addAndEditForm" action="{{route('store.grammar', ['dictionary' => $dictionary->id])}}" method="post">
                    @method('POST')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="AddAndEditModalLabel">Add a new rule</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-6 form-group">
                                            <Label for="code">Rule Name:</Label>
                                            <input name="rule_name" id="rule_name" type="text" value="" class="form-control" placeholder="Enter the rule name." required field="required field">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label>Primary Rule:</label>
                                            <div>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input name="primary" id="primary_rule_1" type="radio"
                                                        required="required" class="custom-control-input" value="1" checked>
                                                    <label for="primary_rule_1" class="custom-control-label">Yes</label>
                                                </div>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input name="primary" id="primary_rule_0" type="radio"
                                                        required="required" class="custom-control-input" value="0">
                                                    <label for="primary_rule_0" class="custom-control-label">No</label>
                                                </div>
                                            </div>    
                                        </div>
                                        <div class="col-6 form-group" id="main_rule_select_section">
                                            <label for="primary_rules">Sub-rule to:</label>
                                            <select id="primary_rules" name="primary_rule" class="form-control" required>
                                                <option label="Select A Rule"></option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeAddAndEditModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="AddAndEditModalSubmitBtn" type="submit" class="btn btn-primary" onclick="">Create</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif 
    </div><!-- /.container-fluid -->
@endsection
@section('js')
        <script>
            $(document).ready(function () {
                $(".filter").click(function () {
                    table.ajax.url($(".filter:checked").val()).load();
                })

                //{{--############################# <tables_options> #############################--}}
                    var collapsedGroups = {};
                    var table = $('#grammar_table').DataTable({
                        orderCellsTop: true,
                        "processing": true,
                        "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                        fixedHeader: true,
                        pageLength: 20,
                        "searching": true,
                        "order": [[ 3, "asc" ]],
                        autoWidth: false,
                        ajax:{
                            url: $(".filter:checked").val(),
                            dataSrc: "",
                            data:{
                                "_token": "{{csrf_token()}}"
                            },
                            type:"post"
                        },
                        responsive: {
                            details: {
                                type: 'column'
                            }
                        },
                        "createdRow": function( row, data, dataIndex ) {
                            
                        },
                        "columns":[
                            {
                                data: 'id',
                                render: function(data, type, row) {
                                    return "";
                                }
                            },
                            {
                                data: 'id',
                                render: function ( data, type, row ) {
                                    var buttons = ''
                                                @if ($hasAbility["extend_dictionaries"])
                                                    +'<a data-ruleid="'+data+'" data-process="edit" data-toggle="modal" data-target="#addAndEditModal" href="javascript:void(0)" title="Edit The Rule">'+
                                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                            '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                        '</span>'+
                                                    '</a>'
                                                @endif
                                                /* @if ($hasAbility["extend_dictionaries"])
                                                    +'<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteVoucherModal" data-voucherid="'+data+'" title="Delete the voucher">'+
                                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                            '<i class="fas fa-trash fa-stack-1x"></i>'+
                                                        '</span>'+
                                                    '</a>'
                                                @endif; */
                                    return buttons;
                                },
                                
                                title: 'Actions', 
                            },
                            {
                                data: 'name',
                                title: 'Grammar Rule',
                                className: "text-nowrap",
                            },
                            {
                                data: 'main_rule',
                                title: 'Main rule',
                                render: function ( data, type, row ) {
                                    if(data){
                                        var text = data.name;
                                        return text;
                                    }
                                },
                                defaultContent: ""
                            },
                            {
                                data: 'primary_rule',
                                title: 'Primary'
                            },
                            
                        ],
                        "columnDefs": [
                            {
                                className: 'dtr-control',
                                orderable: false,
                                targets: 0
                            },
                            {
                                "targets": [1],
                                "searchable": false,
                                "sortable":false,
                            },
                            {
                                "targets": [0,1,2,4],
                                "sortable":false,
                            },
                            
                        ],
                        rowGroup: {
                            endRender: null,
                            startRender: function(rows, group) {
                                console.log(group);
                                var collapsed = !!collapsedGroups[group];
                                rows.nodes().each(function(r) {
                                    r.style.display = collapsed ? 'none' : '';
                                });
                                return $('<tr/>')
                                    .append('<td colspan="4">' + group +
                                        ' <span class="toggle-arrow"></span></td>')
                                    .attr('data-name', group)
                                    .toggleClass('collapsed', collapsed);
                            },
                            dataSrc: 'main_rule.name'
                        },
                        buttons: ['excel', 'pdf', 'colvis' ],
                        "initComplete": function() {
                            $(".table-buttons").append(table.buttons().container());
                        },
                        drawCallback: function () {
                            $("#grammar_table thead tr:eq(1) th").each(function( index ){
                                $(this).attr("style",$("#grammar_table thead tr:eq(0)").find("th:eq("+index+")").attr("style"));
                            })
                        }
                    });            
                   // table.rowGroup().dataSrc('sub_rule_to');

                    $('#grammar_table thead tr:eq(1) th').each(function(i) {
                        $(this).css({"text-align":"center", "padding":"12px"});
                        $('input, select', this).on('keyup change clear', function() {
                            if (table.column(i).search() !== this.value) {
                                table
                                    .column(i)
                                    .search(this.value)
                                    .draw();
                            }
                        });
                    });
                    
                    //hide search header row columns on resize
                    table.on( 'responsive-resize', function ( e, datatable, columns ) {
                        var count = columns.reduce( function (a, b, index) {
                        $("#vouchers thead tr:eq(1) th:eq("+index+")").attr("style",$("#grammar_table thead tr:eq(1)").prev().find("th:eq("+index+")").attr("style"));
                        return b === false ? a+1 : a;
                        }, 0 );
                    });

                    //refresh ajax and reset table filters
                    $(document).on("click", "#refresh_table", function () {
                        $('.dataTable thead select').val(null).trigger("change");
                        $('.searchable input').val(null).trigger("change");
                        table.search('').draw();
                        table.columns('').search('').ajax.reload();
                    })
                    //reset table thead search inputs
                    $("#reset_table_search").click(function(){
                        $('.dataTable thead select2').val(null).trigger("change");
                        $('.searchable input').val(null).trigger("change");
                    });

                    // Collapse Groups
                $('#grammar_table tbody tr.dtrg-start').each(function() {
                    var name = $(this).data('name');
                    collapsedGroups[name] = !collapsedGroups[name];
                });
                table.draw(false);

                $('#grammar_table tbody').on('click', 'tr.dtrg-start', function() {
                    var name = $(this).data('name');
                    collapsedGroups[name] = !collapsedGroups[name];
                    table.draw(false);
                });
                
                $('#grammar_table tbody').on('click', 'tr.dtrg-start', function() {
                    var name = $(this).data('name');
                    collapsedGroups[name] = !collapsedGroups[name];
                    table.draw(false);
                });// Collapse Groups
                $('#grammar_table tbody tr.dtrg-start').each(function() {
                    var name = $(this).data('name');
                    collapsedGroups[name] = !collapsedGroups[name];
                });
                table.draw(false);

                $('#grammar_table tbody').on('click', 'tr.dtrg-start', function() {
                    var name = $(this).data('name');
                    collapsedGroups[name] = !collapsedGroups[name];
                    table.draw(false);
                });
                //{{--############################# </tables_options> #############################--}}

                //{{--############################# <primary_grammar_rules> #############################--}}
                    //hide the main rules select and remove required
                    $("#main_rule_select_section").hide();
                    $("#primary_rules").prop("required", false);

                    $("input[name='primary']").on("change", function(){
                        if($(this).val() == 0){
                            $("#main_rule_select_section").show();
                            $("#primary_rules").prop("required", true);
                        }else{
                            $("#main_rule_select_section").hide();
                            $("#primary_rules").prop("required", false);
                        }
                    })
                    //{{-- initialize the select2 --}}
                    $('#primary_rules').select2({
                        theme: 'bootstrap4',
                        minimumInputLength: 1,
                        ajax: {
                            url: function(params) {
                                return '{{route("get.primary.grammar.ajax", ["dictionary" => $dictionary])}}/' + params.term;
                            },
                            type: "post",
                            data: {
                                "_token": "{{ csrf_token() }}"
                            },
                            processResults: function(response) {
                                return {
                                    results: response
                                }
                            },
                            delay: 250
                        },
                        dropdownParent: "#addAndEditModal",
                    });
                //{{--############################# </primary_grammar_rules> #############################--}}
 





                @if($hasAbility["extend_dictionaries"])
                //{{--############################# <submit_voucher_data> #############################--}}
                    $("#addAndEditForm").submit(function(e){
                        e.preventDefault();
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        var formData = new FormData(this);
                        /* {{--change the text of the submit button--}} */
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        //{{--submit voucher data--}}
                        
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
                                        $("#closeAddAndEditModal").click();
                                        $('#grammar_table').DataTable().ajax.reload(null, false);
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
                                toastr.error("Failed to create the grammar rule.");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    });

                    $('#addAndEditModal').on('show.bs.modal', function(event) {
                        var button  = $(event.relatedTarget) // Button that triggered the modal
                        var process = button.data('process') // Extract info from data-* attributes
                        var row =   table.row( button.closest("tr") );
                        var row_data =   row.data();
                        // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
                        // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
                        var modal = $(this)
                        
                        if (process == "new"){
                            $("#rule_name").val("");
                            $("#AddAndEditModalLabel").html("Add a new rule");
                            
                            $("#primary_rules").val(null).trigger("change");
                            $("#addAndEditForm").attr("action", "{{route('store.grammar', ['dictionary'=> $dictionary->id])}}");
                            $("#addAndEditForm").find('input[name="_method"]').val("POST");
                            $("#AddAndEditModalSubmitBtn").html("Create");
                        }else if(process == "edit"){
                            $("#rule_name").val(row_data["name"]);
                            $("#AddAndEditModalLabel").html("Update a rule");
                            if(row_data["primary_rule"] == 1){
                                $("#primary_rule_1").prop("checked", true).trigger("change");
                            }else{
                                $("#primary_rule_0").prop("checked", true).trigger("change");
                                $("#primary_rules").html("<option value= '" + row_data["main_rule"]['id'] + "' selected>" + row_data["main_rule"]['name'] + "</option>")
                                $("#primary_rules").trigger("change");
                            }
                            $("#addAndEditForm").attr("action", "{{route('update.grammar', ['dictionary'=> $dictionary->id])}}/" + row_data["id"]);
                            $("#addAndEditForm").find('input[name="_method"]').val("Patch");
                            $("#AddAndEditModalSubmitBtn").html("Update");

                        }
                        
                        
                        
                    })
                //{{--############################# </submit_voucher_data> #############################--}}
                @endif
            });

            @if ($hasAbility['extend_dictionaries'])
            //{{--############################# <delete_voucher> #############################--}}
                $('#deleteVoucherModal').on('show.bs.modal', function(event) {
                                var button = $(event.relatedTarget) // Button that triggered the modal
                    var voucher_id = button.data('voucherid') // Extract info from data-* attributes
                    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
                    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
                    var modal = $(this)
                    modal.find('.modal-footer #voucher_id').val(voucher_id)
                    modal.find('form').attr('action', '/admincp/vouchers/' + voucher_id)
                })

                function delete_voucher() {
                    $('button[type=submit], input[type=submit]').prop('disabled', true);
                    $('button[type=submit], input[type=submit]').html(
                        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
                        );

                    $.ajax({
                        url: "/admincp/vouchers/" + $("#voucher_id").val(),
                        type: 'post',
                        data: {
                            '_token': '{{ csrf_token() }}',
                            '_method': 'DELETE'
                        },
                        success: function(response) {
                            var rowID = $("#voucher_id").val()
                            for (var key in response) {
                                if (key == "success") {
                                    $("#close_modal").click();
                                    $('#vouchers').DataTable().ajax.reload(null, false);
                                    toastr.success(response[key]);
                                } else {
                                    toastr.error(response[key]);
                                }
                            }
                        },
                        error: function() {
                            toastr.error(response[key]);
                        }
                    });
                }
            //{{--############################# </delete_voucher> #############################--}}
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
