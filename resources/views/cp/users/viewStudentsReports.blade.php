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
            <h4 class="content-title mb-0 my-auto">Students</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Reports</span>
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
                    <div class="card-body table-responsive">
                        <h3>Get Student</h3>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Search by student's name or phone number</label>
                                    <select id="students_search" class="form-control">
                                        @if ($user)
                                            <option value="{{$user->id}}">{{$user->fullName}}</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-6"></div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Student Name</label>
                                    @if ($user)
                                        <input id="student_name" class="form-control" value="{{$user->fullName}}" readonly>
                                    @else
                                        <input id="student_name" class="form-control" value="" readonly>
                                    @endif
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Application ID</label>
                                    {{--Not to Print user _id if he is a lead, just to make him noticable to the employees--}}
                                    @if ($user)
                                        <input id="student_id" class="form-control" value="{{$user->id}}" readonly>
                                    @else
                                        <input id="student_id" class="form-control" value="" readonly>
                                    @endif
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Student Phone Number</label>
                                    @if ($user)
                                        <input id="student_phone" class="form-control" value="{{$user->phone1}}" readonly>
                                    @else
                                        <input id="student_phone" class="form-control" value="" readonly> 
                                    @endif
                                </div>
                            </div>
                            
                        </div>
                        <form class="reports-details">
                            <div class="row">
                                <div class="col-2">
                                    Choose A Report
                                </div>
                                <div class="col-2">
                                    <div  class="form-group">
                                        <input type="radio" id="history" name="report" class="report-btn" data-report="notes"> 
                                        <label for="history">Student History</label>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="form-group">
                                        <input type="radio" id="attendance" name="report" class="report-btn" data-report="attendance"> 
                                        <label for="attendance">Student Attendance</label>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div  class="form-group">
                                        <input type="radio" id="payment" name="report" class="report-btn" data-report="payments"> 
                                        <label for="payment">Student Payment</label>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div  class="form-group">
                                        <input type="radio" id="books" name="report" class="report-btn" data-report="books"> 
                                        <label for="books">Student Books</label>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div  class="form-group">
                                        <input type="radio" id="courses" name="report" class="report-btn" data-report="courses"> 
                                        <label for="courses">Courses</label>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div  class="form-group">
                                        <input type="radio" id="follow_ups" name="report" class="report-btn" data-report="follow_up"> 
                                        <label for="follow_ups">Follow Ups</label>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div  class="form-group">
                                        <input type="radio" id="paid_exams" name="report" class="report-btn" data-report="paid_exams"> 
                                        <label for="paid_exams">Paid Exams</label>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row reports-details">
                            <div class="col-12 table-column" id="follow_ups_table_column">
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
                                                    <th class="searchable"><input class="form-control" placeholder="Search Level" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Note" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Created By" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Updated By" type="text" ></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Updated On" type="text" ></th>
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
                            <div class="col-12 table-column" id="notes_table_column">
                                <div class="table-responsive">
                                    <table id="notes_table" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Actions</th>
                                                <th class="searchable">Course</th>
                                                <th class="searchable">Group (ID)</th>
                                                <th class="searchable">Level</th>
                                                <th class="searchable">Note</th>
                                                <th class="searchable">Created By</th>
                                                <th class="searchable">Updated By</th>
                                                <th class="searchable">Created On</th>
                                                <th class="searchable">Updated On</th>
                                            </tr>
                                            <tr>
                                                <form autocomplete="off">
                                                    <th><button id="reset_notes_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Course" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Group" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Level" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Note" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Created By" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Updated By" type="text" ></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Updated On" type="text" ></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Updated On" type="text" ></th>
                                                </form>
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
        
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>Actions</th>
                                                <th class="searchable">Course</th>
                                                <th class="searchable">Group (ID)</th>
                                                <th class="searchable">Level</th>
                                                <th class="searchable">Note</th>
                                                <th class="searchable">Created By</th>
                                                <th class="searchable">Updated By</th>
                                                <th class="searchable">Created On</th>
                                                <th class="searchable">Updated On</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="col-12 table-column" id="payments_table_column">
                                <div>
                                    <button class="btn btn-warning" id="bulk_print"> Print Selected Receipts</button>
                                </div>
                                <div class="table-responsive">
                                    <table id="payments_table" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Actions</th>
                                                <th class="searchable">Title</th>
                                                <th class="searchable">Course</th>
                                                <th class="searchable">Cost</th>
                                                <th class="searchable">Paid</th>
                                                <th class="searchable">Voucher</th>
                                                <th class="searchable">Remaining</th>
                                                <th class="searchable">Created By</th>
                                                <th class="searchable">Updated By</th>
                                                <th class="searchable">Created On</th>
                                                <th class="searchable">Updated On</th>
                                            </tr>
                                            <tr>
                                                <form autocomplete="off">
                                                    <th><button id="reset_payment_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Course" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Course" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Paid" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Voucher" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Remaining" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Created By" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Updated By" type="text" ></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Updated On" type="text" ></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Updated On" type="text" ></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Updated On" type="text" ></th>
                                                </form>
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
        
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th></th>
                                                <th class="searchable"></th>
                                                <th class="searchable"></th>
                                                <th class="searchable" id="total_cost"></th>
                                                <th class="searchable" id="total_paid"></th>
                                                <th class="searchable" id="total_voucher"></th>
                                                <th class="searchable" id="total_remaining"></th>
                                                <th class="searchable"></th>
                                                <th class="searchable"></th>
                                                <th class="searchable"></th>
                                                <th class="searchable"></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <iframe id="print_receipt" src="#" class="d-none"></iframe>
                            </div>
                            <div class="col-12 table-column" id="attendance_table_column">
                                <div class="table-responsive">
                                    <table id="attendance_table" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th class="searchable">ID</th>
                                                <th class="searchable">Course</th>
                                                <th class="searchable">Group</th>
                                                <th class="searchable">Level</th>
                                                <th class="searchable">Session</th>
                                                <th class="searchable">State</th>
                                                <th class="searchable">Notes</th>
                                                <th class="searchable">Created By</th>
                                                <th class="searchable">Updated By</th>
                                                <th class="searchable">Created On</th>
                                                <th class="searchable">Updated On</th>
                                            </tr>
                                            <tr>
                                                <form autocomplete="off">
                                                    <th class="searchable"><input class="form-control" type="reset" value="Reset"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Course" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Group" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Level" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Session" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search State" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Notes" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Created By" type="text" ></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Updated By" type="text" ></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Created On" type="text" ></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Updated On" type="text" ></th>
                                                </form>
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
        
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th class="searchable">ID</th>
                                                <th class="searchable">Course</th>
                                                <th class="searchable">Group</th>
                                                <th class="searchable">Level</th>
                                                <th class="searchable">Session</th>
                                                <th class="searchable">State</th>
                                                <th class="searchable">Notes</th>
                                                <th class="searchable">Created By</th>
                                                <th class="searchable">Updated By</th>
                                                <th class="searchable">Created On</th>
                                                <th class="searchable">Updated On</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="col-12 table-column" id="books_table_column">
                                <div class="table-responsive">
                                    <table id="books_table" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Book ID</th>
                                                <th class="searchable">Book</th>
                                                <th class="searchable">Course</th>
                                                <th class="searchable">Issued</th>
                                                <th class="searchable">Created By</th>
                                                <th class="searchable">Updated By</th>
                                                <th class="searchable">Created On</th>
                                                <th class="searchable">Updated On</th>
                                            </tr>
                                            <tr>
                                                <form autocomplete="off">
                                                    <th><button id="reset_books_table_search" type="reset" class="form-control padding-5"><small> Reset</small></button></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Book" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Course" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Issued" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Created By" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Updated By" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Created On" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Updated On" type="text" ></th>
                                                </form>
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
        
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>Book ID</th>
                                                <th class="searchable">Book</th>
                                                <th class="searchable">Course</th>
                                                <th class="searchable">Issued</th>
                                                <th class="searchable">Created By</th>
                                                <th class="searchable">Updated By</th>
                                                <th class="searchable">Created On</th>
                                                <th class="searchable">Updated On</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="col-12 table-column" id="courses_table_column">
                                <div class="table-responsive">
                                    <table id="courses_table" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th class="searchable">Actions</th>
                                                <th class="searchable">Course</th>
                                                <th class="searchable">Group</th>
                                                <th class="searchable">Level</th>
                                                <th class="searchable">Max Level</th>
                                                <th class="searchable">State</th>
                                            </tr>
                                            <tr>
                                                <form autocomplete="off">
                                                    <th  class="padding-10"><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Course" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Group" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Level" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Max Level" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search State" type="text"></th>
                                                </form>
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
        
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th class="searchable">Actions</th>
                                                <th class="searchable">Course</th>
                                                <th class="searchable">Group</th>
                                                <th class="searchable">Level</th>
                                                <th class="searchable">Max Level</th>
                                                <th class="searchable">State</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="col-12 table-column" id="exams_table_column">
                                <div class="table-responsive">
                                    <table id="exams_table" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th class="searchable">Actions</th>
                                                <th class="searchable">Name</th>
                                                <th class="searchable">Course</th>
                                                <th class="searchable">Quiz Score</th>
                                                <th class="searchable">Addon Marks</th>
                                                <th class="searchable">Total</th>
                                            </tr>
                                            <tr>
                                                <form autocomplete="off">
                                                    <th  class="padding-10"><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Name" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Course" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Quiz Score" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Addon Marks" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Total" type="text"></th>
                                                </form>
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
        
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th class="searchable">Actions</th>
                                                <th class="searchable">Name</th>
                                                <th class="searchable">Course</th>
                                                <th class="searchable">Quiz Score</th>
                                                <th class="searchable">Addon Marks</th>
                                                <th class="searchable">Total</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>
        
        @if($hasAbility['issue_books'])
            <div class="modal fade" id="issueBookMadal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="books_form" action="#" method="post">
                    @csrf
                    @method("patch")
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="BooksModalLabel">Issue A Book</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <p>Are you sure you want to issue this book?</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeBookModal" type="button" class="btn btn-danger" data-dismiss="modal">No</button>
                                <button id="BooksSubmitBtn" type="submit" class="btn btn-primary" onclick="">Yes</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        @if($hasAbility['edit_students_marks'])
            <!-- Small modal -->
            <div id="addon_marks_modal" class="modal fade addon-marks-modal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content padding-5">
                        <form id="addon_marks_form" action="#">
                            @method("PATCH")
                            @csrf
                            <div class="form-group">
                                <label class="label" for="addon_mark_input">Addon Mark (max: <span
                                        id="max_quiz_addon_marks"></span>)</label>
                                <input type="number" id="addon_mark_input" name="addon_marks" min="0"
                                    placeholder="Write the mark" class="form-control">
                            </div>
                            <div class="text-right">
                                <button type="submit" class="btn btn-primary margin-top-5">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        
            <div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="confirmationModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="confirmationModalLabel">Confirm</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            
                        </div>
                        <div class="modal-footer">
                            <button id="close_confirmation_modal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <form method="POST" id="confirmationForm">
                                @method('PATCH')
                                @csrf
                                <button id="confirmBtn" type="submit" class="btn btn-danger">Confirm</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if($hasAbility['edit_student_course_manually'])
            <div class="modal fade" id="edit_course_modal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="course_form" action="#" method="post">
                    @method('Patch')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="courseModalLabel">Edit A Student Course</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-6 form-group">
                                            <Label for="course_branch">Branch:</Label>
                                            <select id="course_branch" name="course_branch" class="form-control" required>
                                                <option label="Select A Branch"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="student_group">Group:</Label>
                                            <select id="student_group" name="student_group" class="form-control" required>
                                                <option label="Select An Offer"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="student_level">Level:</Label>
                                            <select id="student_level" name="student_level" class="form-control" required>
                                                <option label="Select A Level"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="student_max_level">Max Level:</Label>
                                            <select id="student_max_level" name="student_max_level" class="form-control" required>
                                                <option label="Select A Level"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="absence_times">Absence Times:</Label>
                                            <input id="absence_times" name="absence_times" value="0" min="0" type="number" class="form-control" required>
                                        </div> 
                                        <div class="col-6 form-group">
                                            <Label for="apology_times">Apology Times:</Label>
                                            <input name="apology_times" id="apology_times" value="0" min="0" type="number" class="form-control" required>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="points">Points:</Label>
                                            <input name="points" id="points" value="0" min="0" type="number" class="form-control" required>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="state">State:</Label>
                                            <select id="state" name="state" class="form-control" required>
                                                <option value="active">Active</option>
                                                <option value="waiting_group">Waiting Group</option>
                                                <option value="postponed">Postponed</option>
                                                <option value="expelled">Expelled</option>
                                                <option value="completed">Completed</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeOffersModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="offersSubmitBtn" type="submit" class="btn btn-primary" onclick="">Update</button>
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
            
            $(document).ready(function(){
                //prevernt submitting forms accidentally by pressing enter
                $(window).keydown(function(event){
                    if(event.keyCode == 13) {
                    event.preventDefault();
                    return false;
                    }
                });
                @if(!$user)
                    $(".reports-details").hide();
                @endif
                // {{--hide all the tables on page load--}}
                $('.table-column').hide();
                //{{--############################# <initialize_the_select2> #############################--}}
                    $("#students_search").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Student",
                        allowClear: true,
                        minimumInputLength: 4,
                        ajax: {
                                url: function (params) {
                                    return '/admincp/users/student-search/' + params.term;
                                },
                                type:"post",
                                data:{"_token":"{{csrf_token()}}"},
                                processResults:function(response){
                                    return {results: JSON.parse(response)}
                                },
                                delay:250
                        }
                    });
                    $('#students_search').on('select2:select', function (e) {
                        var data = e.params.data;
                        $("#student_name").val(data["text"]);
                        $("#student_phone").val(data["phone"]);
                        $("#student_id").val(data["id"]);
                        $('.table-column').hide();
                        $('#notes_table, #payments_table, #attendance_table, #books_table, #courses_table, #follow_up_table').DataTable().ajax.url("{{route('post.empty.array')}}").load();
                        $('.report-btn').prop("checked", false);
                        window.history.replaceState('', '{{$site_settings->name}}' + ' | ' + data["text"] + "Report" , '{{route("show.student.report")}}/' + data['id']);
                        $(".reports-details").show();
                    });
                    $('#students_search').on('select2:clear', function (e) {
                        var data = e.params.data;
                        $("#student_name").val("");
                        $("#student_phone").val("");
                        $("#student_id").val("");
                        window.history.replaceState('', '{{$site_settings->name}}' + ' | ' + data["text"] + "Report" , '{{route("show.student.report")}}');
                        $(".reports-details").hide();
                    });
                //{{--############################# </initialize_the_select2> #############################--}}

                //{{--############################# <tables_options> #############################--}}
                    // {{--notes table--}}
                    var notes_table = $('#notes_table').DataTable({
                        orderCellsTop: true,
                        "processing": true,
                        "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                        fixedHeader: true,
                        "searching": true,
                        "order": [[ 1, "asc" ]],
                        autoWidth: false,
                        ajax:{
                            url:"{{route('post.empty.array')}}",
                            dataSrc: "",
                            type:"POST",
                            data:{
                                "_token": "{{csrf_token()}}"
                            }
                        },
                        "createdRow": function( row, data, dataIndex ) {
                            $(row).attr( 'id', "book_" + data['id'] );
                            $(row).attr( 'data-course', data['course_id'] );
                        },
                        "columns":[{
                                data: 'id',
                                render: function ( data, type, row ) {
                                    var buttons = ''
                                                @if ($hasAbility["edit_student_report"])
                                                    +'<a data-bookid="'+data+'" data-process="edit" data-toggle="modal" data-target="#reportModal" href="javascript:void(0)" title="Edit The Report">'+
                                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                            '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                        '</span>'+
                                                    '</a>'
                                                @endif
                                                @if ($hasAbility["Delete_student_report"])
                                                    +' <a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-reportID="'+data+'" title="Delete The Report">'+
                                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                            '<i class="fas fa-trash-alt fa-stack-1x"></i>'+
                                                        '</span>'+
                                                    '</a>'
                                                @endif;
                                    return buttons;
                                },
                                className: "actionsIcons",
                                title: 'Actions', 
                                class: 'text-nowrap'
                            },
                            {
                                data: 'course.name',
                                title: 'Course',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'group',
                                title: 'Group (ID)',
                                render: function ( data, type, row ) {
                                    return data['name'];
                                },
                                class: 'text-nowrap'
                            },
                            {
                                data: 'level',
                                title: 'Level',
                                render: function ( data, type, row ) {
                                    return data['name'];
                                },
                            },
                            
                            {
                                data: 'notes',
                                title: 'Note'
                            },
                            {
                                data: 'creator.fullname',
                                title: 'Created By',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'updated_user.fullname',
                                title: 'Updated By',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'created_at',
                                title: 'Updated On',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'updated_at',
                                title: 'Updated On',
                                class: 'text-nowrap'
                            },
                        ],
                        "columnDefs": [
                            {
                                "targets": [0],
                                "searchable": false,
                                "sortable":false,
                            }
                        ]
                        ,buttons: ["pdf", "print", "colvis"],
                    });
                    notes_table.buttons().container().appendTo('.dataTables_wrapper .col-md-6:eq(0)');
                    $('#notes_table thead tr:eq(1) th').each(function(i) {
                        $(this).css({"text-align":"center", "padding":"12px"});

                        $('input, select', this).on('keyup change', function() {
                            if (notes_table.column(i).search() !== this.value) {
                                notes_table
                                    .column(i)
                                    .search(this.value)
                                    .draw();
                            }
                        });
                    });

                    // {{--payment table--}}
                    var payments_table = $('#payments_table').DataTable({
                        orderCellsTop: true,
                        "processing": true,
                        "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                        fixedHeader: true,
                        "searching": true,
                        select: true,
                        "order": [[ 1, "asc" ]],
                        autoWidth: false,
                        ajax:{
                            url:"{{route('post.empty.array')}}",
                            dataSrc: "",
                            type:"POST",
                            data:{
                                "_token": "{{csrf_token()}}"
                            }
                        },
                        "createdRow": function( row, data, dataIndex ) {
                            $(row).attr( 'id', "book_" + data['id'] );
                            $(row).attr( 'data-course', data['course_id'] );
                        },
                        "columns":[{
                                data: 'id',
                                className: "actionsIcons",
                                title: 'Receipt ID',
                                render: function (data, type, row) {
                                    return printButton = '<button class="btn btn-secondary print-btn" value="{{url("/admincp/receipts/print")}}/' + data + '">Print</button>';
                                },
                                class: 'text-nowrap'
                            },
                            {
                                data: 'title',
                                title: 'Title',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'course.name',
                                title: 'Course',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'cost',
                                title: 'Cost'
                            },
                            {
                                data: 'paid',
                                title: 'Paid'
                            },
                            {
                                data: 'voucher',
                                title: 'Voucher'
                            },
                            {
                                data: 'remaining',
                                title: 'Remaining'
                            },
                            {
                                data: 'creator.fullname',
                                title: 'Created By',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'updated_user.fullname',
                                title: 'Updated By',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'created_at',
                                title: 'Created On',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'updated_at',
                                title: 'Updated On',
                                class: 'text-nowrap'
                            },
                        ],
                        "columnDefs": [
                            {
                                "targets": [0],
                                "searchable": false,
                                "sortable":false,
                            }
                        ],
                        drawCallback: function () {
                            var api = this.api();
                            $("#total_cost").html(
                                api.column( 3, {page:'current'} ).data().sum()
                            );
                            $("#total_paid").html(
                                api.column( 4, {page:'current'} ).data().sum()
                            );
                            $("#total_voucher").html(
                                api.column( 5, {page:'current'} ).data().sum()
                            );
                            $("#total_remaining").html(
                                api.column( 6, {page:'current'} ).data().sum()
                            );
                        }
                    });
                    $('#payments_table thead tr:eq(1) th').each(function(i) {
                        $(this).css({"text-align":"center", "padding":"12px"});

                        $('input, select', this).on('keyup change', function() {
                            if (payments_table.column(i).search() !== this.value) {
                                payments_table
                                    .column(i)
                                    .search(this.value)
                                    .draw();
                            }
                        });
                    }); 
                    $(document).on("click", ".print-btn", (function () {
                        var print_link = $(this).val();
                        $("#print_receipt").attr("src", print_link);
                    }));
                    $("#bulk_print").click(function () {
                        var selected_receipts = payments_table.rows( { selected: true } ).data().pluck("id").toArray();
                        if(selected_receipts.length < 1){
                            return toastr.warning("No Selected Receipts");
                        }
                        var print_link = "{{route('print.receipt', ['receipt'=> 'bulk'])}}?";
                        for (var key in selected_receipts) {
                            if (selected_receipts.hasOwnProperty(key)) {
                                print_link = print_link + "receipts_ids[]=" +selected_receipts[key] + "&";
                            }
                        }
                        $("#print_receipt").attr("src", print_link);
                    });

                    // {{--attendance table--}}
                    var attendance_table = $('#attendance_table').DataTable({
                        orderCellsTop: true,
                        "processing": true,
                        "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                        fixedHeader: true,
                        "searching": true,
                        "order": [[ 1, "asc" ]],
                        autoWidth: false,
                        ajax:{
                            url:"{{route('post.empty.array')}}",
                            dataSrc: "",
                            type:"POST",
                            data:{
                                "_token": "{{csrf_token()}}"
                            }
                        },
                        "createdRow": function( row, data, dataIndex ) {
                            
                        },
                        "columns":[
                            {
                                data: 'id',
                                title: 'Attendance ID',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'course',
                                title: 'Course',
                                render: function ( data, type, row ) {
                                    return data['name'];
                                },
                                class: 'text-nowrap'
                            },
                            {
                                data: {_: 'group', search: "group.id"},
                                title: 'Group',
                                render: function ( data, type, row ) {
                                    return data['name'];
                                },
                                class: 'text-nowrap'
                            },
                            {
                                data: 'level.name',
                                title: 'Level'
                            },
                            {
                                data: 'day',
                                title: 'Session Date'
                            },
                            {
                                data: 'state',
                                title: 'State'
                            },
                            {
                                data: 'note',
                                title: 'Notes'
                            },
                            {
                                data: 'creator.fullname',
                                title: 'Created By',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'updated_user.fullname',
                                title: 'Updated By',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'created_at',
                                title: 'Created On',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'updated_at',
                                title: 'Updated On',
                                class: 'text-nowrap'
                            },
                        ],
                        "columnDefs": [

                        ]
                    });
                    
                    $('#attendance_table thead tr:eq(1) th').each(function(i) {
                        $(this).css({"text-align":"center", "padding":"12px"});

                        $('input, select', this).on('keyup change', function() {
                            if (attendance_table.column(i).search() !== this.value) {
                                attendance_table
                                    .column(i)
                                    .search(this.value)
                                    .draw();
                            }
                        });
                    });

                    // {{--books table--}}
                    var books_table = $('#books_table').DataTable({
                        orderCellsTop: true,
                        "processing": true,
                        "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                        fixedHeader: true,
                        "searching": true,
                        "order": [[ 1, "asc" ]],
                        autoWidth: false,
                        ajax:{
                            url:"{{route('post.empty.array')}}",
                            dataSrc: "",
                            type:"POST",
                            data:{
                                "_token": "{{csrf_token()}}"
                            }
                        },
                        "createdRow": function( row, data, dataIndex ) {
                            var issue_button = $(row).find("td:eq(3) button");
                            $(issue_button).attr( 'data-bookid', data['book']['id'] );
                        },
                        "columns":[
                            {
                                data: 'book.id',
                                title: 'Book ID',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'book.name',
                                title: 'Book',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'book.course.name',
                                title: 'Course',
                                class: 'text-nowrap'
                            },
                            {
                                data: "issued",
                                title: 'Issued',
                                render: function name(data, type, row) {
                                    @if ($hasAbility["issue_books"])
                                        if(data == "0"){
                                            var button = '<button class="btn btn-primary" data-toggle="modal" data-target="#issueBookMadal" data-bookid="" title="Issue Book">Issue</button>';
                                        }else{
                                            var button = '<label class="badge badge-info" style="font-size:20px">Issued</label>';
                                        }
                                        return button;
                                    @endif    
                                }
                            },
                            {
                                data: 'creator.fullname',
                                title: 'Created By',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'updated_user.fullname',
                                title: 'Updated By',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'created_at',
                                title: 'Created On',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'updated_at',
                                title: 'Updated On',
                                class: 'text-nowrap'
                            },
                        ],
                        "columnDefs": [
                            {
                                "targets": [0],
                                "searchable": false,
                                "sortable":false,
                            }
                        ]
                    });
                    $('#books_table thead tr:eq(1) th').each(function(i) {
                        $(this).css({"text-align":"center", "padding":"12px"});

                        $('input, select', this).on('keyup change', function() {
                            if (books_table.column(i).search() !== this.value) {
                                books_table
                                    .column(i)
                                    .search(this.value)
                                    .draw();
                            }
                        });
                    });
                    
                    // {{--Courses table--}}
                    var courses_table = $('#courses_table').DataTable({
                        orderCellsTop: true,
                        "processing": true,
                        "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                        fixedHeader: true,
                        "searching": true,
                        "order": [[ 1, "asc" ]],
                        autoWidth: false,
                        ajax:{
                            url:"{{route('post.empty.array')}}",
                            dataSrc: "",
                            type:"POST",
                            data:{
                                "_token": "{{csrf_token()}}"
                            }
                        },
                        "createdRow": function( row, data, dataIndex ) {
                            $(row).attr( 'id', "student_course_" + data['id'] );
                        },
                        "columns":[
                            {
                                data: 'id',
                                render: function ( data, type, row ) {
                                var buttons = ''
                                    @if ($hasAbility["edit_student_course_manually"])
                                        +'<a data-student_course_id="'+data+'" data-process="edit" data-toggle="modal" data-target="#edit_course_modal" href="javascript:void(0)" title="Edit The Course">'+
                                            '<span class="fa-stack" style="vertical-align: top;">'+
                                                '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                            '</span>'+
                                        '</a> ';
                                    @endif
                                return buttons;
                            },
                            
                                title: 'Actions',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'course.name',
                                title: 'Course',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'group.name',
                                title: 'Group',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'level.name',
                                title: 'Level',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'max_level.name',
                                title: 'Max Level',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'state',
                                title: 'State',
                                class: 'text-nowrap',
                                render: function ( data, type, row ) {
                                    if(data == "postponed"){
                                        return data + "<br>" + row.postponed_until;
                                    }
                                    return data;
                                    
                                }
                            },
                        ]
                    });
                    $('#courses_table thead tr:eq(1) th').each(function(i) {
                        $(this).css({"text-align":"center", "padding":"12px"});

                        $('input, select', this).on('keyup change', function() {
                            if (courses_table.column(i).search() !== this.value) {
                                courses_table
                                    .column(i)
                                    .search(this.value)
                                    .draw();
                            }
                        });
                    });

                    // {{--follow-up table--}}
                    var follow_up_table = $('#follow_up_table').DataTable({
                        orderCellsTop: true,
                        "processing": true,
                        "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                        fixedHeader: true,
                        "searching": true,
                        "order": [[ 1, "asc" ]],
                        autoWidth: false,
                        ajax:{
                            url:"{{route('post.empty.array')}}",
                            dataSrc: "",
                            type:"POST",
                            data:{
                                "_token": "{{csrf_token()}}"
                            }
                        },
                        "columns":[
                            {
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
                                class: 'text-nowrap'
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
                        $(this).css({"text-align":"center", "padding":"12px"});

                        $('input, select', this).on('keyup change', function() {
                            if (follow_up_table.column(i).search() !== this.value) {
                                follow_up_table
                                    .column(i)
                                    .search(this.value)
                                    .draw();
                            }
                        });
                    });

                    // {{--student paid exams--}}
                    var exams = $('#exams_table').DataTable({
                        orderCellsTop: true,
                        "processing": true,
                        "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                        fixedHeader: true,
                        "searching": true,
                        "order": [[ 1, "asc" ]],
                        autoWidth: false,
                        ajax:{
                            url:"{{route('post.empty.array')}}",
                            dataSrc: "",
                            type:"POST",
                            data:{
                                "_token": "{{csrf_token()}}"
                            }
                        },
                        "columns":[
                            {
                                data: 'id',
                                render: function ( data, type, row ) {
                                    var buttons = ''
                                        @if ($hasAbility["edit_students_marks"])
                                            +'<a data-max-addon-marks="' + row.max_addon_marks + '" data-edit-addon-marks-link="' + row.edit_student_addon_marks_link +'" data-toggle="modal" data-target="#addon_marks_modal" href="javascript:void(0)" title="Edit The Mark">'+
                                                '<span class="fa-stack" style="vertical-align: top;">'+
                                                    '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                    '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                '</span>'+
                                            '</a> '
                                            +'<a data-confirmation-type="exam_state" data-change-exam-state-link="' + row.edit_student_exam_state_link +'" href="javascript:void(0)" data-toggle="modal" data-target="#confirmationModal" title="End Student\'s exam." class="change_exam_state">'+
                                                '<span class="fa-stack" style="vertical-align: top;">'+
                                                    '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                    '<i  class="fas fa-hourglass fa-stack-1x"></i>'+
                                                '</span>'+
                                            '</a> '
                                            +'<a data-confirmation-type="reset_exam" data-reset-exam-link="' + row.edit_student_reset_exam_link +'" href="javascript:void(0)" data-toggle="modal" data-target="#confirmationModal" title="Reset Student\'s exam." class="change_exam_state">'+
                                                '<span class="fa-stack" style="vertical-align: top;">'+
                                                    '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                    '<i  class="fas fa-redo fa-stack-1x"></i>'+
                                                '</span>'+
                                            '</a> '
                                        @endif
                                        + '';
                                    return buttons;
                                },
                                className: "actionsIcons",
                                title: 'Actions', 
                            },
                            {
                                data: 'quiz.name',
                                title: 'Name',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'course.name',
                                title: 'Course',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'score',
                                title: 'Quiz Score',
                                render: function(data, type, row) {
                                    if(row.finished_at == null){
                                        return "Ongoing";
                                    }
                                    return data + "/" + (100 - row.max_addon_marks);
                                }
                            },
                            {
                                data: 'addon_marks',
                                title: 'Addon Marks',
                                render: function(data, type, row) {
                                    if(!data){
                                        return "0" + "/" + row.max_addon_marks;
                                    }
                                    return data + "/" + row.max_addon_marks;
                                }
                            },
                            {
                                data: 'final_score',
                                title: 'Total',
                            },
                        ]
                    });
                    $('#follow_up_table thead tr:eq(1) th').each(function(i) {
                        $(this).css({"text-align":"center", "padding":"12px"});

                        $('input, select', this).on('keyup change', function() {
                            if (follow_up_table.column(i).search() !== this.value) {
                                follow_up_table
                                    .column(i)
                                    .search(this.value)
                                    .draw();
                            }
                        });
                    });
                //{{--############################# </tables_options> #############################--}}

                //{{--############################# <get_main_reports> #############################--}}
                    $(".report-btn").click(function(e) {
                        var report = $(this).data("report");
                        var student_id = $("#students_search").val();
                        switch(report){
                            case "notes":
                                $('.table-column').hide();
                                $('#notes_table_column').show();
                                $('#notes_table').DataTable().ajax.url("/admincp/users/report/notes/student/"  + student_id).load();
                            break;
                            case "payments":
                                $('.table-column').hide();
                                $('#payments_table_column').show();
                                $('#payments_table').DataTable().ajax.url("/admincp/users/report/payments/student/"  + student_id).load();
                            break;
                            case "attendance":
                                $('.table-column').hide();
                                $('#attendance_table_column').show();
                                $('#attendance_table').DataTable().ajax.url("/admincp/users/report/attendance/student/"  + student_id).load();
                            break;
                            case "books":
                                $('.table-column').hide();
                                $('#books_table_column').show();
                                $('#books_table').DataTable().ajax.url("/admincp/users/report/books/student/"  + student_id).load();
                            break;
                            case "courses":
                                $('.table-column').hide();
                                $('#courses_table_column').show();
                                $('#courses_table').DataTable().ajax.url("/admincp/users/report/courses/student/"  + student_id).load();
                            break;
                            case "follow_up":
                                $('.table-column').hide();
                                $('#follow_ups_table_column').show();
                                $('#follow_up_table').DataTable().ajax.url("/admincp/users/get/follow-up/"  + student_id).load();
                            break;
                            case "paid_exams":
                                $('.table-column').hide();
                                $('#exams_table_column').show();
                                $('#exams_table').DataTable().ajax.url("/admincp/users/report/exams/student/"  + student_id).load();
                            break;
                        }
                    })

                //{{--############################# </get_main_reports> #############################--}} 
                @if($hasAbility['edit_student_course_manually'])
                    //{{--############################# <edit_courses_manually> #############################--}}
                        // modal of books issuance
                        var course_id = $("#course_branch").val();
                        var branch_id = 0;
                        $(document).on('show.bs.modal','#edit_course_modal', function (event) {
                            var button = $(event.relatedTarget); // Button that triggered the modal
                            var student_course_id = button.data("student_course_id");
                            var row =   courses_table.row( button.closest("tr") );
                            var row_data =   row.data();
                            var modal = $(this);
                            var form = $(this).find("form");
                            course_id = row_data['course_id'];
                            form.attr("action", "/admincp/courses/student/update/" + row_data["id"]);
                            $("#absence_times").val(row_data['absence_times']);
                            $("#apology_times").val(row_data['apology_times']);
                            $("#points").val(row_data['points']);
                            $("#state").val(row_data['state']);

                            $("#course_branch").empty();
                            $("#course_branch").html("<option value='" + row_data['branch']['id'] + "' selected>" + row_data['branch']['name'] + "</option>");
                            $("#course_branch").trigger("change");

                            $("#student_group").empty();
                            $("#student_group").html("<option value='" + row_data['group']['id'] + "' selected>" + row_data['group']['name'] + "</option>");
                            $("#student_group").trigger("change");

                            $("#student_level").empty();
                            $("#student_level").html("<option value='" + row_data['level']['id'] + "' selected>" + row_data['level']['name'] + "</option>");
                            $("#student_level").trigger("change");

                            $("#student_max_level").empty();
                            $("#student_max_level").html("<option value='" + row_data['max_level']['id'] + "' selected>" + row_data['max_level']['name'] + "</option>");
                            $("#student_max_level").trigger("change");
                        });
                        $("#course_branch").select2({
                            theme: 'bootstrap4',
                            placeholder: "Select Branches",
                            allowClear: true,
                            dropdownParent: "#edit_course_modal",
                            ajax: {
                                url: function (params) {
                                    if(params.term == null){
                                        return "{{route('view.branches.ajax')}}" + "/undefined";
                                    }else{
                                        var term = params.term.trim();
                                        if(term == ""){
                                            return "{{route('view.branches.ajax')}}" + "/undefined";
                                        }else{
                                            return "{{route('view.branches.ajax')}}" + "/" + term;
                                        }
                                    }
                                    
                                },
                                type:"post",
                                data:{"_token":"{{csrf_token()}}"},
                                processResults:function(response){
                                    return {results: response}
                                },
                                delay:250
                            }
                        });

                        //{{--fill out the package price on selecting--}}
                        $('#course_branch').on('select2:select', function (e) {
                            var data = e.params.data;
                            branch_id = (this).val();
                        });

                        $("#student_group").select2({
                            theme: 'bootstrap4',
                            placeholder: "Select A Course",
                            allowClear: true,
                            dropdownParent: "#edit_course_modal",
                            ajax: {
                                url: function (params) {
                                    if(params.term == null){
                                        return '/admincp/courses/' + course_id + '/' + branch_id + '/groups/ajax';
                                    }else{
                                        var term = params.term.trim();
                                        if(term == ""){
                                            return '/admincp/courses/' + course_id + '/' + branch_id + '/groups/ajax';
                                        }else{
                                            return '/admincp/courses/' + course_id + '/' + branch_id +  '/groups/ajax/' + term;
                                        }
                                    }
                                },
                                data: {
                                    "_token": '{{csrf_token()}}',
                                },
                                type:"post",
                                processResults:function(response){
                                    return {results: response}
                                },
                                delay:250
                            }
                        });

                        $("#student_level").select2({
                            theme: 'bootstrap4',
                            placeholder: "Select A Course",
                            allowClear: true,
                            dropdownParent: "#edit_course_modal",
                            ajax: {
                                url: function (params) {
                                    if(params.term == null){
                                        return '/admincp/courses/' + course_id + '/levels/ajax';
                                    }else{
                                        var term = params.term.trim();
                                        if(term == ""){
                                            return '/admincp/courses/' + course_id + '/levels/ajax';
                                        }else{
                                            return '/admincp/courses/' + course_id + '/levels/ajax/' + term;
                                        }
                                    }
                                },
                                data: {
                                    "_token": '{{csrf_token()}}',
                                },
                                type:"post",
                                processResults:function(response){
                                    return {results: response}
                                },
                                delay:250
                            }
                        });

                        $("#student_max_level").select2({
                            theme: 'bootstrap4',
                            placeholder: "Select A Course",
                            allowClear: true,
                            dropdownParent: "#edit_course_modal",
                            ajax: {
                                url: function (params) {
                                    if(params.term == null){
                                        return '/admincp/courses/' + course_id + '/levels/ajax';
                                    }else{
                                        var term = params.term.trim();
                                        if(term == ""){
                                            return '/admincp/courses/' + course_id + '/levels/ajax';
                                        }else{
                                            return '/admincp/courses/' + course_id + '/levels/ajax/' + term;
                                        }
                                    }
                                },
                                data: {
                                    "_token": '{{csrf_token()}}',
                                },
                                type:"post",
                                processResults:function(response){
                                    return {results: response}
                                },
                                delay:250
                            }
                        });

                        $("#course_form").submit(function(event) {
                            event.preventDefault();
                            var submitButton = $(this).find('button[type=submit], input[type=submit]');
                            submitButton.prop('disabled', true);
                            var buttonHtml = submitButton.html();
                            submitButton.html(
                                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
                                );
                            $.ajax({
                                url: $(this).attr("action"),
                                type: 'post',
                                data: new FormData(this),
                                contentType: false,
                                processData: false,
                                success: function(Messages) {
                                    for (var key in Messages) {
                                        if (key == "success") {
                                            toastr.success(Messages[key]);
                                            submitButton.prop('disabled', false);
                                            submitButton.html(buttonHtml);
                                            $("#courses_table").DataTable().ajax.reload(null, false);
                                            $("#edit_course_modal").modal("hide");
                                        } else if (key == "error") {
                                            toastr.error(Messages[key]);
                                            submitButton.prop('disabled', false);
                                            submitButton.html(buttonHtml);
                                        } else {
                                            toastr.error(Messages[key]);
                                            submitButton.prop('disabled', false);
                                            submitButton.html(buttonHtml);
                                        }
                                    }
                                },
                                error: function() {
                                    submitButton.prop('disabled', false);
                                    submitButton.html(buttonHtml);
                                    toastr.error("Failed to complete the process.");
                                }
                            });
                        });
                    //{{--############################# </edit_courses_manually> #############################--}} 
                @endif
                @if($hasAbility['issue_books'])
                    //{{--############################# <issue_books> #############################--}}
                        // modal of books issuance
                        $(document).on('show.bs.modal','#issueBookMadal', function (event) {
                            var button = $(event.relatedTarget); // Button that triggered the modal
                            var book_id = button.data('bookid'); // Extract info from data-* attributes
                            var modal = $(this);
                            var form = $(this).find("form");
                            form.attr("action", "/admincp/books/issue/" + book_id + "/to/" + $("#students_search").val());
                        });

                        // form  of books issuance submit
                        $("#books_form").submit(function(event){
                            event.preventDefault();
                            var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                            submitButton.prop( 'disabled', true );
                            var buttonText = submitButton.text();
                            submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                            $.ajax({
                                url: $(this).attr('action'),
                                type: 'post',
                                data: new FormData(this),
                                contentType: false,
                                processData: false,
                                success:function(Messages){
                                    for (var key in Messages) {
                                        if (key == "success"){//{{--if there is no error--}}
                                            toastr.success(Messages[key]);
                                            submitButton.prop( 'disabled', false );
                                            submitButton.html(buttonText);
                                            $('#books_table').DataTable().ajax.reload(null, false);
                                            $("#closeBookModal").click();
                                        }else if (key == "error") {//{{--if there is a handeled error--}}
                                            toastr.error(Messages[key]);
                                            submitButton.prop( 'disabled', false );
                                            submitButton.html(buttonText);
                                        }else if(key != "success" && key != "error" && key != "data"){//{{--if there is another validation error or an unhandeled one--}}
                                            toastr.error(Messages[key]);
                                            submitButton.prop( 'disabled', false );
                                            submitButton.html(buttonText);
                                        }
                                    }
                                },
                                error: function(XMLHttpRequest, textStatus, errorThrown) {
                                    toastr.error("Failed to complete the process.");
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                } 
                            })
                        });
                    //{{--############################# </issue_books> #############################--}}
                @endif
                @if($hasAbility['edit_students_marks'])
                    //{{--############################# <edit_exam_marks> #############################--}}
                        $(document).on('show.bs.modal', '#addon_marks_modal', function(event) {
                            var button = $(event.relatedTarget); // Button that triggered the modal
                            var group_id = button.data('groupid'); // Extract info from data-* attributes
                            var modal = $(this);
                            $('#addon_marks_form').trigger("reset");
                            $('#addon_marks_form').attr('action', button.data("edit-addon-marks-link"));
                            $('#addon_mark_input').attr('max', button.data("max-addon-marks"));
                            $('#max_quiz_addon_marks').html(button.data("max-addon-marks"));
                        });

                        $("#addon_marks_form").submit(function(event) {
                            event.preventDefault();
                            var submitButton = $(this).find('button[type=submit], input[type=submit]');
                            submitButton.prop('disabled', true);
                            var buttonHtml = submitButton.html();
                            submitButton.html(
                                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
                                );
                            $.ajax({
                                url: $(this).attr("action"),
                                type: 'post',
                                data: new FormData(this),
                                contentType: false,
                                processData: false,
                                success: function(Messages) {
                                    for (var key in Messages) {
                                        if (key == "success") {
                                            toastr.success(Messages[key]);
                                            submitButton.prop('disabled', false);
                                            submitButton.html(buttonHtml);
                                            $("#exams_table").DataTable().ajax.reload(null, false);
                                            $("#addon_marks_modal").modal("hide");
                                        } else if (key == "error") {
                                            toastr.error(Messages[key]);
                                            submitButton.prop('disabled', false);
                                            submitButton.html(buttonHtml);
                                        } else {
                                            toastr.error(Messages[key]);
                                            submitButton.prop('disabled', false);
                                            submitButton.html(buttonHtml);
                                        }
                                    }
                                },
                                error: function() {
                                    submitButton.prop('disabled', false);
                                    submitButton.html(buttonHtml);
                                    toastr.error("Failed to complete the process.");
                                }
                            });
                        });
                    //{{--############################# </edit_exam_marks> #############################--}}
                
                    //{{--############################# <change_exam_state> #############################--}}
                        $(document).on("click", ".change_exam_state", function () {
                            var link = $(this).data("change-exam-state-link");
                            
                        });

                        // modal of books issuance
                        $(document).on('show.bs.modal','#confirmationModal', function (event) {
                            var button = $(event.relatedTarget); // Button that triggered the modal
                            var modal = $(this);
                            var form = $(this).find("form");
                            var confirmation_type = button.data('confirmation-type'); // Extract info from data-* attributes
                            switch (confirmation_type) {
                                case 'exam_state':
                                    var state_change_link = button.data('change-exam-state-link'); // Extract info from data-* attributes
                                    form.attr("action", state_change_link);
                                    modal.find(".modal-body").html("Are you sure you want to finish the exam for the student.");
                                break;
                                case 'reset_exam':
                                    var reset_exam_link = button.data('reset-exam-link'); // Extract info from data-* attributes
                                    form.attr("action", reset_exam_link);
                                    modal.find(".modal-body").html("Are you sure you want to reset the exam for the student.");
                                break;
                            
                                default:
                                    form.attr("action", "");
                                    modal.find(".modal-body").html("There is nothing here to confirm.");
                                break;
                            }
                            
                        });

                        // form  of confirmation
                        $("#confirmationForm").submit(function(event){
                            event.preventDefault();
                            var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                            submitButton.prop( 'disabled', true );
                            var buttonText = submitButton.text();
                            submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                            $.ajax({
                                url: $(this).attr('action'),
                                type: 'post',
                                data: new FormData(this),
                                contentType: false,
                                processData: false,
                                success:function(Messages){
                                    for (var key in Messages) {
                                        if (key == "success"){//{{--if there is no error--}}
                                            toastr.success(Messages[key]);
                                            submitButton.prop( 'disabled', false );
                                            submitButton.html(buttonText);
                                            $("#exams_table").DataTable().ajax.reload(null, false);
                                            $("#close_confirmation_modal").click();
                                        }else if (key == "error") {//{{--if there is a handeled error--}}
                                            toastr.error(Messages[key]);
                                            submitButton.prop( 'disabled', false );
                                            submitButton.html(buttonText);
                                        }else if(key != "success" && key != "error" && key != "data"){//{{--if there is another validation error or an unhandeled one--}}
                                            toastr.error(Messages[key]);
                                            submitButton.prop( 'disabled', false );
                                            submitButton.html(buttonText);
                                        }
                                    }
                                },
                                error: function(XMLHttpRequest, textStatus, errorThrown) {
                                    toastr.error("Failed to complete the process.");
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                } 
                            })
                        });
                    //{{--############################# </change_exam_state> #############################--}}
                @endif
            });
            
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
