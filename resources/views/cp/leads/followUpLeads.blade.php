@extends('layouts.admin-master', ['datatable' => true, 'bs_switch' => true])
@section('css')
    <style>
        .actionsIcons {
            width: 70px !important;
            max-width: 70px !important;
            padding: 5px !important;
        }

        .fa-stack {
            margin: 2px -3px;

        }

        .fa-stack .fas.fa-stack-1x {
            color: #363636;
        }

        .fa-stack .fas.fa-circle {
            color: rgb(148, 165, 182);
        }

        .fa-stack:hover .fas.fa-circle {
            color: lightslategray;
        }

        .fa-stack:hover .fas.fa-stack-1x {
            color: white;
        }

        td {
            text-align: center;
        }
    </style>
@endsection

@section('page-header')
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto"><a href="{{ route('view.leads') }}">Leads</a></h4><span
                    class="text-muted mt-1 tx-13 mx-2 mb-0">/ {{ $lead->fullname }} / Info</span>
            </div>
        </div>
        <div class="d-flex my-xl-auto right-content">
            @if ($hasAbility['follow_up_leads'] or $hasAbility['edit_leads'])
                @if ($lead->state == 'Active')
                    <div class="pr-1 mb-3 mb-xl-0">
                        <button type="submit" data-toggle="modal" data-target="#deadModal"
                            class="btn btn-danger btn-icon mr-2"><i class="fas fa-skull-crossbones"></i></button>
                    </div>
                @endif
            @endif
            @if ($hasAbility['follow_up_leads'] or $hasAbility['edit_leads'])
                @if (in_array($lead->state, ['Active', 'Dead', 'Done']))
                    <div class="pr-1 mb-3 mb-xl-0">
                        <button type="submit" data-toggle="modal" data-target="#archiveModal"
                            class="btn btn-secondary btn-icon mr-2"><i class="fas fa-archive"></i></button>
                    </div>
                @endif
            @endif
            <div class="pr-1 mb-3 mb-xl-0">
                <button type="button" id="refresh_table" class="btn btn-warning  btn-icon mr-2"><i
                        class="mdi mdi-refresh"></i></button>
            </div>
            @if (in_array($lead->state, ['Done', 'Dead']))
                @if ($hasAbility['edit_leads'])
                    <div class="mb-3 mb-xl-0">
                        <button data-toggle="modal" data-target="#addActivityModal" data-process="new"
                            class="btn btn-info"><i class="fas fa-plus"></i> Add Activity</button>
                    </div>
                @endif
            @else
                @if ($hasAbility['follow_up_leads'] or $hasAbility['edit_leads'])
                    <div class="mb-3 mb-xl-0">
                        <button data-toggle="modal" data-target="#addActivityModal" data-process="new"
                            class="btn btn-info"><i class="fas fa-plus"></i> Add Activity</button>
                    </div>
                @endif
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
                        <h3>Lead Information</h3>
                        <div class="row">
                            <div class="col-12 col-sm-4">
                                <div class="form-group">
                                    <label>Lead Name</label>
                                    <input class="form-control" value="{{ $lead->fullname }}" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12 col-sm-3">
                                <div class="form-group">
                                    <label>Phone</label>
                                    <input class="form-control" value="{{ $lead->phone1 }}" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12 col-sm-3">
                                <div class="form-group">
                                    <label>Phone2</label>
                                    <input class="form-control" value="{{ $lead->phone2 }}" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12 col-sm-2">
                                <div class="form-group">
                                    <label>Archived</label>
                                    @if ($lead->archived == 1)
                                        <input class="form-control" value="YES" readonly disabled>
                                    @else
                                        <input class="form-control" value="NO" readonly disabled>
                                    @endif
                                </div>
                            </div>
                            <div class="col-12 col-sm-3">
                                <div class="form-group">
                                    <label>University</label>
                                    <input class="form-control" value="{{ $lead->university }}" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12 col-sm-3">
                                <div class="form-group">
                                    <label>Faculty</label>
                                    <input class="form-control" value="{{ $lead->faculty }}" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12 col-sm-3">
                                <div class="form-group">
                                    <label>State</label>
                                    <input class="form-control" value="{{ $lead->state }}" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12 col-sm-3">
                                <div class="form-group">
                                    <label>Courses Of Interest</label>
                                    <input class="form-control"
                                        value="{{ implode(' - ', $lead->courses->pluck('name')->toArray()) ?? 'unknown' }}"
                                        readonly disabled>
                                </div>
                            </div>
                        </div>

                        @if ($hasAbility['view_leads_history'])
                            <div class="row">
                                <div class="col-12 table-column">
                                    <div class="table-responsive">
                                        <table id="follow_up_table" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Communication Type</th>
                                                    <th class="searchable">Activity Type</th>
                                                    <th class="searchable">Notes</th>
                                                    <th class="searchable">Creator</th>
                                                    <th class="searchable">Created At</th>
                                                </tr>
                                                <tr>
                                                    <form autocomplete="off">
                                                        <th class="searchable"><input class="form-control"
                                                                placeholder="Search Level" type="text"></th>
                                                        <th class="searchable"><input class="form-control"
                                                                placeholder="Search Note" type="text"></th>
                                                        <th class="searchable"><input class="form-control"
                                                                placeholder="Search Created By" type="text"></th>
                                                        <th class="searchable"><input class="form-control"
                                                                placeholder="Search Updated By" type="text"></th>
                                                        <th class="searchable"><input class="form-control"
                                                                placeholder="Search Updated On" type="text"></th>
                                                    </form>
                                                </tr>

                                            </thead>
                                            <tbody>

                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th>Communication Type</th>
                                                    <th class="searchable">Activity Type</th>
                                                    <th class="searchable">Notes</th>
                                                    <th class="searchable">Creator</th>
                                                    <th class="searchable">Created At</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
            @if (in_array($lead->state, ['Done', 'Dead']))
                @if ($hasAbility['edit_leads'])
                    <div class="modal fade" id="addActivityModal" tabindex="-1" role="dialog" aria-hidden="true">
                        <form id="follow_up_form" action="#" method="post">
                            @csrf
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="FollowUpModalLabel">Follow Up</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="form-group row">
                                                <label for="" class="col-md-3">Communication Type</label>
                                                <div class="col-md-9">
                                                    <select name="communication_type" class="form-control" required>
                                                        <option value="phone_call">Phone Call</option>
                                                        <option value="email">Email</option>
                                                        <option value="facebook">Facebook</option>
                                                        <option value="whastapp">WhatsApp</option>
                                                        <option value="other">Other</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="" class="col-md-3">Activity</label>
                                                <div class="col-md-9">
                                                    <select name="activity_type" class="form-control" required>
                                                        <option value="first_contact">First Contact</option>
                                                        <option value="follow_up">Follow Up</option>
                                                        <option value="other">Other</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="" class="col-md-3">Notes</label>
                                                <div class="col-md-9">
                                                    <textarea name="notes" cols="30" rows="10" class="form-control" placeholder="Enter in your notes"
                                                        required></textarea>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button id="closeFollowUpModal" type="button" class="btn btn-secondary"
                                            data-dismiss="modal">Cancel</button>
                                        <button id="FollowUpSubmitBtn" type="submit" class="btn btn-primary"
                                            onclick="">Add</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif
            @else
                @if ($hasAbility['follow_up_leads'])
                    <div class="modal fade" id="addActivityModal" tabindex="-1" role="dialog" aria-hidden="true">
                        <form id="follow_up_form" action="#" method="post">
                            @csrf
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="FollowUpModalLabel">Follow Up</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="form-group row">
                                                <label for="" class="col-md-3">Communication Type</label>
                                                <div class="col-md-9">
                                                    <select name="communication_type" class="form-control" required>
                                                        <option value="phone_call">Phone Call</option>
                                                        <option value="email">Email</option>
                                                        <option value="facebook">Facebook</option>
                                                        <option value="whastapp">WhatsApp</option>
                                                        <option value="other">Other</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="" class="col-md-3">Activity</label>
                                                <div class="col-md-9">
                                                    <select name="activity_type" class="form-control" required>
                                                        <option value="first_contact">First Contact</option>
                                                        <option value="follow_up">Follow Up</option>
                                                        <option value="other">Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-md-3">
                                                    <label for="lead_answered">Lead Answered?</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input id="lead_answered" name="lead_answered" type="checkbox"
                                                        data-bootstrap-switch data-off-color="danger"
                                                        data-on-color="success" data-on-text="Yes" data-off-text="No"
                                                        checked>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="" class="col-md-3">Notes</label>
                                                <div class="col-md-9">
                                                    <textarea name="notes" cols="30" rows="10" class="form-control" placeholder="Enter in your notes"
                                                        required></textarea>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button id="closeFollowUpModal" type="button" class="btn btn-secondary"
                                            data-dismiss="modal">Cancel</button>
                                        <button id="FollowUpSubmitBtn" type="submit" class="btn btn-primary"
                                            onclick="">Add</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif
            @endif
            @if ($hasAbility['follow_up_leads'])
                <div class="modal fade" id="deadModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <form method="POST" action="{{ route('change.lead.to.dead', ['lead' => $lead->id]) }}">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Change to Dead</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <span style="font-size: 25px;">Are you sure you want to change the lead's state to
                                        dead?</span><br>
                                </div>
                                <div class="modal-footer">
                                    <button id="closeDeleteModal" type="button" class="btn btn-secondary"
                                        data-dismiss="modal">Cancel</button>
                                    @method('POST')
                                    @csrf
                                    <button type="submit" class="btn btn-danger">Change</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal fade" id="archiveModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <form method="POST" action="{{ route('switch.lead.archive', ['lead' => $lead->id]) }}">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Add to Archive</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <span style="font-size: 25px;">Are you sure you want to switch this lead's archive
                                        states?</span><br>
                                </div>
                                <div class="modal-footer">
                                    <button id="closeDeleteModal" type="button" class="btn btn-secondary"
                                        data-dismiss="modal">Cancel</button>
                                    @method('POST')
                                    @csrf
                                    <button type="submit" class="btn btn-primary">Change</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div><!-- /.content-container -->
    <!-- /.content -->
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            @if ($hasAbility['view_leads_history'])
                //{{-- ############################# <tables_options> ############################# --}}
                // {{-- follow-up table --}}
                var table = $('#follow_up_table').DataTable({
                    orderCellsTop: true,
                    "processing": true,
                    "lengthMenu": [
                        [10, 20, 50, 100, -1],
                        ["10", "20", "50", "100", "All"]
                    ],
                    fixedHeader: true,
                    "searching": true,
                    "order": [
                        [1, "asc"]
                    ],
                    autoWidth: false,
                    ajax: {
                        url: "{{ route('lead.follow.up.report.ajax', ['lead' => $lead->id]) }}",
                        dataSrc: "",
                        type: "POST",
                        data: {
                            "_token": "{{ csrf_token() }}"
                        }
                    },
                    "columns": [{
                            data: 'communication_type',
                            title: 'Communication Type',
                            class: 'text-nowrap'
                        },
                        {
                            data: 'type',
                            title: 'Activity',
                            class: 'text-nowrap'
                        },
                        {
                            data: 'notes',
                            title: 'Notes',
                        },
                        {
                            data: 'creator.fullname',
                            title: 'Employee',
                            class: 'text-nowrap'
                        },
                        {
                            data: 'created_at',
                            title: 'Created At',
                            class: 'text-nowrap'
                        },
                    ]
                });
                $('#follow_up_table thead tr:eq(1) th').each(function(i) {
                    $(this).css({
                        "text-align": "center",
                        "padding": "12px"
                    });

                    $('input, select', this).on('keyup change', function() {
                        if (table.column(i).search() !== this.value) {
                            table
                                .column(i)
                                .search(this.value)
                                .draw();
                        }
                    });
                });
                //hide search header row columns on resize
                table.on('responsive-resize', function(e, datatable, columns) {
                    var count = columns.reduce(function(a, b, index) {
                        $("#follow_up_table thead tr:eq(1) th:eq(" + index + ")").attr("style", $(
                            "#follow_up_table thead tr:eq(1)").prev().find("th:eq(" +
                            index + ")").attr("style"));
                        return b === false ? a + 1 : a;
                    }, 0);
                });

                $(document).on("click", "#refresh_table", function() {
                    $('.dataTable thead select').val(null).trigger("change");
                    $('.searchable input').val(null).trigger("change");
                    table.search('').draw();
                    table.columns('').search('').ajax.reload();
                })

                //{{-- ############################# </tables_options> ############################# --}}
            @endif

            @if ($hasAbility['follow_up_leads'])
                //{{-- ############################# <follow_up> ################################## --}}

                //{{-- clear the form data on modal show --}}
                $('#addActivityModal').on('show.bs.modal', function(event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var modal = $(this);
                    modal.find('form').trigger('reset');
                })

                //{{-- Submit activity data --}}
                $("#follow_up_form").submit(function(e) {
                    e.preventDefault();

                    var submitButton = $(this).find('button[type=submit], input[type=submit]');
                    var formData = new FormData(this);
                    // {{-- change the text of the submit button --}}
                    submitButton.prop('disabled', true);
                    var buttonText = submitButton.text();
                    submitButton.html(
                        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
                        );
                    $(this).attr("action",
                        "{{ route('add.lead.follow.up.activity', ['lead' => $lead->id]) }}");
                    //{{-- submit postpone data --}}
                    $.ajax({
                        url: "{{ route('add.lead.follow.up.activity', ['lead' => $lead->id]) }}",
                        type: "post",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(Messages) {
                            for (var key in Messages) {
                                if (key == "success") { //{{-- if there is no error --}}
                                    toastr.success(Messages[key]);
                                    submitButton.prop('disabled', false);
                                    submitButton.html(buttonText);
                                    $("#closeFollowUpModal").click();
                                    $('#follow_up_table').DataTable().ajax.reload(null, false);
                                } else if (key == "error") { //{{-- if there is a handeled error --}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop('disabled', false);
                                    submitButton.html(buttonText);
                                } else if (key != "success" && key !=
                                    "error") { //{{-- if there is another validation error or an unhandeled one --}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop('disabled', false);
                                    submitButton.html(buttonText);
                                }
                            }
                        },
                        error: function(Messages) {
                            toastr.error("Process Failed!");
                            submitButton.prop('disabled', false);
                            submitButton.html(buttonText);
                        }

                    });
                });

                //{{-- ############################# </follow_up> ################################## --}}
            @endif
        });
    </script>
@endsection
{{-- @section('body-classes',
    'dark-mode => this is to activate dark mode
layout-navbar-fixed => this is to make the upper navbar fixed
sidebar-mini-xs => this is to prevent the sidebar from hiding on small screens
') --}}
{{--
<!-- sidebar options -->
@section('sidebar-classes',
    '
nav-child-indent => this puts indentation to a child <li> in the sidebar, however,
    if collapse is enebled so this is useless as it gets reset every collapse.
    nav-flat => These two classes make different background-colors to the children
<li></li>
nav-legacy
')
<!-- /.sidebar options -->
--}}
