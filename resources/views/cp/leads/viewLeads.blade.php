@extends('layouts.admin-master', ['datatable' => true])
@section('css')
    <style>
        .actionsIcons {
            width: 70px !important;
            max-width: 70px !important;
            padding: 5px !important;
        }

        .sales-employee-not-set {
            background-color: #d3e8b3 !important;
        }
    </style>
@endsection
@section('page-header')
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Leads</h4><span class="text-muted mt-1 tx-13 mx-2 mb-0">/
                    Listing</span>
            </div>
        </div>
        <div class="d-flex my-xl-auto right-content">

            <div class="pr-1 mb-3 mb-xl-0">
                <button type="button" id="refresh_table" class="btn btn-warning  btn-icon mr-2"><i
                        class="mdi mdi-refresh"></i></button>
            </div>
            @if ($hasAbility['follow_up_leads'] or $hasAbility['edit_leads'])
                <div class="pr-1 mb-3 mb-xl-0">
                    <button id="deadBtn" type="button" class="btn btn-danger btn-icon mr-2"><i
                            class="fas fa-skull-crossbones"></i></button>
                </div>
            @endif
            @if ($hasAbility['add_leads'])
                <div class="pr-1 mb-3 mb-xl-0">
                    <button data-toggle="modal" data-target="#addAndEditModal" data-process="new" class="btn btn-info"><i
                            class="fas fa-plus"></i> New lead</button>
                </div>
                <div class="mb-3 mb-xl-0">
                    <button id="bulkEditBtn" class="btn btn-warning"><i class="fas fa-edit"></i> Bulk Edit</button>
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
                        <div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input name="rules_filter" id="ongoing_leads_filter" type="radio" required="required"
                                    class="custom-control-input filter"
                                    value="{{ route('view.leads.ajax', ['category' => $category, 'type' => 'ongoing']) }}"
                                    checked>
                                <label for="ongoing_leads_filter" class="custom-control-label">Ongoing</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input name="rules_filter" id="archived_leads_filter" type="radio" required="required"
                                    class="custom-control-input filter"
                                    value="{{ route('view.leads.ajax', ['category' => $category, 'type' => 'archived']) }}">
                                <label for="archived_leads_filter" class="custom-control-label">Archived</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input name="rules_filter" id="all_leads_filter" type="radio" required="required"
                                    class="custom-control-input filter"
                                    value="{{ route('view.leads.ajax', ['category' => $category, 'type' => 'all']) }}">
                                <label for="all_leads_filter" class="custom-control-label">All</label>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="leads" class="table table-bordered table-striped text-center" style="width:100%">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>#</th>
                                        <th style="width: 70px;">Actions</th>
                                        <th class="searchable">Name</th>
                                        <th class="searchable" style="width: 15%">State</th>
                                        <th class="searchable">Phone number</th>
                                        <th class="searchable" style="width: 15%">Course</th>
                                        <th class="searchable">Sales Employee</th>
                                        <th class="searchable">Created At</th>
                                        <th class="searchable">Done At</th>
                                        <th class="searchable">Last Contacted</th>
                                    </tr>
                                    <tr>
                                        <th></th>
                                        <th></th>
                                        <form autocomplete="off">
                                            <th class="padding-10"><button id="reset_table_search" type="button"
                                                    class="form-control padding-5"><small> Reset</small></button></th>
                                            <th class="searchable padding-10"><input class="form-control"
                                                    placeholder="Search Name" type="text"></th>
                                            <th class="searchable padding-10">
                                                <select class="form-control" id="state_filter">
                                                    <option value="new">New</option>
                                                    <option value="active">Active</option>
                                                    <option value="done">Done</option>
                                                    <option value="dead">Dead</option>
                                                </select>
                                            </th>
                                            <th class="searchable padding-10"><input class="form-control"
                                                    placeholder="Search Phone Number" type="text"></th>
                                            <th class="searchable padding-10">
                                                <select name="courses_search[]" class="form-control"
                                                    id="table_courses_search"></select>
                                            </th>
                                            <th class="searchable padding-10"><input class="form-control"
                                                    placeholder="Search Employee" type="text"></th>
                                            <th class="searchable padding-10"><input class="form-control"
                                                    placeholder="Search Created At" type="text"></th>
                                            <th class="searchable padding-10"><input class="form-control"
                                                    placeholder="Search Done At" type="text"></th>
                                            <th class="searchable padding-10"><input class="form-control"
                                                    placeholder="Search Last Contacted" type="text"></th>
                                        </form>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th></th>
                                        <th>#</th>
                                        <th style="width: 70px;">Actions</th>
                                        <th class="searchable" style="width: 20%">Name</th>
                                        <th class="searchable" style="width: 15%">State</th>
                                        <th class="searchable">Phone number</th>
                                        <th class="searchable">course</th>
                                        <th class="searchable">Sales Employee</th>
                                        <th class="searchable">Created At</th>
                                        <th class="searchable">Done At</th>
                                        <th class="searchable">Last Contacted</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>

        @if ($hasAbility['edit_leads'])
            <div class="modal fade" id="bulkEditModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form id="bulkEditForm" action="{{ route('bulk.update.leads') }}" method="post">
                    @method('PATCH')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="bulkEditForm"></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-6 form-group">
                                            <label for="sales_employee">Sales Employee:</label>
                                            <select name="sales_employee" id="sales_employee_bulk_modal"
                                                class="form-control">

                                            </select>
                                        </div>
                                        <div class="col-6 form-group" id="state_col">
                                            <label for="state">State:</label>
                                            <select name="state" id="state_bulk_modal" class="selectpicker">
                                                <option value="new">New</option>
                                                <option value="active">Active</option>
                                                <option value="done">Done</option>
                                                <option value="dead">Dead</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <input type="hidden" id="leads_ids" name="leads" value="">
                                <button id="closeBulkEditModal" type="button" class="btn btn-secondary"
                                    data-dismiss="modal">Cancel</button>
                                <button id="bulkEditModalSubmitBtn" type="submit" class="btn btn-primary"
                                    onclick="">Update</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        @if ($hasAbility['add_leads'] or $hasAbility['edit_leads'])
            <div class="modal fade" id="addAndEditModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form id="addAndEditForm" action="{{ route('store.lead') }}" method="post">
                    @method('POST')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="AddAndEditModalLabel">Add a new lead</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-6 form-group">
                                            <Label for="first_name">First Name:</Label>
                                            <input name="first_name" id="first_name" type="text" value=""
                                                class="form-control" placeholder="Enter the first name." required
                                                field="required field">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="surname">Surname:</label>
                                            <input name="surname" id="surname" type="text" value=""
                                                class="form-control" placeholder="Enter the surname." required
                                                field="required field">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="sales_employee">Sales Employee:</label>
                                            <select name="sales_employee" id="sales_employee" class="form-control">

                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="course">Courses of Interest:</label>
                                            <select name="courses[]" id="courses" class="form-control" multiple>

                                            </select>
                                        </div>
                                        <div class="col-6 form-group" id="state_col">
                                            <label for="state">State:</label>
                                            <select name="state" id="state" class="selectpicker">
                                                <option value="new">New</option>
                                                <option value="active">Active</option>
                                                <option value="done">Done</option>
                                                <option value="dead">Dead</option>
                                            </select>
                                        </div>
                                        <div class="col-6 form-group" id="state_col">
                                            <label for="category">Category:</label>
                                            <select name="category" id="category" class="selectpicker">
                                                <option value="1">Ads</option>
                                                <option value="2">Non Ads</option>
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="phone1">Phone Number:</label>
                                            <input name="phone1" id="phone1" type="text" class="form-control"
                                                placeholder="Enter the main phone number." required
                                                field="required field">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="phone2">Alternative Phone Number:</label>
                                            <input name="phone2" id="phone2" type="text" class="form-control"
                                                placeholder="Enter an alternative phone number.">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="address">Address:</label>
                                            <input name="address" id="address" type="text" class="form-control"
                                                placeholder="Enter the student's address.">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="university">University:</label>
                                            <input name="university" id="university" type="text" class="form-control"
                                                placeholder="Enter the student's university.">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="faculty">Faculty:</label>
                                            <input name="faculty" id="faculty" type="text" class="form-control"
                                                placeholder="Enter the student's faculty name.">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="national_id">User's National ID:</label>
                                            <input name="national_id" id="national_id" type="text"
                                                class="form-control" placeholder="Enter the student's national ID.">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeAddAndEditModal" type="button" class="btn btn-secondary"
                                    data-dismiss="modal">Cancel</button>
                                <button id="AddAndEditModalSubmitBtn" type="submit" class="btn btn-primary"
                                    onclick="">Create</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif

        @if ($hasAbility['delete_leads'])
            <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <form method="POST">
                    @method('DELETE')
                    @csrf
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Delete</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <span style="font-size: 25px;">Are you sure you want to delete the lead?</span><br>
                                    <small class="text-danger">Be careful! All the follow-ups of the lead will be
                                        deleted.</small><br>
                                    <div class="form-group">
                                        <Label for="password">Confirm your password:</Label>
                                        <input name="password" id="password" type="password" class="form-control" />
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button id="closeDeleteModal" type="button" class="btn btn-secondary"
                                        data-dismiss="modal">Cancel</button>
                                    <input type="hidden" id="delete_lead_id" name="delete_lead_id">
                                    <button id="confirm_deletion" type="button" class="btn btn-danger"
                                        onclick="delete_lead()">Delete</button>
                                </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        @if ($hasAbility['follow_up_leads'])
            <div class="modal fade" id="deadModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form id="change_to_dead" method="POST" action="{{ route('bulk.change.leads.to.dead') }}">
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
                                <button id="closeDeadModal" type="button" class="btn btn-secondary"
                                    data-dismiss="modal">Cancel</button>
                                @method('PATCH')
                                @csrf
                                <input type="hidden" id="leads_ids_dead_modal" name="leads" value="">
                                <button type="submit" class="btn btn-danger">Change</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
    </div><!-- /.container-fluid -->
    <!-- /.content -->
@endsection
@section('js')
    <script>
        $(document).ready(function() {
            $(".filter").click(function() {
                table.ajax.url($(".filter:checked").val()).load();
            })

            $("#state_filter").select2({
                theme: 'bootstrap4',
                placeholder: "Select State",
                allowClear: true,
            });
            //{{-- initialize courses select2 in the new-course modal --}}
            $("#table_courses_search").select2({
                theme: 'bootstrap4',
                placeholder: "Select A Course",
                allowClear: true,
                ajax: {
                    url: function(params) {
                        if (params.term == null) {
                            return '/admincp/courses/ajax/undefined/completed';
                        } else {
                            var term = params.term.trim();
                            if (term == "") {
                                return '/admincp/courses/ajax/undefined/completed';
                            } else {
                                return '/admincp/courses/ajax/' + term + '/completed';
                            }
                        }
                    },
                    type: "get",
                    processResults: function(response) {
                        return {
                            results: response
                        }
                    },
                    delay: 250
                }
            });
            $("#courses").select2({
                theme: 'bootstrap4',
                placeholder: "Select A Course",
                allowClear: true,
                minimumInputLength: 2,
                dropdownParent: "#addAndEditModal",
                ajax: {
                    url: function(params) {
                        if (params.term == null) {
                            return '/admincp/courses/ajax/undefined/completed';
                        } else {
                            var term = params.term.trim();
                            if (term == "") {
                                return '/admincp/courses/ajax/undefined/completed';
                            } else {
                                return '/admincp/courses/ajax/' + term + '/completed';
                            }
                        }
                    },
                    type: "get",
                    processResults: function(response) {
                        return {
                            results: response
                        }
                    },
                    delay: 250
                }
            });
            //{{-- ############################# <SalesMenSelect> ############################# --}}
            $("#sales_employee").select2({
                theme: 'bootstrap4',
                placeholder: "Select An Employee",
                allowClear: true,
                dropdownParent: $("#addAndEditModal"),
                ajax: {
                    url: function(params) {
                        if (params.term == null) {
                            return '/admincp/users/sales-employee-search/undefined';
                        } else {
                            var term = params.term.trim();
                            if (term == "") {
                                return '/admincp/users/sales-employee-search/undefined';
                            } else {
                                return '/admincp/users/sales-employee-search/' + term;
                            }
                        }
                    },
                    type: "post",
                    data: {
                        "_token": "{{ csrf_token() }}"
                    },
                    processResults: function(response) {
                        return {
                            results: JSON.parse(response)
                        }
                    },
                    delay: 250
                }
            });
            $("#sales_employee_bulk_modal").select2({
                theme: 'bootstrap4',
                placeholder: "Select An Employee",
                allowClear: true,
                dropdownParent: $("#bulkEditModal"),
                ajax: {
                    url: function(params) {
                        if (params.term == null) {
                            return '/admincp/users/sales-employee-search/undefined';
                        } else {
                            var term = params.term.trim();
                            if (term == "") {
                                return '/admincp/users/sales-employee-search/undefined';
                            } else {
                                return '/admincp/users/sales-employee-search/' + term;
                            }
                        }
                    },
                    type: "post",
                    data: {
                        "_token": "{{ csrf_token() }}"
                    },
                    processResults: function(response) {
                        return {
                            results: JSON.parse(response)
                        }
                    },
                    delay: 250
                }
            });
            //{{-- ############################# </SalesMenSelect> ############################# --}}

            //{{-- ############################# <tables_options> ############################# --}}
            var table = $('#leads').DataTable({
                orderCellsTop: true,
                "processing": true,
                "lengthMenu": [
                    [10, 20, 50, 100, -1],
                    ["10", "20", "50", "100", "All"]
                ],
                fixedHeader: true,
                select: {
                    style: 'multi'
                },
                "searching": true,
                "order": [
                    [1, "asc"]
                ],
                autoWidth: false,
                "serverSide": true,
                ajax: {
                    url: "{{ route('view.leads.ajax', ['category' => $category]) }}",
                    dataSrc: "data",
                    data: {
                        "_token": "{{ csrf_token() }}"
                    },
                    type: "post"
                },
                responsive: {
                    details: {
                        type: 'column'
                    }
                },
                "createdRow": function(row, data, dataIndex) {
                    $(row).attr('id', "lead_" + data['id']);
                    var fullname = data.sales_first_name + " " + data.sales_surname;
                    if (fullname == "null null") {
                        $(row).addClass("sales-employee-not-set");
                    }
                },
                "columns": [
                    {

                        data: 'id',
                        render: function(data, type, row) {
                            return "";
                        }
                    },
                    {

                        data: 'id',
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        }
                    },
                    {
                        data: 'id',
                        render: function(data, type, row) {
                            var buttons = ''
                            @if ($hasAbility['edit_leads'])
                                +'<a data-leadid="' + data +
                                    '" data-process="edit" data-toggle="modal" data-target="#addAndEditModal" href="javascript:void(0)" title="Edit The Lead">' +
                                    '<span class="fa-stack" style="vertical-align: top;">' +
                                    '<i class="fas fa-circle fa-stack-2x"></i>' +
                                    '<i  class="fas fa-edit fa-stack-1x"></i>' +
                                    '</span>' +
                                    '</a> '
                            @endif
                            @if ($hasAbility['delete_leads'])
                                +
                                '<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-leadid="' +
                                data + '" title="Delete The Lead">' +
                                    '<span class="fa-stack" style="vertical-align: top;">' +
                                    '<i class="fas fa-circle fa-stack-2x"></i>' +
                                    '<i class="fas fa-trash-alt fa-stack-1x"></i>' +
                                    '</span>' +
                                    '</a>'
                            @endif ;
                            return buttons;
                        },

                        title: 'Actions',
                    },
                    {
                        data: 'fullname',
                        title: 'Name',
                        render: function(data, type, row) {
                            @if ($hasAbility['follow_up_leads'] or $hasAbility['view_leads_history'])
                                var name = '' +
                                    '<a href="/admincp/leads/follow-up/' + row['id'] +
                                    '" title="Follow Up">' +
                                    data +
                                    '</a>';
                            @else
                                var name = data;
                            @endif
                            return name;
                        },
                        className: "text-nowrap",
                    },
                    {
                        data: 'state',
                        title: 'State',
                    },
                    {
                        data: 'phone1',
                        title: 'Phone number',
                        render: function(data, type, row) {
                            // Ensure phone number is treated as a string to preserve leading zeros
                            var phoneNumber = row.phone1.toString();
                            const message = "السلام عليكم"
                            // URL-encode the message text
                            let encodedMessage = encodeURIComponent(message);
                            var whatsappLink = '<a target="_blank" href="';
                            // Check if the number starts with 010, 011, 012, or 015
                            if (phoneNumber.startsWith("010") || phoneNumber.startsWith("011") ||
                                phoneNumber.startsWith("012") || phoneNumber.startsWith("015")) {
                                whatsappLink += "https://wa.me/+2" + phoneNumber +
                                    '?text=السلام+عليكم">';
                            } else {
                                whatsappLink += "https://wa.me/" + phoneNumber +
                                    '?text=السلام+عليكم">';
                            }
                            whatsappLink += phoneNumber + '</a>';
                            return whatsappLink;
                        },
                    },
                    {
                        data: 'courses',
                        title: 'Courses Of Interest',
                        render: function(data, type, row) {
                            courses = '<ul class="ul-reset">';
                            for (let i = 0; i < data.length; i++) {
                                const course = data[i];
                                courses = courses + '<li>- ' + course["name"] + '</li>'
                            }
                            courses = courses + '</ul>';

                            return courses;
                        },
                    },
                    {
                        data: 'sales_employee_id',
                        title: 'Sales Employee',
                        render: function(data, type, row) {
                            var fullname = row.sales_first_name + " " + row.sales_surname;
                            if (fullname && fullname != "null null") {
                                return fullname;
                            } else {
                                return "Not Set";
                            }
                        },
                        defaultContent: "Not Set"
                    },
                    {
                        data: 'last_contacted_at',
                        title: 'Last Contacted At'
                    },
                    {
                        data: 'created_at',
                        title: 'Created At'
                    },
                    {
                        data: 'done_date',
                        title: 'Done Date',
                        render: function(data, type, row) {
                            if (row.state == "Done") {
                                return data;
                            }
                            return null;
                        }
                    },
                ],
                "columnDefs": [{
                        className: 'dtr-control',
                        orderable: false,
                        targets: 0
                    },
                    {
                        "targets": [1],
                        "searchable": false,
                        "sortable": true,
                    },
                    {
                        "targets": [5],
                        "sortable": false,
                    },
                ],
                @if (auth()->user()->role->authority == 1)
                    buttons: ['excel', 'pdf', 'colvis'],
                @else
                    buttons: ['colvis'],
                @endif

                "initComplete": function() {
                    $(".table-buttons").append(table.buttons().container());
                    $("#state_filter").val("new").trigger("change");
                },

                drawCallback: function() {

                    $("#leads thead tr:eq(1) th").each(function(index) {
                        $(this).attr("style", $("#leads thead tr:eq(0)").find("th:eq(" + index +
                            ")").attr("style"));
                    })

                }
            });
            $('#leads thead tr:eq(1) th').each(function(i) {
                $(this).css({
                    "text-align": "center",
                    "padding": "12px"
                });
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
            table.on('responsive-resize', function(e, datatable, columns) {
                var count = columns.reduce(function(a, b, index) {
                    $("#leads thead tr:eq(1) th:eq(" + index + ")").attr("style", $(
                        "#leads thead tr:eq(1)").prev().find("th:eq(" + index + ")").attr(
                        "style"));
                    return b === false ? a + 1 : a;
                }, 0);
            });
            $(document).on("click", "#refresh_table", function() {
                $('.dataTable thead select').val(null).trigger("change");
                $('.searchable input').val(null).trigger("change");
                table.search('').draw();
                table.columns('').search('').ajax.reload();
            })
            //reset table thead search inputs
            $("#reset_table_search").click(function() {
                $('.dataTable thead select2').val(null).trigger("change");
                $('.searchable input').val(null).trigger("change");
            });
            //{{-- ############################# </tables_options> ############################# --}}



            @if ($hasAbility['add_leads'] or $hasAbility['edit_leads'])
                //{{-- ############################# <submit_lead_data> ############################# --}}
                $("#addAndEditForm").submit(function(e) {
                    e.preventDefault();
                    var submitButton = $(this).find('button[type=submit], input[type=submit]');
                    var formData = new FormData(this);
                    /* {{-- change the text of the submit button --}} */
                    submitButton.prop('disabled', true);
                    var buttonText = submitButton.text();
                    submitButton.html(
                        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
                    );
                    //{{-- submit user data --}}
                    $.ajax({
                        url: $(this).attr('action'),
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
                                    $("#closeAddAndEditModal").click();
                                    $('#leads').DataTable().ajax.reload(null, false);
                                } else if (key == "error") { //{{-- if there is a handeled error --}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop('disabled', false);
                                    submitButton.html(buttonText);
                                } else { //{{-- if there is another validation error or an unhandeled one --}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop('disabled', false);
                                    submitButton.html(buttonText);
                                }
                            }
                        },
                        error: function(Messages) {
                            toastr.error("Failed to create the user.");
                            submitButton.prop('disabled', false);
                            submitButton.html(buttonText);
                        }

                    });
                });

                $("#bulkEditForm").submit(function(e) {
                    e.preventDefault();
                    var submitButton = $(this).find('button[type=submit], input[type=submit]');
                    var formData = new FormData(this);
                    /* {{-- change the text of the submit button --}} */
                    submitButton.prop('disabled', true);
                    var buttonText = submitButton.text();
                    submitButton.html(
                        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
                    );
                    //{{-- submit user data --}}
                    $.ajax({
                        url: $(this).attr('action'),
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
                                    $("#closeBulkEditModal").click();
                                    $('#leads').DataTable().ajax.reload(null, false);
                                } else if (key == "error") { //{{-- if there is a handeled error --}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop('disabled', false);
                                    submitButton.html(buttonText);
                                } else { //{{-- if there is another validation error or an unhandeled one --}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop('disabled', false);
                                    submitButton.html(buttonText);
                                }
                            }
                        },
                        error: function(Messages) {
                            toastr.error("Failed to create the user.");
                            submitButton.prop('disabled', false);
                            submitButton.html(buttonText);
                        }

                    });
                });

                $('#addAndEditModal').on('show.bs.modal', function(event) {
                    var button = $(event.relatedTarget) // Button that triggered the modal
                    var process = button.data('process') // Extract info from data-* attributes
                    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
                    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
                    var modal = $(this)

                    if (process == "new") {
                        modal.find('form').attr('action', "{{ route('store.lead') }}");
                        modal.find('input[name="_method"]').val('POST');
                        modal.find('form').trigger('reset');
                        $("#state_col").hide();
                        $("#sales_employee").val(null).trigger("change");
                        $("#sales_employee").html("");
                        $("#courses").val(null).trigger("change");
                        $("#courses").html("");
                        $("#AddAndEditModalLabel").html('Add a new lead');
                        $("#AddAndEditModalSubmitBtn").html("Create");
                    } else if (process == "edit") {
                        @if ($hasAbility['edit_leads'])
                            var lead_id = button.data('leadid'); // Extract info from data-* attributes
                            var row = table.row(button.closest("tr"));
                            var row_data = row.data();
                            modal.find('form').attr('action', '/admincp/leads/' + lead_id);
                            modal.find('input[name="_method"]').val('PATCH');
                            $("#state_col").show();
                            $("#state").val(row_data["state"].toLowerCase()).trigger("change");
                            $("#AddAndEditModalLabel").html('Edit a lead');
                            if (row_data['sales_employee']) {
                                $("#sales_employee").append("<option value='" + row_data['sales_employee'][
                                    'id'
                                ] + "'>" + row_data['sales_employee']['fullname'] + "</option>");
                                $("#sales_employee").val(row_data['sales_employee']['id']).trigger(
                                    "change");
                            } else {
                                $("#sales_employee").val(null).trigger("change");
                                $("#sales_employee").html("");
                            }
                            if (row_data['courses']) {
                                $("#courses").html("");
                                for (let i = 0; i < row_data["courses"].length; i++) {
                                    const course = row_data["courses"][i];
                                    $("#courses").append("<option value='" + course['id'] + "' selected>" +
                                        course['name'] + "</option>");
                                }
                                $("#courses").trigger("change");
                            } else {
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

                $('#bulkEditBtn').on('click', function(event) {
                    var selected_leads = table.rows({
                        selected: true
                    }).data().pluck("id").toArray();
                    if (selected_leads.length < 1) {
                        return toastr.warning("No Selected Leads");
                    } else {
                        $('#bulkEditModal').modal('show');
                        $("#leads_ids").val(selected_leads);
                    }
                });


                //{{-- ############################# </submit_lead_data> ############################# --}}
            @endif

            @if ($hasAbility['follow_up_leads'] or $hasAbility['edit_leads'])
                $("#change_to_dead").submit(function(e) {
                    e.preventDefault();
                    var submitButton = $(this).find('button[type=submit], input[type=submit]');
                    var formData = new FormData(this);
                    /* {{-- change the text of the submit button --}} */
                    submitButton.prop('disabled', true);
                    var buttonText = submitButton.text();
                    submitButton.html(
                        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
                    );
                    //{{-- submit user data --}}
                    $.ajax({
                        url: $(this).attr('action'),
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
                                    $("#closeDeadModal").click();
                                    $('#leads').DataTable().ajax.reload(null, false);
                                } else if (key == "error") { //{{-- if there is a handeled error --}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop('disabled', false);
                                    submitButton.html(buttonText);
                                } else { //{{-- if there is another validation error or an unhandeled one --}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop('disabled', false);
                                    submitButton.html(buttonText);
                                }
                            }
                        },
                        error: function(Messages) {
                            toastr.error("Failed to create the user.");
                            submitButton.prop('disabled', false);
                            submitButton.html(buttonText);
                        }

                    });
                });
                $('#deadBtn').on('click', function(event) {
                    var selected_leads = table.rows({
                        selected: true
                    }).data().pluck("id").toArray();
                    if (selected_leads.length < 1) {
                        return toastr.warning("No Selected Leads");
                    } else {
                        $('#deadModal').modal('show');
                        $("#leads_ids_dead_modal").val(selected_leads);
                    }
                })
            @endif

        });

        $('#deleteModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var lead_id = button.data('leadid'); // Extract info from data-* attributes
            // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
            // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
            var modal = $(this);
            $("#password").val('');
            modal.find('.modal-footer #delete_lead_id').val(lead_id);
            modal.find('form').attr('action', '/admincp/leads/' + lead_id);
        })

        function delete_lead() {
            var submitButton = $("#confirm_deletion");
            submitButton.prop('disabled', true);
            var buttonText = submitButton.text();
            submitButton.html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
            );

            $.ajax({
                url: "/admincp/leads/" + $("#delete_lead_id").val(),
                type: 'post',
                data: {
                    '_token': '{{ csrf_token() }}',
                    '_method': 'DELETE',
                    'password': $("#password").val()
                },
                success: function(Messages) {
                    for (var key in Messages) {
                        console.log(Messages);

                        if (key == "success") { //{{-- if there is no error --}}
                            toastr.success(Messages[key]);
                            submitButton.prop('disabled', false);
                            submitButton.html(buttonText);
                            $("#closeDeleteModal").click();
                            $('#leads').DataTable().ajax.reload(null, false);
                        } else if (key == "error") { //{{-- if there is a handeled error --}}
                            toastr.error(Messages[key]);
                            submitButton.prop('disabled', false);
                            submitButton.html(buttonText);
                        } else if (key != "success" && key != "error" && key !=
                            "data") { //{{-- if there is another validation error or an unhandeled one --}}
                            toastr.error(Messages[key]);
                            submitButton.prop('disabled', false);
                            submitButton.html(buttonText);
                        }
                    }
                },
                error: function(Messages) {
                    toastr.error(Messages[key]);
                    submitButton.prop('disabled', false);
                    submitButton.html(buttonText);
                }
            });
        }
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
