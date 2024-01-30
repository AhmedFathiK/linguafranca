@extends('layouts.admin-master',['datatable' => true, 'datepicker'=> true, 'bs_switch'=> true, "uploader" => true])
@section('css')
    <style>
        .main-options-cat {
            margin: 5px 0;
        }
        .options-row {
            box-shadow: -4px 4px 10px 6px #ccc;
            height: 100%;
            font-weight: bold;
            color: rgb(40, 38, 153);
            display: flex;
            justify-content: space-between;
            border: 1px dashed;
        }
        .options-buttons{
            display: flex;
            justify-content: flex-start;
            justify-items: center;
            padding: 10px;
            flex-wrap: wrap;
        }
        button.btn.option-button {
            background-color: white;
            border: 1px solid rgb(40, 38, 153);
            color: rgb(40, 38, 153);
            font-weight: bold;
            height: 25px;
            padding: 3px;
            font-size: 12px;
            float: right;
            margin: 1px 1px;
            white-space: nowrap;
        }
        button.btn.option-button:hover {
            background-color: rgb(40, 38, 153);
            border: 1px solid white;
            color: white;
        }
        .options-row-title{
            padding: 12px 20px;
        }
        .main-col-options-row{
            margin: 10px 0; 
        }
    </style>
@endsection
@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Students</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Options</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        
        <div class="pr-1 mb-3 mb-xl-0">
            <button id="print_last_receipt" class="btn btn-warning"><i class="fas fa-print"></i> Print the last Receipt</button>
        </div>
        @if($hasAbility["add_users"])
            <div class="mb-3 mb-xl-0">
                <button data-toggle="modal" data-target="#add_student_modal" class="btn btn-info"><i class="fas fa-plus"></i> Add a Student</button>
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
                    <!-- /.card-header -->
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
                            <div class="col-2">
                                <div class="form-group">
                                    <label>Application ID</label>
                                    @if ($user)
                                        <input id="student_id" class="form-control" value="{{$user->id}}" readonly>
                                    @else
                                        <input id="student_id" class="form-control" value="" readonly>
                                    @endif
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="form-group">
                                    <label>Student's Poins</label>
                                    @if ($user)
                                        <input id="student_points" class="form-control" value="{{$user->points}}" readonly>
                                    @else
                                        <input id="student_points" class="form-control" value="" readonly> 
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
                            <div class="col-12 col-lg-6 main-options-cat">
                                <div class="options-row"> 
                                    <div class="text-left options-row-title">
                                        Courses
                                    </div>
                                    <div class="options-buttons">
                                        @if($hasAbility["enroll_courses_students"])
                                            <button type="button" class="btn option-button" data-toggle="modal" data-target="#new_course_modal">New Course <i class="fas fa-plus"></i></button>
                                        @endif
                                        @if($hasAbility["pay_installments"])
                                            <button type="button" class="btn option-button" data-toggle="modal" data-target="#installment_modal">Installment <i class="fas fa-money-check"></i></button>
                                        @endif
                                        @if($hasAbility["change_student_course_level"])
                                            <button type="button" class="btn option-button" data-toggle="modal" data-target="#change_level_modal">Change Level <i class="fas fa-exchange-alt"></i></button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 main-options-cat">
                                <div class="options-row"> 
                                    <div class="text-left options-row-title">
                                        Items
                                    </div>
                                    <div class="options-buttons">
                                        @if($hasAbility['issue_books'])
                                            <button type="button" class="btn option-button" data-toggle="modal" data-target="#books_modal">Books <i class="fas fa-book"></i></button>
                                        @endif
                                        @if($hasAbility["issue_certificates"])
                                            <button type="button" class="btn option-button" data-toggle="modal" data-target="#certificate_modal">Certificates <i class="fas fa-graduation-cap"></i></button>
                                        @endif
                                        @if($hasAbility["apply_offers"])
                                            <button type="button" class="btn option-button" data-toggle="modal" data-target="#offers_modal">Offers <i class="fas fa-tags"></i></button>
                                        @endif
                                        @if($hasAbility['reserve_student_exam'])
                                            <button type="button" class="btn option-button" data-toggle="modal" data-target="#reserve_exam_modal">Exams <i class="fas fa-file-alt"></i></button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 main-options-cat">
                                <div class="options-row"> 
                                    <div class="text-left options-row-title">
                                        Changes
                                    </div>
                                    <div class="options-buttons">
                                        @if($hasAbility['change_student_course_branch'])
                                            <button type="button" class="btn option-button" data-toggle="modal" data-target="#change_student_course_branch">Change Branch <i class="fas fa-exchange-alt"></i></button>
                                        @endif
                                        
                                        @if($hasAbility['rejoin_student_course'])
                                            <button type="button" class="btn option-button" data-toggle="modal" data-target="#rejoin_student_course">Re-Join <i class="fas fa-reply"></i></button>
                                        @endif

                                        @if($hasAbility['postpone_student_course'])
                                            <button type="button" class="btn option-button" data-toggle="modal" data-target="#postpone_student_course">Postpone <i class="fas fa-user-clock"></i></button>
                                        @endif

                                        @if($hasAbility['change_student_course_group'])
                                            <button type="button" class="btn option-button" data-toggle="modal" data-target="#change_group">Change Group <i class="fas fa-exchange-alt"></i></button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 main-options-cat">
                                <div class="options-row"> 
                                    <div class="text-left options-row-title">
                                        Free Stuff
                                    </div>
                                    <div class="options-buttons">
                                        @if($hasAbility['follow_up'])
                                            <button type="button" class="btn option-button" data-toggle="modal" data-target="#follow_up_modal">Follow Up <i class="fas fa-cash-register"></i></button>
                                        @endif
                                        @if($hasAbility['postpone_student_course'])
                                            <button type="button" class="btn option-button" data-toggle="modal" data-target="#free_postpone_student_course">Postpone <i class="fas fa-user-clock"></i></button>
                                        @endif
                                        @if($hasAbility['change_student_course_group'])
                                            <button type="button" class="btn option-button" data-toggle="modal" data-target="#free_change_group">Change/Join Group <i class="fas fa-exchange-alt"></i></button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>
        @if($hasAbility["add_users"])
            <div class="modal fade" id="add_student_modal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="add_student" action="{{route('add.student')}}" method="post">
                    @method('POST')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="AddStudentModalLabel">Add a new student</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <label>Get Lead</label>
                                            <select id="leads_search" class="form-control">
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="first_name">First Name: </Label>
                                            <input name="first_name" id="first_name" type="text" class="form-control" placeholder="Enter the first name." required="required">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="surname">Surname: </label>
                                            <input name="surname" id="surname" type="text" class="form-control" placeholder="Enter the surname." required="required">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="email">Email Address: </label>
                                            <input name="email" id="email" type="email" class="form-control" placeholder="Enter the email address." required="required">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="password">Password: </label>
                                            <input name="password" id="password" type="password" class="form-control" placeholder="Enter the password." required="required">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="password_confirmation">Confirm Password:</label>
                                            <input name="password_confirmation" id="password_confirmation" type="password" class="form-control" placeholder="Repeat the password." required="required">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="phone1">Phone Number: </label>
                                            <input name="phone1" id="phone1" type="text" class="form-control" placeholder="Enter the main phone number." required="required">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="phone2">Alternative Phone Number:</label>
                                            <input name="phone2" id="phone2" type="text" class="form-control" placeholder="Enter an alternative phone number.">
                                        </div>
                                        
                                        <div class="col-6 form-group">
                                            <label for="address">Address:</label>
                                            <input name="address" id="address" type="text" class="form-control" placeholder="Enter the student's address.">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="university">University:</label>
                                            <input name="university" id="university" type="text" class="form-control" placeholder="Enter the student's university.">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="faculty">Faculty:</label>
                                            <input name="faculty" id="faculty" type="text" class="form-control" placeholder="Enter the student's faculty name.">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="national_id">Student's National ID:</label>
                                            <input name="national_id" id="national_id" type="text" class="form-control" placeholder="Enter the student's national ID.">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeAddStudentModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="AddStudentSubmitBtn" type="submit" class="btn btn-primary" onclick="">Create</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        @if($hasAbility["enroll_courses_students"])
            <div class="modal fade" id="new_course_modal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="new_course" action="#" method="post">
                    @method('POST')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="NewCourseModalLabel">New Course Enrolment</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-6 form-group">
                                            <Label for="new_courses">Course:</Label>
                                            <select id="new_courses" name="course" class="form-control" required>
                                                <option label="Select A Course"></option>
                                                
                                            </select>
                                        </div>                                            
                                        <div class="col-6 form-group">
                                            <Label for="course_package">Package:</Label>
                                            <select id="course_package" name="course_package" class="form-control" required>
                                                <option label="Select A Package"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group new-course-details">
                                            <Label for="level_change_price_system">Level Change Price System:</Label>
                                            <select id="level_change_price_system" name="level_change_price_system" class="form-control selectpicker">
                                                <option value="system_price">System Price</option>
                                                <option value="course_price">Course Price</option>
                                            </select>
                                        </div>
                                        <div class="col-6 form-group new-course-details">
                                            <label for="change_level_to_package_starting_level">Change Level To Package Starting Level</label>
                                            <input id="change_level_to_package_starting_level" name="change_level_to_package_starting_level" type="checkbox" data-bootstrap-switch data-off-color="danger" data-on-color="success" data-on-text="Yes" data-off-text="No">
                                        </div>
                                        <div class="col-6 form-group new-course-details">
                                            <Label for="course_price_course_modal">Price:</Label>
                                            <input id="course_price_course_modal" type="text" class="form-control" readonly>
                                        </div>
                                        <div class="col-6 form-group new-course-details">
                                            <Label for="discount_money_course_modal">Discount:</Label>
                                            <input id="discount_money_course_modal" value="0" type="text" class="form-control" readonly>
                                        </div>
                                        <div class="col-6 form-group new-course-details">
                                            <Label for="paid_money_course_modal">Paid:</Label>
                                            <input name="paid_money" id="paid_money_course_modal" value="0" min="0" type="number" class="form-control" required>
                                        </div>
                                        <div class="col-6 form-group new-course-details">
                                            <Label for="remaining_money_course_modal">Remaining:</Label>
                                            <input name="remaining_money" id="remaining_money_course_modal" type="text" class="form-control" readonly>
                                        </div>
                                        <div class="col-6 form-group new-course-details">
                                            <Label for="use_voucher_course_modal">Use A Voucher:</Label>
                                            <input name="voucher" id="use_voucher_course_modal" type="text" class="form-control">
                                        </div>
                                        <div class="col-6 form-group new-course-details">
                                            <button type="button" id="apply_voucher" class="btn btn-primary margin-top-30">Apply Voucher</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeNewCourseModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="newCourseSubmitBtn" type="submit" class="btn btn-primary new-course-details" onclick="">Enroll</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        @if($hasAbility["pay_installments"])
            <div class="modal fade" id="installment_modal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="installment" action="#" method="post">
                    @method('PATCH')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="InstallmentModalLabel">Student's Installments</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <Label for="installments">Installment:</Label>
                                            <select id="installments" name="installment" class="form-control" required>
                                                <option label="Select An Installment"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group installment-details">
                                            <Label for="total_installment_modal">Total:</Label>
                                            <input id="total_installment_modal" type="text" class="form-control" readonly>
                                        </div>
                                        <div class="col-6 form-group installment-details">
                                            <Label for="discount_installment_modal">Discount:</Label>
                                            <input id="discount_installment_modal" value="0" type="text" class="form-control" readonly>
                                        </div>
                                        <div class="col-6 form-group installment-details">
                                            <Label for="pre_paid_money_installment_modal">Previosly Paid:</Label>
                                            <input id="pre_paid_money_installment_modal" value="0" type="text" class="form-control" readonly>
                                        </div>
                                        <div class="col-6 form-group installment-details">
                                            <Label for="paid_money_installment_modal">Paid:</Label>
                                            <input name="paid_money" id="paid_money_installment_modal" value="0" min="0" type="number" class="form-control" required>
                                        </div>
                                        <div class="col-6 form-group installment-details">
                                            <Label for="remaining_money_installment_modal">Remaining:</Label>
                                            <input name="remaining_money" id="remaining_money_installment_modal" type="text" class="form-control" readonly>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeInstallmentModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="installmentSubmitBtn" type="submit" class="btn btn-primary installment-details" onclick="">Update</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        @if($hasAbility['change_student_course_level'])
            <div class="modal fade" id="change_level_modal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="level" action="#" method="post">
                    @method('PATCH')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="ChangeLevelModalLabel">Student's Levels</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <Label for="course_level_modal">Course:</Label>
                                            <select id="course_level_modal" name="course" class="form-control" required>
                                                <option label="Select A Course"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label for="level_level_modal">Level:</Label>
                                            <select id="level_level_modal" name="level" class="form-control" required>
                                                <option label="Select A Level"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group level-details">
                                            <Label for="cost_change_level_modal">Process Cost:</Label>
                                            <input id="cost_change_level_modal" value="{{$site_settings->change_level_price}}" type="text" class="form-control" readonly>
                                        </div>
                                        <div class="col-6 form-group level-details">
                                            <Label for="paid_money_change_level_modal">Paid:</Label>
                                            <input name="paid_money" id="paid_money_change_level_modal" value="0" min="0" type="number" class="form-control" required>
                                        </div>
                                        <div class="col-4 form-group level-details">
                                            <Label for="requested_money_level_modal">Wanted Money:</Label>
                                            <input id="requested_money_level_modal" class="form-control" type="number" min="0" value="0">
                                        </div>
                                        <div class="col-3 form-group level-details">
                                            <Label for="requested_money_converter_level_modal">Pay:</Label>
                                            <button id="requested_money_converter_level_modal" class="btn btn-secondary" type="button">Convert</button>
                                        </div>
                                        <div class="col-5 form-group level-details">
                                            <Label for="converted_money_level_modal">Converted Money:</Label>
                                            <input id="converted_money_level_modal" name="converted_money" value="0" class="form-control" type="text" readonly>
                                        </div>
                                        <div class="col-12 form-group level-details">
                                            <Label for="remaining_money_change_level_modal">Remaining:</Label>
                                            <input name="remaining_money" id="remaining_money_change_level_modal" value="{{$site_settings->change_level_price}}" type="text" class="form-control" readonly>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeChangeLevelModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="levelsubmitBtn" type="submit" class="btn btn-primary level-details" onclick="">Update</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        @if($hasAbility['reserve_student_exam'])
            <div class="modal fade" id="reserve_exam_modal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="exam" action="#" method="post">
                    @method('POST')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="ChangeLevelModalLabel">Student's Exams</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <Label for="course_reserve_exam_modal">Course:</Label>
                                            <select id="course_reserve_exam_modal" name="course" class="form-control" required>
                                                <option label="Select A Course"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label for="quiz_reserve_exam_modal">Quiz:</Label>
                                            <select id="quiz_reserve_exam_modal" name="level" class="form-control" required>
                                                <option label="Select A Quiz"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="cost_reserve_exam_modal">Price:</Label>
                                            <input id="cost_reserve_exam_modal" value="0" type="text" class="form-control" readonly>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="paid_money_reserve_exam_modal">Paid:</Label>
                                            <input name="paid_money" id="paid_money_reserve_exam_modal" value="0" min="0" type="number" class="form-control" required>
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label for="remaining_money_reserve_exam_modal">Remaining:</Label>
                                            <input name="remaining_money" id="remaining_money_reserve_exam_modal" value="0" type="text" class="form-control" readonly>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeReserveExamModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="examSubmitBtn" type="submit" class="btn btn-primary" onclick="">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        @if($hasAbility['change_student_course_branch'])
            {{--change group free of charge--}}
            <div class="modal fade" id="change_student_course_branch" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="change_student_course_branch_form" action="#" method="post">
                    @method('PATCH')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="ChangeCourseBranchModalLabel">Change student's course branch</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <Label for="course_change_course_branch_modal">Course:</Label>
                                            <select id="course_change_course_branch_modal" name="course" class="form-control" required>
                                                <option label="Select A Course"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label for="">Branch:</Label>
                                            <select id="branch_change_course_branch_modal" name="branch" class="form-control" required>
                                                <option label="Select A Branch"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="cost_change_course_branch_modal">Process Cost:</Label>
                                            <input id="cost_change_course_branch_modal" value="{{$site_settings->change_course_branch_price}}" type="text" class="form-control" readonly>
                                        </div> 
                                        <div class="col-6 form-group">
                                            <Label for="paid_money_change_course_branch_modal">Paid:</Label>
                                            <input name="paid_money" id="paid_money_change_course_branch_modal" value="0" min="0" type="number" class="form-control">
                                        </div>
                                        <div class="col-4 form-group">
                                            <Label for="requested_money_change_course_branch_modal">Wanted Money:</Label>
                                            <input id="requested_money_change_course_branch_modal" class="form-control" type="number" min="0" value="0">
                                        </div>
                                        <div class="col-3 form-group">
                                            <Label for="requested_money_converter_change_course_branch_modal">Pay:</Label>
                                            <button id="requested_money_converter_change_course_branch_modal" class="btn btn-secondary" type="button">Convert</button>
                                        </div>
                                        <div class="col-5 form-group">
                                            <Label for="converted_money_change_course_branch_modal">Converted Money:</Label>
                                            <input id="converted_money_change_course_branch_modal" name="converted_money" value="0" class="form-control" type="text" readonly>
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label for="remaining_money_change_course_branch_modal">Remaining:</Label>
                                            <input name="remaining_money" id="remaining_money_change_course_branch_modal" value="{{$site_settings->change_course_branch_price}}" type="text" class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeChangeCourseBranchModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="ChangeCourseBranchSubmitBtn" type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif 
        @if($hasAbility['change_student_course_group'])
            {{--change group free of charge--}}
            <div class="modal fade" id="free_change_group" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="free_group_change_form" action="#" method="post">
                    @method('PATCH')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="FreeChangeGroupModalLabel">Change student's groups for free</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <Label for="course_free_change_group_modal">Course:</Label>
                                            <select id="course_free_change_group_modal" name="course" class="form-control" required>
                                                <option label="Select A Course"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label for="group_free_change_group_modal">group:</Label>
                                            <select id="group_free_change_group_modal" name="group" class="form-control" required>
                                                <option label="Select A Group"></option>
                                                
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeFreeChangeGroupModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="FreeChangeGroupSubmitBtn" type="submit" class="btn btn-primary" onclick="">Update</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            {{--change group with money--}}
            <div class="modal fade" id="change_group" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="group_change_form" action="#" method="post">
                    @method('PATCH')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="ChangeGroupModalLabel">Change student's groups</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <Label for="course_change_group_modal">Course:</Label>
                                            <select id="course_change_group_modal" name="course" class="form-control" required>
                                                <option label="Select A Course"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label for="group_change_group_modal">group:</Label>
                                            <select id="group_change_group_modal" name="group" class="form-control" required>
                                                <option label="Select A Group"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="cost_change_group_modal">Process Cost:</Label>
                                            <input id="cost_change_group_modal" value="{{$site_settings->change_group_price}}" type="text" class="form-control" readonly>
                                        </div> 
                                        <div class="col-6 form-group">
                                            <Label for="paid_money_change_group_modal">Paid:</Label>
                                            <input name="paid_money" id="paid_money_change_group_modal" value="0" min="0" type="number" class="form-control">
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label for="remaining_money_change_group_modal">Remaining:</Label>
                                            <input name="remaining_money" id="remaining_money_change_group_modal" value="{{$site_settings->change_group_price}}" type="text" class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeChangeGroupModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="ChangeGroupSubmitBtn" type="submit" class="btn btn-primary" onclick="">Update</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif 
        @if($hasAbility['postpone_student_course'])
            <div class="modal fade" id="postpone_student_course" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="postpone_student_course_form" action="#" method="post">
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="PostponeStudentCourseModalLabel">Postpone Student's Course</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-6 form-group">
                                            <Label for="course_postpone_student_course">Course:</Label>
                                            <select id="course_postpone_student_course" name="course" class="form-control" required>
                                                <option label="Select A Course"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="input_postpone_date">Postpone Date: </label>
                                            <div class="input-group date" id="postpone_date" data-target-input="nearest">
                                                <input id="input_postpone_date" name="postpone_date" type="text" class="form-control datetimepicker-input" data-target="#postpone_date"  data-toggle="datetimepicker" required/>
                                                <div class="input-group-append" data-target="#postpone_date" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-5 form-group">
                                            <Label for="cost_postpone_student_course_modal">Process Cost per day:</Label>
                                            <input id="cost_postpone_student_course_modal" value="{{$site_settings->day_postpone_price}}" min="0" type="text" class="form-control" readonly>
                                        </div> 
                                        <div class="col-3 form-group">
                                            <Label for="days_postpone_student_course_modal">Days:</Label>
                                            <input id="days_postpone_student_course_modal" value="0" min="0" type="text" class="form-control" readonly>
                                        </div> 
                                        <div class="col-4 form-group">
                                            <Label for="paid_money_postpone_student_course_modal">Paid:</Label>
                                            <input name="paid_money" id="paid_money_postpone_student_course_modal" value="0" min="0" type="number" class="form-control" required>
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label for="remaining_money_postpone_student_course_modal">Remaining:</Label>
                                            <input name="remaining_money" id="remaining_money_postpone_student_course_modal" value="{{$site_settings->postpone_price}}" type="text" class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closePostponeStudentCourseModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="FreePostponeStudentCourseSubmitBtn" type="submit" class="btn btn-primary" onclick="">Postpone</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        @if($hasAbility['postpone_student_course'])
            <div class="modal fade" id="free_postpone_student_course" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="free_postpone_student_course_form" action="#" method="post">
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="FreePostponeStudentCourseModalLabel">Free Postponement Of A Student's Course</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-6 form-group">
                                            <Label for="free_course_postpone_student_course">Course:</Label>
                                            <select id="free_course_postpone_student_course" name="course" class="form-control" required>
                                                <option label="Select A Course"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="free_input_postpone_date">Postpone Date: </label>
                                            <div class="input-group date" id="free_postpone_date" data-target-input="nearest">
                                                <input id="free_input_postpone_date" name="postpone_date" type="text" class="form-control datetimepicker-input" data-target="#free_postpone_date"  data-toggle="datetimepicker" required/>
                                                <div class="input-group-append" data-target="#free_postpone_date" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="freeClosePostponeStudentCourseModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="freePostponeStudentCourseSubmitBtn" type="submit" class="btn btn-primary" onclick="">Postpone</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        @if($hasAbility['rejoin_student_course'])
            <div class="modal fade" id="rejoin_student_course" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="rejoin_student_course_form" action="#" method="post">
                    @method("PATCH")
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="RejoinStudentCourseModalLabel">Rejoin A Student To A Course</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-6 form-group">
                                            <Label for="course_rejoin_student_course">Course:</Label>
                                            <select id="course_rejoin_student_course" name="course" class="form-control" required>
                                                <option label="Select A Course"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group rejoin-details">
                                            <Label for="cost_rejoin_student_course_modal">Process Cost:</Label>
                                            <input id="cost_rejoin_student_course_modal" value="{{$site_settings->rejoin_course_price}}" min="0" type="text" class="form-control" readonly>
                                        </div>
                                        <div class="col-6 form-group rejoin-details">
                                            <Label for="paid_money_rejoin_student_course_modal">Paid:</Label>
                                            <input name="paid_money" id="paid_money_rejoin_student_course_modal" value="0" min="0" type="number" class="form-control" required>
                                        </div>
                                        <div class="col-6 form-group rejoin-details">
                                            <Label for="remaining_money_rejoin_student_course_modal">Remaining:</Label>
                                            <input name="remaining_money" id="remaining_money_rejoin_student_course_modal" value="{{$site_settings->rejoin_course_price}}" type="text" class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeRejoinStudentCourseModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="FreeRejoinStudentCourseSubmitBtn" type="submit" class="btn btn-primary rejoin-details" onclick="">Rejoin</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        @if($hasAbility['follow_up'])
            <div class="modal fade" id="follow_up_modal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="follow_up_form" action="#" method="post">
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
                                            <option value="follow_up">Follow Up</option>
                                            <option value="report">Report</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                </div>
            
                                <div class="form-group row">
                                    <label for="" class="col-md-3">Notes</label>
                                    <div class="col-md-9">
                                        <textarea name="notes" cols="30" rows="10" class="form-control" placeholder="Enter in your notes" required></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeFollowUpModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="FollowUpSubmitBtn" type="submit" class="btn btn-primary" onclick="">Add</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        @if($hasAbility["issue_certificates"])
            <div class="modal fade" id="certificate_modal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="certificate_form" action="#" method="post">
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="CertificateModalLabel">Certificates</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">

                                        <div class="col-12 form-group">
                                            <label for="">Certificate</label>
                                            <select id="certificates" name="certificate" class="form-control" required>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group certificate-details">
                                            <Label for="cost_certificate_modal">Process Cost:</Label>
                                            <input id="cost_certificate_modal" value="{{$site_settings->change_level_price}}" type="text" class="form-control" readonly>
                                        </div>
                                        <div class="col-6 form-group certificate-details">
                                            <Label for="paid_money_certificate_modal">Paid:</Label>
                                            <input name="paid_money" id="paid_money_certificate_modal" value="0" min="0" type="number" class="form-control" required>
                                        </div>
                                        <div class="col-4 form-group certificate-details">
                                            <Label for="requested_money_certificate_modal">Wanted Money:</Label>
                                            <input id="requested_money_certificate_modal" class="form-control" type="number" min="0" value="0">
                                        </div>
                                        <div class="col-3 form-group certificate-details">
                                            <Label for="requested_money_converter_certificate_modal">Pay:</Label>
                                            <button id="requested_money_converter_certificate_modal" class="btn btn-secondary" type="button">Convert</button>
                                        </div>
                                        <div class="col-5 form-group certificate-details">
                                            <Label for="converted_money_certificate_modal">Converted Money:</Label>
                                            <input id="converted_money_certificate_modal" name="converted_money" value="0" class="form-control" type="text" readonly>
                                        </div>
                                        <div class="col-12 form-group certificate-details">
                                            <Label for="remaining_money_certificate_modal">Remaining:</Label>
                                            <input name="remaining_money" id="remaining_money_certificate_modal" value="0" type="text" class="form-control" readonly>
                                        </div>
                                        <hr class="col-11 certificate-details">
                                        <h5 class="col-12 certificate-details">Certificate Details</h5>
                                        <div class="col-6 form-group certificate-details">
                                            <Label for="student_name_certificate_modal">Student Name:</Label>
                                            <input name="student_name" id="student_name_certificate_modal" type="text" class="form-control" required>
                                        </div>
                                        <div class="col-6 form-group certificate-details">
                                            <Label for="student_phone_certificate_modal">Student Phone:</Label>
                                            <input name="student_phone" id="student_phone_certificate_modal" type="text" class="form-control" required>
                                        </div>
                                        <div class="col-6 form-group certificate-details">
                                            <Label for="certificate_serial_number_certificate_modal">Certificate Serial No.:</Label>
                                            <input name="certificate_serial_number" id="certificate_serial_number_certificate_modal" type="text" class="form-control">
                                        </div>
                                        <div class="col-6 form-group certificate-details">
                                            <label for="input_issuance_date">Issuance Date: </label>
                                            <div class="input-group date" id="issuance_date" data-target-input="nearest">
                                                <input id="input_issuance_date" name="issuance_date" type="text" class="form-control datetimepicker-input" data-target="#issuance_date"  data-toggle="datetimepicker" required/>
                                                <div class="input-group-append" data-target="#issuance_date" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 form-group certificate-details">
                                            <Label for="certificate_description_certificate_modal">Certificate Description:</Label>
                                            <textarea name="certificate_description" id="certificate_description_certificate_modal" class="form-control" required></textarea>
                                        </div>
                                        <div class="col-12 form-group certificate-details">
                                            <Label for="certificate_image_certificate_modal">Certificate Image:</Label>
                                            <input name="image" id="certificate_image_certificate_modal" type="file" accept=".jpg,.jpeg,.png,.bmp" class="dropify" data-default-file="" data-height="200"  />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeCertificateModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="CertificateSubmitBtn" type="submit" class="btn btn-primary" onclick="">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        @if($hasAbility['issue_books'])
            <div class="modal fade" id="books_modal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="books_form" action="#" method="post">
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="BooksModalLabel">Books</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <Label for="course_books_modal">Course:</Label>
                                            <select id="course_books_modal" name="course" class="form-control" required>
                                                <option label="Select A Course"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="book_books_modal">Book:</Label>
                                            <select id="book_books_modal" name="book" class="form-control" required>
                                                <option label="Select A Book"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="cost_books_modal">Book Price:</Label>
                                            <input id="cost_books_modal" value="0" min="0" type="text" class="form-control" readonly>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="paid_money_books_modal">Paid:</Label>
                                            <input name="paid_money" id="paid_money_books_modal" value="0" min="0" type="number" class="form-control" required>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="remaining_money_books_modal">Remaining:</Label>
                                            <input name="remaining_money" id="remaining_money_books_modal" value="0" type="text" class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeBookModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="BooksSubmitBtn" type="submit" class="btn btn-primary" onclick="">Sell</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        @if($hasAbility['apply_offers'])
            {{--apply offers--}}
            <div class="modal fade" id="offers_modal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="offers_form" action="#" method="post">
                    @method('POST')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="offersModalLabel">Courses Offers</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <Label for="course_offers_modal">Course:</Label>
                                            <select id="course_offers_modal" name="course" class="form-control" required>
                                                <option label="Select A Course"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label for="offers_select">Offer:</Label>
                                            <select id="offers_select" name="offer" class="form-control" required>
                                                <option label="Select An Offer"></option>
                                                
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="cost_offers_modal">Process Cost:</Label>
                                            <input id="cost_offers_modal" value="0" type="text" class="form-control" readonly>
                                        </div> 
                                        <div class="col-6 form-group">
                                            <Label for="paid_money_offers_modal">Paid:</Label>
                                            <input name="paid_money" id="paid_money_offers_modal" value="0" min="0" type="number" class="form-control">
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label for="remaining_money_offers_modal">Remaining:</Label>
                                            <input name="remaining_money" id="remaining_money_offers_modal" value="0" type="text" class="form-control" readonly>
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
    <iframe id="print_receipt" class="d-none"></iframe>
    <!-- /.content -->
@endsection
@section('js')
    <script>
        $(document).ready(function(){
            var student_data = null;
            @if(!$user)
                $(".options-row").hide();
            @endif

            $("#print_last_receipt").click(function () {
                $.ajax({
                    url: "{{route('last.receipt')}}",
                    type: "post",
                    data: {
                        "_token": '{{csrf_token()}}'
                    },
                    success: function (Messages) {
                        for (var key in Messages) {
                            if (key == "receipt_link"){//{{--if there is no error--}}
                                $("#print_receipt").attr("src", Messages['receipt_link']);
                            }else if (key == "error") {//{{--if there is a handeled error--}}
                                toastr.error(Messages[key]);
                            }else if(key != "success" && key != "error" && key != "receipt_link"){//{{--if there is another unhandeled error--}}
                                toastr.error(Messages[key]);
                            }
                        }
                    },
                    error:function (Messages) {
                        toastr.error("Failed to add the note.");
                        submitButton.prop( 'disabled', false );
                        submitButton.html(buttonText);
                    }

                });
            })
            //{{--############################# <initialize_the_select2_leads> #############################--}}
                $("#leads_search").select2({
                    theme: 'bootstrap4',
                    placeholder: "Select A Lead",
                    allowClear: true,
                    dropdownParent: "#add_student_modal",
                    minimumInputLength: 4,
                    ajax: {
                            url: function (params) {
                                return '/admincp/leads/lead-search/' + params.term;
                            },
                            type:"post",
                            data:{"_token":"{{csrf_token()}}"},
                            processResults:function(response){
                                return {results: JSON.parse(response)}
                            },
                            delay:250
                    }
                });
                $('#leads_search').on('select2:select', function (e) {
                    student_data = e.params.data;
                    $("#first_name").val(student_data["first_name"]);
                    $("#surname").val(student_data["surname"]);
                    $("#address").val(student_data["address"]);
                    $("#university").val(student_data["university"]);
                    $("#faculty").val(student_data["faculty"]);
                    $("#phone1").val(student_data["phone1"]);
                    $("#phone2").val(student_data["phone2"]);
                    $("#national_id").val(student_data["national_id"]);
                    $("#add_student").attr("action", student_data["add_student_link"]);
                });
                $('#leads_search').on('select2:clear', function (e) {
                    var data = e.params.data;
                    $("#add_student").attr("action", "{{route('add.student')}}");
                    $("#first_name").val("");
                    $("#surname").val("");
                    $("#address").val("");
                    $("#address").val("");
                    $("#university").val("");
                    $("#faculty").val("");
                    $("#add_student").attr("action", "{{route('add.student')}}");
                });
            //{{--############################# </initialize_the_select2_leads> #############################--}}
            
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
                    student_data = e.params.data;
                    $("#student_name").val(student_data["text"]);
                    $("#student_phone").val(student_data["phone"]);
                    $("#student_id").val(student_data["id"]);
                    $("#student_points").val(student_data["points"]);
                    $("#add_student").attr('action', '{{route("add.student")}}');
                    $("#password").removeAttr('required');
                    $("#password_confirmation").removeAttr('required');
                    $(".password_required_sign").html('');
                    window.history.replaceState('', '{{$site_settings->name}}' + ' | ' + student_data["text"] + "Options" , '{{route("show.student")}}/' + student_data['id']);
                    $(".options-row").show();
                });
                function clearStudentOptions() {
                    $("#student_name").val("");
                    $("#student_phone").val("");
                    $("#student_id").val("");
                    $("#student_points").val("");
                    $("#add_student").attr('action', '{{route("add.student")}}');
                    $("#password").attr('required', 'required');
                    $("#password_confirmation").attr('required', 'required');
                    $(".password_required_sign").html('*');
                    $(".options-row").hide();
                    window.history.replaceState('', '{{$site_settings->name}}' + ' | ' + "Student Options" , '{{route("show.student")}}');
                }
                $('#students_search').on('select2:clear', function (e) {
                    var data = e.params.data;
                    clearStudentOptions();
                });
            //{{--############################# </initialize_the_select2> #############################--}}
            
            @if($hasAbility["add_users"])
                //{{--############################# <add_student> ##################################--}}
                    $('#add_student_modal').on('show.bs.modal', function(event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var modal = $(this);
                        modal.find('form').trigger('reset');
                        $("#leads_search").html("");
                        $("#leads_search").val(null).trigger("change");
                    })
                    $("#add_student").submit(function (e) {
                        e.preventDefault();
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        var formData = new FormData(this);
                        /* {{--change the text of the submit button--}} */
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        var dayId = submitButton.attr('data-day');
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        //{{--submit day data--}}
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
                                        $('#students_search').val(null).trigger("change");
                                        clearStudentOptions();
                                        $("#closeAddStudentModal").click();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else{//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });

                    });
                //{{--############################# </add_student> ##################################--}}
            @endif

            @if($hasAbility["enroll_courses_students"])
                //{{--############################# <new_course> ##################################--}}
                    

                    //{{--fill out the package price on selecting--}}
                    $('#course_package').on('select2:select', function (e) {
                        var data = e.params.data;
                        $("#course_price_course_modal").val(data["price"]);
                    });

                    //{{--initialize courses select2 in the new-course modal--}}
                    $("#new_courses").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Course",
                        allowClear: true,
                        dropdownParent: "#new_course_modal",
                        ajax: {
                            url: function (params) {
                                if(params.term == null){
                                    return '/admincp/courses/ajax/undefined/completed';
                                }else{
                                    var term = params.term.trim();
                                    if(term == ""){
                                        return '/admincp/courses/ajax/undefined/completed';
                                    }else{
                                        return '/admincp/courses/ajax/'+ term +'/completed';
                                    }
                                }
                            },
                            type:"get",
                            processResults:function(response){
                                return {results: response}
                            },
                            delay:250
                        }
                    });
                    
                    //{{--fill out the form data on selecting--}}
                    $('#new_courses').on('select2:select', function (e) {
                        data = e.params.data;
                        $("#discount_money_course_modal").val("0");
                        $("#paid_money_course_modal").val("0");
                        $("#use_voucher_course_modal").val("");
                        $(".new-course-details").show();
                        $('#course_package').empty();
                        $("#course_package").select2({
                            theme: 'bootstrap4',
                            placeholder: "Select A Package",
                            allowClear: true,
                            dropdownParent: "#new_course_modal",
                            data: data['packages']
                        });
                        $('#course_package').val(null).trigger("change");
                        calcRemainingCourseModal();
                    });

                    //{{--clear the form data on selection clear--}}
                    $('#new_courses').on('select2:clear', function (e) {
                        $("#course_price_course_modal").val("");
                        $(".new-course-details").hide();
                        $('#course_package').val(null).empty();
                    });

                    //{{--clear the form data on modal show--}}
                    $('#new_course_modal').on('show.bs.modal', function(event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var modal = $(this);
                        modal.find('form').trigger('reset');
                        $(".new-course-details").hide();
                        $('#new_courses').val(null).trigger('change');
                        $('#course_package').val(null).trigger('change');
                    })
                    //{{--calc the remaining money on input in the paid field--}}
                    $(document).on("input", "#paid_money_course_modal", function() {
                        calcRemainingCourseModal();
                    });

                    //{{--apply a voucher for a course--}}
                    $("#apply_voucher").click(function () {
                        if($("#use_voucher_course_modal").val() == ""){
                            toastr.error("Enter the voucher code.");
                        }else{
                            var submitButton = $(this);
                            /* {{--change the text of the submit button--}} */
                            submitButton.prop( 'disabled', true );
                            var buttonText = submitButton.text();
                            submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                            var code= $("#use_voucher_course_modal").val();
                            $.ajax({
                                url: "/admincp/vouchers/apply/"+ code ,
                                type: "post",
                                data: {
                                    "_token": "{{csrf_token()}}",
                                    "user_id":$("#student_id").val(),
                                    "course": $("#new_courses").val(),
                                    "course_package": $("#course_package").val(),
                                    "price": $("#course_price_course_modal").val(),
                                    },
                                success: function (Messages) {
                                    for (var key in Messages) {
                                        if (key == "discount"){//{{--if there is no error--}}
                                            $("#discount_money_course_modal").val(Messages[key]);
                                            submitButton.prop( 'disabled', false );
                                            submitButton.html(buttonText);
                                            calcRemainingCourseModal();
                                        }else if (key == "error") {//{{--if there is a handeled error--}}
                                            toastr.error(Messages[key]);
                                            submitButton.prop( 'disabled', false );
                                            submitButton.html(buttonText);
                                        }
                                    }
                                },
                                error:function (Messages) {
                                    toastr.error("Failed to apply the voucher.");
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                } 
                            });
                        }
                    })

                    //{{--submit the course data--}}
                    $("#new_course").submit(function (e) {
                        e.preventDefault();
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        var formData = new FormData(this);
                        /* {{--change the text of the submit button--}} */
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        var course= $("#new_courses").val();
                        var student= $("#students_search").val();
                        $(this).attr("action", "/admincp/courses/"+course+"/enroll/"+student);
                        //{{--submit day data--}}
                        $.ajax({
                            url: "/admincp/courses/"+course+"/enroll/"+student,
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
                                        $("#print_receipt").attr("src", Messages['receipt_link']);
                                        $("#closeNewCourseModal").click();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                        
                                    }else if(key != "success" && key != "error" && key != "receipt_link"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    });
                    
                    //{{--function o calculate the remaining money--}}
                    function calcRemainingCourseModal() {
                        var paid = $("#paid_money_course_modal").val();
                        var price = $("#course_price_course_modal").val();
                        var discount = $("#discount_money_course_modal").val();
                        var remaining = price-paid-discount;
                        if(remaining <= 0){
                            $("#remaining_money_course_modal").val(0);
                            $("#paid_money_course_modal").val(price-discount);
                        }else{
                            $("#remaining_money_course_modal").val(remaining);
                        }
                    }
                //{{--############################# </new_course> ##################################--}}
            @endif

            @if($hasAbility['pay_installments'])
                //{{--############################# <Installments> ##################################--}}
                    //{{--initialize installment select2 in the installments modal--}}
                    $("#installments").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select An Installment",
                        allowClear: true,
                        dropdownParent: "#installment_modal",
                        ajax: {
                            url: function () {
                                return '/admincp/receipts/installments/ajax/' + $("#student_id").val();
                            },
                            type:"post",
                            data:{"_token":"{{csrf_token()}}"},
                            processResults:function(response){
                                return {results: response}
                            },
                            delay:250
                        }
                    });
                    //{{--fill out the form data on selecting--}}
                    $('#installments').on('select2:select', function (e) {
                        var data = e.params.data;
                        $("#total_installment_modal").val(data["cost"]);
                        $("#discount_installment_modal").val(data["voucher"]);
                        $("#pre_paid_money_installment_modal").val(data["cost"] - data["remaining"] - data["voucher"]);
                        $(".installment-details").show();
                        calcRemainingInstallmentModal();                       
                    });
                    //{{--clear the form data on selection clear--}}
                    $('#installments').on('select2:clear', function (e) {
                        $("#course_price_course_modal").val("");
                        $(".installment-details").hide();
                    });
                    //{{--clear the form data on modal show--}}
                    $('#installment_modal').on('show.bs.modal', function(event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var modal = $(this);
                        modal.find('form').trigger('reset');
                        $(".installment-details").hide();
                        $('#installments').val(null).trigger('change');
                    })
                    //{{--calc the remaining money on input in the paid field--}}
                    $(document).on("input", "#paid_money_installment_modal", function() {
                        calcRemainingInstallmentModal();
                    });
                    //{{--Update the receipt data--}}
                    $("#installment").submit(function (e) {
                        e.preventDefault();
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        var formData = new FormData(this);
                        /* {{--change the text of the submit button--}} */
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        var installment = $("#installments").val();
                        $(this).attr("action", "{{route("pay.installment")}}" + "/" + installment);
                        //{{--submit day data--}}
                        $.ajax({
                            url: "{{route('pay.installment')}}" + "/" + installment,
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
                                        $("#print_receipt").attr("src", Messages['receipt_link']);
                                        $("#closeInstallmentModal").click();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if(key != "success" && key != "error" && key != "receipt_link"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    });
                    //{{--function o calculate the remaining money--}}
                    function calcRemainingInstallmentModal() {
                        var paid = $("#paid_money_installment_modal").val();
                        var price = $("#total_installment_modal").val();
                        var pre_paid = $("#pre_paid_money_installment_modal").val();
                        var discount = $("#discount_installment_modal").val();
                        var remaining = price-paid-discount-pre_paid;
                        if(remaining <= 0){
                            $("#remaining_money_installment_modal").val(0);
                            $("#paid_money_installment_modal").val(price-discount-pre_paid);
                        }else{
                            $("#remaining_money_installment_modal").val(remaining);
                        }
                    }
                //{{--############################# </Installments> ##################################--}}
            @endif

            @if($hasAbility['change_student_course_level'])
                //{{--############################# <Levels> ##################################--}}
                    //{{--initialize change_level select2 in the levels modal--}}
                    $("#course_level_modal").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Course",
                        allowClear: true,
                        dropdownParent: "#change_level_modal",
                        ajax: {
                                url: function () {
                                    return '/admincp/courses/ajax/student/' + $("#student_id").val();
                                },
                                type:"post",
                                data:{"_token":"{{csrf_token()}}"},
                                processResults:function(response){
                                    return {results: response}
                                },
                                delay:250
                        }
                    });
                    //{{--fill out the form data on selecting--}}
                    $('#course_level_modal').on('select2:select', function (e) {
                        var data = e.params.data;
                        $('#level_level_modal').val(null).empty();
                        $("#cost_change_level_modal").val(data["process_price"]);
                        calcRemainingChange_levelModal();
                        $("#level_level_modal").select2({
                            theme: 'bootstrap4',
                            placeholder: "Select A Level",
                            allowClear: true,
                            dropdownParent: "#change_level_modal",
                            data: data['course']['levels']
                        });
                        $("#level_level_modal").val(data['level_id']).trigger('change');
                    });
                    //{{--clear the form data on selection clear--}}
                    $('#course_level_modal').on('select2:clear', function (e) {
                        $('#level_level_modal').val(null).empty();
                    });
                    //{{--clear the form data on modal show--}}
                    $('#change_level_modal').on('show.bs.modal', function(event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var modal = $(this);
                        modal.find('form').trigger('reset');
                        $(".change_level-details").hide();
                        $('#course_level_modal').val(null).trigger('change');
                        $('#level_level_modal').val(null).trigger('change');
                    })
                    //{{--calc the remaining money on input in the paid field--}}
                    $(document).on("input", "#paid_money_change_level_modal", function() {
                        calcRemainingChange_levelModal();
                        
                    });
                    //{{--Submit new chosen level--}}
                    $("#level").submit(function (e) {
                        e.preventDefault();
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        var formData = new FormData(this);
                        /* {{--change the text of the submit button--}} */
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        var course_user = $("#course_level_modal").val();
                        $(this).attr("action", "{{route('change.student.course.level')}}/" + course_user);
                        //{{--submit day data--}}
                        $.ajax({
                            url: "{{route('change.student.course.level')}}/" + course_user,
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
                                        $("#student_points").val(Messages["student_points"]);
                                        $("#closeChangeLevelModal").click();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if (key == "receipt_link") {//{{--print receipt if existed--}}
                                        $("#print_receipt").attr("src", Messages['receipt_link']);
                                        $("#closeChangeLevelModal").click();
                                    }else if(key != "success" && key != "error" && key != "receipt_link" && key != "student_points"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    });
                    //{{--function o calculate the remaining money--}}
                    function calcRemainingChange_levelModal() {
                        var paid = $("#paid_money_change_level_modal").val();
                        var price = $("#cost_change_level_modal").val();
                        var converted_money = $("#converted_money_level_modal").val();
                        var remaining = price-paid - converted_money;
                        
                        if(remaining <= 0){
                            $("#remaining_money_change_level_modal").val("0");
                            $("#paid_money_change_level_modal").val(price - converted_money);
                        }else{
                            $("#remaining_money_change_level_modal").val(remaining);
                        }
                    }

                    $(document).on("click", "#requested_money_converter_level_modal", function () {
                        var submitButton = $("#requested_money_converter_level_modal");
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html( '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        $.ajax({
                            url: "{{route('points.converter')}}/" + $("#students_search").val() + "/" + $("#requested_money_level_modal").val(),
                            type: "post",
                            data: {
                                "process": "level_change",
                                "_token": "{{csrf_token()}}"
                            },
                            success: function (Messages) {
                                for (var key in Messages) {
                                    if (key == "success"){//{{--if there is no error--}}
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                        $("#converted_money_level_modal").val(Messages[key]);
                                        calcRemainingChange_levelModal();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if(key != "success" && key != "error" && key != "receipt_link"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    })
                //{{--############################# </Levels> ##################################--}}
            @endif

            @if($hasAbility['change_student_course_branch'])
                //{{--############################# <change_student_course_branch> ##################################--}}
                    $("#course_change_course_branch_modal").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Course",
                        allowClear: true,
                        dropdownParent: "#change_student_course_branch",
                        ajax: {
                                url: function () {
                                    return '/admincp/courses/ajax/student/' + $("#student_id").val();
                                },
                                type:"post",
                                data:{"_token":"{{csrf_token()}}"},
                                processResults:function(response){
                                    return {results: response}
                                },
                                delay:250
                        }
                    });

                    //{{--fill out the form data on selecting--}}
                    $('#course_change_course_branch_modal').on('select2:select', function (e) {
                        var data = e.params.data;
                        $("#branch_change_course_branch_modal").html('<option value="' + data['branch_id'] +'" selected>'+ data['branch']['name'] + '</option>').trigger('change');
                    });

                    //{{--initialize branches select2 in the change_student_course_branch modal--}}
                    $("#branch_change_course_branch_modal").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Branch",
                        allowClear: true,
                        dropdownParent: "#change_student_course_branch",
                        ajax: {
                            url: function (params) {
                                if(params.term == null){
                                    return '{{route("view.branches.ajax", ["search"=> "undefined"])}}';
                                }else{
                                    var term = params.term.trim();
                                    if(term == ""){
                                        return '{{route("view.branches.ajax", ["search"=> "undefined"])}}';
                                    }else{
                                        return '{{route("view.branches.ajax")}}/' + term;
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
                    
                    //{{--calc the remaining money on input in the paid field--}}
                    $(document).on("input", "#paid_money_change_course_branch_modal", function() {
                        calcRemainingChange_Course_BranchModal();
                    });
                    
                    //{{--Submit new chosen branch--}}
                    $("#change_student_course_branch_form").submit(function (e) {
                        e.preventDefault();
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        var formData = new FormData(this);
                        /* {{--change the text of the submit button--}} */
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        $(this).attr("action", "{{route('change.course.user.branch')}}");
                        //{{--submit day data--}}
                        $.ajax({
                            url: "{{route('change.course.user.branch')}}",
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
                                        $("#student_points").val(Messages["student_points"]);
                                        $("#closeChangeCourseBranchModal").click();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if (key == "receipt_link") {//{{--print receipt if existed--}}
                                        $("#print_receipt").attr("src", Messages['receipt_link']);
                                        $("#closeChangeCourseBranchModal").click();
                                    }else if(key != "success" && key != "error" && key != "receipt_link"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    });
                    
                    //{{--function to calculate the remaining money--}}
                    function calcRemainingChange_Course_BranchModal() {
                        var paid = $("#paid_money_change_course_branch_modal").val();
                        var price = $("#cost_change_course_branch_modal").val();
                        var converted_money = $("#converted_money_change_course_branch_modal").val();
                        var remaining = price-paid - converted_money;
                        if(remaining <= 0){
                            $("#remaining_money_change_course_branch_modal").val(0);
                            $("#paid_money_change_course_branch_modal").val(price - converted_money);
                        }else{
                            $("#remaining_money_change_course_branch_modal").val(remaining);
                        }

                    }

                    $(document).on("click", "#requested_money_converter_change_course_branch_modal", function () {
                        var submitButton = $("#requested_money_converter_change_course_branch_modal");
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html( '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        $.ajax({
                            url: "{{route('points.converter')}}/" + $("#students_search").val() + "/" + $("#requested_money_change_course_branch_modal").val(),
                            type: "post",
                            data: {
                                "process": "branch_change",
                                "_token": "{{csrf_token()}}"
                            },
                            success: function (Messages) {
                                for (var key in Messages) {
                                    if (key == "success"){//{{--if there is no error--}}
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                        $("#converted_money_change_course_branch_modal").val(Messages[key]);
                                        calcRemainingChange_Course_BranchModal();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if(key != "success" && key != "error" && key != "receipt_link"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    })
                //{{--############################# </change_student_course_branch> ##################################--}}
            @endif 
            
            @if($hasAbility['change_student_course_group'])
                //{{--############################# <Free_change_group> ##################################--}}
                    //{{--initialize free_change_group select2 in the free_change_groups modal--}}
                    $("#course_free_change_group_modal").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Course",
                        allowClear: true,
                        dropdownParent: "#free_change_group",
                        ajax: {
                                url: function () {
                                    return '/admincp/courses/ajax/student/' + $("#student_id").val();
                                },
                                type:"post",
                                data:{"_token":"{{csrf_token()}}"},
                                processResults:function(response){
                                    return {results: response}
                                },
                                delay:250
                        }
                    });
                    //{{--fill out the form data on selecting--}}
                    $('#course_free_change_group_modal').on('select2:select', function (e) {
                        var data = e.params.data;
                        $('#group_free_change_group_modal').val(null).empty();
                        $("#group_free_change_group_modal").select2({
                            theme: 'bootstrap4',
                            placeholder: "Select A Group",
                            allowClear: true,
                            data: data['course']['groups'],
                            dropdownParent: "#free_change_group",
                        });
                        //{{--select the current student's course group--}}
                        $("#group_free_change_group_modal").val(data['group_id']).trigger('change');
                    });
                    //{{--clear the form data on selection clear--}}
                    $('#course_free_change_group_modal').on('select2:clear', function (e) {
                        $('#group_free_change_group_modal').val(null).empty();
                    });
                    //{{--clear the form data on modal show--}}
                    $('#free_change_group').on('show.bs.modal', function(event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var modal = $(this);
                        modal.find('form').trigger('reset');
                        $("#group_free_change_group_modal").select2({
                            theme: 'bootstrap4',
                            placeholder: "Select A Group",
                            allowClear: true,
                            dropdownParent: "#free_change_group",
                        });
                        $('#course_free_change_group_modal').val(null).trigger('change');
                        $('#group_free_change_group_modal').val(null).trigger('change');
                        $('#group_free_change_group_modal').val(null).empty();
                    })
                    //{{--Submit new chosen group--}}
                    $("#free_group_change_form").submit(function (e) {
                        e.preventDefault();
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        var formData = new FormData(this);
                        /* {{--change the text of the submit button--}} */
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        var course_user = $("#course_free_change_group_modal").val();
                        $(this).attr("action", "{{route('change.student.course.group')}}/" + course_user + "/free");
                        //{{--submit day data--}}
                        $.ajax({
                            url: "{{route('change.student.course.group')}}/" + course_user + "/free",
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
                                        $("#free_change_group").click();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if (key == "receipt_link") {//{{--print receipt if existed--}}
                                        $("#print_receipt").attr("src", Messages['receipt_link']);
                                        $("#free_change_group").click();
                                    }else if(key != "success" && key != "error" && key != "receipt_link"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    });
                    
                //{{--############################# </Free_change_group> ##################################--}}

                //{{--############################# <change_group> ##################################--}}
                    //{{--initialize change_group select2 in the free_change_groups modal--}}
                    $("#course_change_group_modal").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Course",
                        allowClear: true,
                        dropdownParent: "#change_group",
                        ajax: {
                                url: function () {
                                    return '/admincp/courses/ajax/student/' + $("#student_id").val();
                                },
                                type:"post",
                                data:{"_token":"{{csrf_token()}}"},
                                processResults:function(response){
                                    return {results: response}
                                },
                                delay:250
                        }
                    });
                    //{{--fill out the form data on selecting--}}
                    $('#course_change_group_modal').on('select2:select', function (e) {
                        var data = e.params.data;
                        $('#group_change_group_modal').val(null).empty();
                        $("#group_change_group_modal").select2({
                            theme: 'bootstrap4',
                            placeholder: "Select A Group",
                            allowClear: true,
                            dropdownParent: "#change_group",
                            data: data['course']['groups']
                        });
                        //{{--select the currents student's course group--}}
                        $("#group_change_group_modal").val(data['group_id']).trigger('change');
                    });
                    //{{--clear the form data on selection clear--}}
                    $('#course_change_group_modal').on('select2:clear', function (e) {
                        $('#group_change_group_modal').val(null).empty();
                    });
                    //{{--clear the form data on modal show--}}
                    $('#change_group').on('show.bs.modal', function(event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var modal = $(this);
                        modal.find('form').trigger('reset');
                        $("#group_change_group_modal").select2({
                            theme: 'bootstrap4',
                            placeholder: "Select A Group",
                            allowClear: true,
                            dropdownParent: "#change_group",
                        });
                        $('#course_change_group_modal').val(null).trigger('change');
                        $('#group_change_group_modal').val(null).trigger('change');
                        $('#group_change_group_modal').val(null).empty();
                    })
                    //{{--calc the remaining money on input in the paid field--}}
                    $(document).on("input", "#paid_money_change_group_modal", function() {
                        calcRemainingChange_GroupModal();
                    }); 
                    //{{--Submit new chosen level--}}
                    $("#group_change_form").submit(function (e) {
                        e.preventDefault();
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        var formData = new FormData(this);
                        /* {{--change the text of the submit button--}} */
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        var course_user = $("#course_change_group_modal").val();
                        $(this).attr("action", "{{route('change.student.course.group')}}/" + course_user + "/paid");
                        //{{--submit day data--}}
                        $.ajax({
                            url: "{{route('change.student.course.group')}}/" + course_user + "/paid",
                            type: "post",
                            data: formData,
                            contentType:false,
                            processData:false,
                            success: function (Messages) {
                                for (var key in Messages) {
                                    if (key == "success"){//{{--if there is no error--}}
                                        //toastr.success(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                        $("#closeChangeGroupModal").click();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if (key == "receipt_link") {//{{--print receipt if existed--}}
                                        $("#print_receipt").attr("src", Messages['receipt_link']);
                                        $("#closeChangeGroupModal").click();
                                    }else if(key != "success" && key != "error" && key != "receipt_link"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    });
                    //{{--function to calculate the remaining money--}}
                    function calcRemainingChange_GroupModal() {
                        var paid = $("#paid_money_change_group_modal").val();
                        var price = $("#cost_change_group_modal").val();
                        var remaining = price-paid;
                        if(remaining <= 0){
                            $("#remaining_money_change_group_modal").val(0);
                            $("#paid_money_change_group_modal").val(price);
                        }else{
                            $("#remaining_money_change_group_modal").val(remaining);
                        }
                    }
                //{{--############################# </change_group> ##################################--}}
            @endif

            @if($hasAbility['postpone_student_course'])
                //{{--############################# <paid_postpone_student_course> ##################################--}}
                    //{{--initialize course_postpone_student_course select2 in the course_postpone_student_course modal--}}
                    $("#course_postpone_student_course").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Course",
                        allowClear: true,
                        dropdownParent: "#postpone_student_course",
                        ajax: {
                                url: function () {
                                    return '/admincp/courses/ajax/student/' + $("#student_id").val();
                                },
                                type:"post",
                                data:{"_token":"{{csrf_token()}}"},
                                processResults:function(response){
                                    return {results: response}
                                },
                                delay:250
                        }
                    });

                    //{{--initialize_tempusdominus-datetime-picker --}}
                        $('#postpone_date').datetimepicker({
                            format: 'YYYY-MM-DD',
                            date: moment().startOf('day'),
                            minDate: moment().startOf('day')
                        });

                        $("#postpone_date").on("change.datetimepicker",function(e){
                            var postponedate = e.date;
                            var today = moment().startOf('day');
                            var days = postponedate.diff(today, 'days');
                            $("#days_postpone_student_course_modal").val(days);
                            calcRemainingPostpone_student_courseModal();
                        });

                    //{{--############################# </initialize_tempusdominus-datetime-picker> #############################--}}
                    
                    //{{--clear the form data on modal show--}}
                    $('#postpone_student_course').on('show.bs.modal', function(event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var modal = $(this);
                        modal.find('form').trigger('reset');
                        $('#course_postpone_student_course').val(null).trigger('change');
                    })
                    
                    //{{--Submit postpone data--}}
                    $("#postpone_student_course_form").submit(function (e) {
                        e.preventDefault();
                        var course_user = $("#course_postpone_student_course").val();
                        if (!course_user){
                            return toastr.error("Select the course.");
                        }
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        var formData = new FormData(this);
                        /* {{--change the text of the submit button--}} */
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        
                        $(this).attr("action", "{{route('postpone.course.user', ['type' => 'paid'])}}/" + course_user);
                        //{{--submit postpone data--}}
                        $.ajax({
                            url: "{{route('postpone.course.user' , ['type' => 'paid'])}}/" + course_user,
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
                                        $("#closePostponeStudentCourseModal").click();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if (key == "receipt_link") {//{{--print receipt if existed--}}
                                        $("#print_receipt").attr("src", Messages['receipt_link']);
                                        $("#closePostponeStudentCourseModal").click();
                                    }else if(key != "success" && key != "error" && key != "receipt_link"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    });

                    //{{--calc the remaining money on input in the paid field--}}
                    $(document).on("input", "#paid_money_postpone_student_course_modal, #days_postpone_student_course_modal", function() {
                        calcRemainingPostpone_student_courseModal();
                    });

                    //{{--function to calculate the remaining money of postpone_student_course modal--}}
                    function calcRemainingPostpone_student_courseModal() {
                        var paid = $("#paid_money_postpone_student_course_modal").val();
                        var price = $("#cost_postpone_student_course_modal").val() * $("#days_postpone_student_course_modal").val();
                        var remaining = price-paid;
                        if(remaining < 0){
                            $("#remaining_money_postpone_student_course_modal").val(0);
                            $("#paid_money_postpone_student_course_modal").val(price);
                        }else{
                            $("#remaining_money_postpone_student_course_modal").val(remaining);
                        }
                    }
                //{{--############################# </paid_postpone_student_course> ##################################--}}

                //{{--############################# <free_postpone_student_course> ##################################--}}
                    //{{--initialize course_postpone_student_course select2 in the course_postpone_student_course modal--}}
                    $("#free_course_postpone_student_course").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Course",
                        allowClear: true,
                        dropdownParent: "#free_postpone_student_course",
                        ajax: {
                                url: function () {
                                    return '/admincp/courses/ajax/student/' + $("#student_id").val();
                                },
                                type:"post",
                                data:{"_token":"{{csrf_token()}}"},
                                processResults:function(response){
                                    return {results: response}
                                },
                                delay:250
                        }
                    });

                    //{{--initialize_tempusdominus-datetime-picker --}}
                        $('#free_postpone_date').datetimepicker({
                            format: 'YYYY-MM-DD',
                            date: moment().startOf('day'),
                            minDate: moment().startOf('day')
                        });

                    //{{--############################# </initialize_tempusdominus-datetime-picker> #############################--}}
                    
                    //{{--clear the form data on modal show--}}
                    $('#free_postpone_student_course').on('show.bs.modal', function(event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var modal = $(this);
                        modal.find('form').trigger('reset');
                        $('#free_course_postpone_student_course').val(null).trigger('change');
                    })
                    
                    //{{--Submit postpone data--}}
                    $("#free_postpone_student_course_form").submit(function (e) {
                        e.preventDefault();
                        var course_user = $("#free_course_postpone_student_course").val();
                        if (!course_user){
                            return toastr.error("Select the course.");
                        }
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        var formData = new FormData(this);
                        /* {{--change the text of the submit button--}} */
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        
                        $(this).attr("action", "{{route('postpone.course.user', ['type' => 'free'])}}/" + course_user);
                        //{{--submit postpone data--}}
                        $.ajax({
                            url: "{{route('postpone.course.user', ['type' => 'free'])}}/" + course_user,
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
                                        $("#freeClosePostponeStudentCourseModal").click();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if (key == "receipt_link") {//{{--print receipt if existed--}}
                                        $("#print_receipt").attr("src", Messages['receipt_link']);
                                        $("#freeClosePostponeStudentCourseModal").click();
                                    }else if(key != "success" && key != "error" && key != "receipt_link"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    });
                //{{--############################# </free_postpone_student_course> ##################################--}}
            @endif

            @if($hasAbility['rejoin_student_course'])
                //{{--############################# <rejoin_student_course> ##################################--}}
                    //##########{{--course_rejoin_student_course select2--}}############
                    $("#course_rejoin_student_course").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Course",
                        allowClear: true,
                        dropdownParent: "#rejoin_student_course",
                        ajax: {
                                url: function () {
                                    return '/admincp/courses/ajax/student/' + $("#student_id").val();
                                },
                                type:"post",
                                data:{"_token":"{{csrf_token()}}"},
                                processResults:function(response){
                                    return {results: response}
                                },
                                delay:250
                        }
                    });
                    $('#course_rejoin_student_course').on('select2:select', function (e) {
                        var data = e.params.data;
                        if(data['state'] == "postponed"){
                            $("#cost_rejoin_student_course_modal").val("0");
                        }else if(data['state'] == "expelled"){
                            $("#cost_rejoin_student_course_modal").val({{$site_settings->rejoin_course_price}});
                        }
                        
                        $("#paid_money_rejoin_student_course_modal").val("0");
                        $(".rejoin-details").show();
                        calcRemainingRejoin_student_courseModal();
                    });
                    
                    //{{--clear the form data on selection clear--}}
                    $('#course_rejoin_student_course').on('select2:clear', function (e) {
                        $(".rejoin-details").hide();
                    });
                    //##########{{-- End course_rejoin_student_course select2--}}############

                    //{{--clear the form data on modal show--}}
                    $('#rejoin_student_course').on('show.bs.modal', function(event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var modal = $(this);
                        modal.find('form').trigger('reset');
                        $(".rejoin-details").hide();
                        $('#course_rejoin_student_course').val(null).trigger('change');
                    })

                    //{{--Submit postpone data--}}
                    $("#rejoin_student_course_form").submit(function (e) {
                        e.preventDefault();
                        var course_user = $("#course_rejoin_student_course").val();
                        if (!course_user){
                            return toastr.error("Select The Course.");
                        }
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        var formData = new FormData(this);
                        /* {{--change the text of the submit button--}} */
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        
                        $(this).attr("action", "{{route('rejoin.course.user')}}/" + course_user);
                        //{{--submit postpone data--}}
                        $.ajax({
                            url: "{{route('rejoin.course.user')}}/" + course_user,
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
                                        $("#closeRejoinStudentCourseModal").click();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if (key == "receipt_link") {//{{--print receipt if existed--}}
                                        $("#print_receipt").attr("src", Messages['receipt_link']);
                                        $("#closeRejoinStudentCourseModal").click();
                                    }else if(key != "success" && key != "error" && key != "receipt_link"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    });

                    //{{--calc the remaining money on input in the paid field--}}
                    $(document).on("input", "#paid_money_rejoin_student_course_modal, #days_rejoin_student_course_modal", function() {
                        calcRemainingRejoin_student_courseModal();
                    });

                    //{{--function to calculate the remaining money of postpone_student_course modal--}}
                    function calcRemainingRejoin_student_courseModal() {
                        var paid = $("#paid_money_rejoin_student_course_modal").val();
                        var price = $("#cost_rejoin_student_course_modal").val();
                        var remaining = price-paid;
                        if(remaining <= 0){
                            $("#remaining_money_rejoin_student_course_modal").val(0);
                            $("#paid_money_rejoin_student_course_modal").val(price);
                        }else{
                            $("#remaining_money_rejoin_student_course_modal").val(remaining);
                        }
                    }
                //{{--############################# </rejoin_student_course> ##################################--}}

            @endif 
            
            @if($hasAbility['follow_up'])
                //{{--############################# <follow_up> ##################################--}}
                    
                    //{{--clear the form data on modal show--}}
                    $('#follow_up_modal').on('show.bs.modal', function(event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var modal = $(this);
                        modal.find('form').trigger('reset');
                    })

                    //{{--Submit postpone data--}}
                    $("#follow_up_form").submit(function (e) {
                        e.preventDefault();
                        
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        var formData = new FormData(this);
                        /* {{--change the text of the submit button--}} */
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        $(this).attr("action", "{{route('follow.student.up')}}/" + $("#students_search").val());
                        //{{--submit postpone data--}}
                        $.ajax({
                            url: "{{route('follow.student.up')}}/" + $("#students_search").val(),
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
                                        $("#closeFollowUpModal").click();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if(key != "success" && key != "error"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    });
                //{{--############################# </follow_up> ##################################--}}

            @endif

            @if($hasAbility['reserve_student_exam'])
                //{{--############################# <Exams> ##################################--}}
                    //{{--initialize student courses select2 in the exams modal--}}
                    $("#course_reserve_exam_modal").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Course",
                        allowClear: true,
                        dropdownParent: "#reserve_exam_modal",
                        ajax: {
                                url: function () {
                                    return '/admincp/courses/ajax/student/' + $("#student_id").val();
                                },
                                type:"post",
                                data:{"_token":"{{csrf_token()}}"},
                                processResults:function(response){
                                    return {results: response}
                                },
                                delay:250
                        }
                    });
                    //{{--fill out the form data on selecting--}}
                    $('#course_reserve_exam_modal').on('select2:select', function (e) {
                        var data = e.params.data;
                        $('#quiz_reserve_exam_modal').val(null).empty();
                        $("#quiz_reserve_exam_modal").select2({
                            theme: 'bootstrap4',
                            placeholder: "Select A Quiz",
                            allowClear: true,
                            dropdownParent: "#reserve_exam_modal",
                            ajax: {
                                url: function (params) {
                                    if(params.term == null){
                                        return '/admincp/quizzes/course/' + data["course_id"] + "/paid/undefined";
                                    }else{
                                        var term = params.term.trim();
                                        if(term == ""){
                                            return '/admincp/quizzes/course/' + data["course_id"] + "/paid/undefined";
                                        }else{
                                            return '/admincp/quizzes/course/' + data["course_id"] + "/paid/" + term;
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
                    });
                    $("#quiz_reserve_exam_modal").on('select2:select', function (e) {
                        var data = e.params.data;
                        $("#cost_reserve_exam_modal").val(data['price']);
                        calcRemainingReserve_ExamModal();
                    });
                    //{{--clear the form data on selection clear--}}
                    $('#course_reserve_exam_modal').on('select2:clear', function (e) {
                        $('#quiz_reserve_exam_modal').val(null).empty();
                    });
                    //{{--clear the form data on modal show--}}
                    $('#reserve_exam_modal').on('show.bs.modal', function(event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var modal = $(this);
                        modal.find('form').trigger('reset');
                        $('#course_reserve_exam_modal').val(null).trigger('change');
                        $('#quiz_reserve_exam_modal').val(null).trigger('change');
                    })
                    //{{--calc the remaining money on input in the paid field--}}
                    $(document).on("input", "#paid_money_reserve_exam_modal", function() {
                        calcRemainingReserve_ExamModal();
                        
                    });
                    //{{--Submit new chosen level--}}
                    $("#exam").submit(function (e) {
                        e.preventDefault();
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        var formData = new FormData(this);
                        /* {{--change the text of the submit button--}} */
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        var quiz_id = $("#quiz_reserve_exam_modal").val();
                        $(this).attr("action", "{{route('reserve.quiz')}}/" + quiz_id);
                        //{{--submit day data--}}
                        $.ajax({
                            url: "{{route('reserve.quiz')}}/" + quiz_id,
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
                                        $("#closeReserveExamModal").click();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if (key == "receipt_link") {//{{--print receipt if existed--}}
                                        $("#print_receipt").attr("src", Messages['receipt_link']);
                                        $("#closeReserveExamModal").click();
                                    }else if(key != "success" && key != "error" && key != "receipt_link"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    });
                    //{{--function o calculate the remaining money--}}
                    function calcRemainingReserve_ExamModal() {
                        var paid = $("#paid_money_reserve_exam_modal").val();
                        var price = $("#cost_reserve_exam_modal").val();
                        var remaining = price-paid;
                        
                        if(remaining <= 0){
                            $("#remaining_money_reserve_exam_modal").val("0");
                            $("#paid_money_reserve_exam_modal").val(price);
                        }else{
                            $("#remaining_money_reserve_exam_modal").val(remaining);
                        }
                    }
                //{{--############################# </Exams> ##################################--}}
            @endif
            @if($hasAbility['issue_books'])
                //{{--############################# <issue_books> ##################################--}}
                    //##########{{--course_books_modal select2--}}############
                    $("#course_books_modal").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Course",
                        allowClear: true,
                        ajax: {
                                url: function (params) {
                                    if(params.term == null){
                                        return '/admincp/courses/ajax/student/' + $("#student_id").val() + '/undefined';
                                    }else{
                                        var term = params.term.trim();
                                        if(term == ""){
                                            return '/admincp/courses/ajax/student/' + $("#student_id").val() + '/undefined';
                                        }else{
                                            return "/admincp/courses/ajax/student/" + $("#student_id").val() + '/' +term;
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
                    $('#course_books_modal').on('select2:select', function (e) {
                        var data = e.params.data;
                        //{{--delete old data and fill books_select2 with the new data--}}
                        $('#book_books_modal').val(null).empty();
                        $("#book_books_modal").select2({
                            theme: 'bootstrap4',
                            placeholder: "Select A Book",
                            allowClear: true,
                            data: data['course']['books']
                        });
                        $('#book_books_modal').val(null).trigger('change') //in order not to select the first item automatically
                        $("#paid_money_books_modal").val("0");
                        calcRemainingBooksModal();
                    });
                    
                    //{{--clear the form data on selection clear--}}
                    $('#course_books_modal').on('select2:clear', function (e) {
                        $('#book_books_modal').val(null).empty();
                    });
                    //##########{{-- End course_books_modal select2--}}############

                    //##########{{-- book_books_modal select2--}}############
                    $("#book_books_modal").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Book",
                        allowClear: true
                    });
                    $('#book_books_modal').on('select2:select', function (e) {
                        var data = e.params.data;
                        $("#cost_books_modal").val(data['price']);
                    });
                    $('#book_books_modal').on('select2:clear', function (e) {
                        var data = e.params.data;
                        $("#cost_books_modal").val("0");
                    });
                    //##########{{-- End book_books_modal select2--}}############


                    //{{--clear the form data on modal show--}}
                    $('#books_modal').on('show.bs.modal', function(event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var modal = $(this);
                        modal.find('form').trigger('reset');
                        $('#course_books_modal').val(null).trigger('change');
                        $('#book_books_modal').val(null).trigger('change');
                        $('#book_books_modal').val(null).empty();
                    })

                    //{{--Submit postpone data--}}
                    $("#books_form").submit(function (e) {
                        e.preventDefault();
                        var course_user = $("#course_books_modal").val();
                        if (!course_user){
                            return toastr.error("Select The Course.");
                        }
                        var book = $("#book_books_modal").val();
                        if (!book){
                            return toastr.error("Select The Book.");
                        }
                        //{{--check the number of copies--}}
                        var book_available_copies = $('#book_books_modal').select2('data')[0]['copies_number'];
                        if (book_available_copies <= 0){
                            var proceed = confirm("There are no copies available of this book. Proceeding will mark the book 'unissued' to the student.<br> Are you sure you want to proceed?");
                            if (!proceed){
                                return void(0);
                            }
                        }

                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        var formData = new FormData(this);
                        /* {{--change the text of the submit button--}} */
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        
                        $(this).attr("action", "/admincp/books/sell/"+book+ "/to/" + course_user);
                        //{{--submit postpone data--}}
                        $.ajax({
                            url: "/admincp/books/sell/"+book+ "/to/" + course_user,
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
                                        $("#closeBookModal").click();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if (key == "receipt_link") {//{{--print receipt if existed--}}
                                        $("#print_receipt").attr("src", Messages['receipt_link']);
                                        $("#closeBookModal").click();
                                    }else if(key != "success" && key != "error" && key != "receipt_link"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    });

                    //{{--calc the remaining money on input in the paid field--}}
                    $(document).on("input", "#paid_money_books_modal", function() {
                        calcRemainingBooksModal();
                    });

                    //{{--function to calculate the remaining money of postpone_student_course modal--}}
                    function calcRemainingBooksModal() {
                        var paid = $("#paid_money_books_modal").val();
                        var price = $("#cost_books_modal").val();
                        var remaining = price-paid;
                        if(remaining <= 0){
                            $("#remaining_money_books_modal").val(0);
                            $("#paid_money_books_modal").val(price);
                        }else{
                            $("#remaining_money_books_modal").val(remaining);
                        }
                    }
                //{{--############################# </issue_books> ##################################--}}
            @endif

            @if($hasAbility['apply_offers'])
                //{{--initialize change_group select2 in the free_change_groups modal--}}
                $("#course_offers_modal").select2({
                    theme: 'bootstrap4',
                    placeholder: "Select A Course",
                    allowClear: true,
                    dropdownParent: "#offers_modal",
                    ajax: {
                            url: function () {
                                return '/admincp/courses/ajax/student/' + $("#student_id").val();
                            },
                            type:"post",
                            data:{"_token":"{{csrf_token()}}"},
                            processResults:function(response){
                                return {results: response}
                            },
                            delay:250
                    }
                });
                //{{--fill out the form data on selecting--}}
                $('#course_offers_modal').on('select2:select', function (e) {
                    var data = e.params.data;
                    $('#offers_select').val(null).empty();
                    $("#offers_select").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select An Offer",
                        allowClear: true,
                        dropdownParent: "#offers_modal",
                        ajax: {
                            url: function (params) {
                                if(params.term == null){
                                    return '/admincp/courses/' + data['course_id'] + '/offers/ajax/undefined';
                                }else{
                                    var term = params.term.trim();
                                    if(term == ""){
                                        return '/admincp/courses/' + data['course_id'] + '/offers/ajax/undefined';
                                    }else{
                                        return '/admincp/courses/' + data['course_id'] + '/offers/ajax/'+ term +'';
                                    }
                                }
                            },
                            type:"post",
                            data: {
                                "_token": '{{csrf_token()}}'
                            },
                            processResults:function(response){
                                return {results: response}
                            },
                            delay:250
                        }
                    });
                });
                //{{--clear the form data on selection clear--}}
                $('#course_offers_modal').on('select2:clear', function (e) {
                    $('#offers_select').val(null).empty();
                    $("#offers_select").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select An Offer",
                        allowClear: true,
                        dropdownParent: "#offers_modal",
                        ajax: {
                            url: '{{route("post.empty.array")}}',
                            type:"post",
                            data: {
                                "_token": '{{csrf_token()}}'
                            },
                            processResults:function(response){
                                return {results: response}
                            },
                            delay:250
                        }
                    });
                });
                $('#offers_select').on('select2:select', function (e) {
                    var data = e.params.data;
                    console.log(data);
                    $("#cost_offers_modal").val(data["price"]);
                    calcRemainingOffersModal();
                });
                //{{--clear the form data on modal show--}}
                $('#offers_modal').on('show.bs.modal', function(event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var modal = $(this);
                    modal.find('form').trigger('reset');
                    
                    $('#course_offers_modal').val(null).trigger('change');
                    $('#offers_select').val(null).empty().trigger('change');
                })
                //{{--calc the remaining money on input in the paid field--}}
                $(document).on("input", "#paid_money_offers_modal", function() {
                    calcRemainingOffersModal();
                }); 
                //{{--Submit new chosen level--}}
                $("#offers_form").submit(function (e) {
                    e.preventDefault();
                    var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                    var formData = new FormData(this);
                    /* {{--change the text of the submit button--}} */
                    submitButton.prop( 'disabled', true );
                    var buttonText = submitButton.text();
                    submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                    var course_user = $("#course_offers_modal").val();
                    $(this).attr("action", "{{route('apply.course.offer')}}/" + course_user);
                    //{{--submit day data--}}
                    $.ajax({
                        url: "{{route('apply.course.offer')}}/" + course_user ,
                        type: "post",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function (Messages) {
                            for (var key in Messages) {
                                if (key == "success"){//{{--if there is no error--}}
                                    //toastr.success(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                    $("#closeOffersModal").click();
                                }else if (key == "error") {//{{--if there is a handeled error--}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                }else if (key == "receipt_link") {//{{--print receipt if existed--}}
                                    $("#print_receipt").attr("src", Messages['receipt_link']);
                                    $("#closeOffersModal").click();
                                }else if(key != "success" && key != "error" && key != "receipt_link"){//{{--if there is another validation error or an unhandeled one--}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                }
                            }
                        },
                        error:function (Messages) {
                            toastr.error("Process Failed!");
                            submitButton.prop( 'disabled', false );
                            submitButton.html(buttonText);
                        }

                    });
                });
                //{{--function to calculate the remaining money--}}
                function calcRemainingOffersModal() {
                    var paid = $("#paid_money_offers_modal").val();
                    var price = $("#cost_offers_modal").val();
                    var remaining = price-paid;
                    if(remaining <= 0){
                        $("#remaining_money_offers_modal").val(0);
                        $("#paid_money_offers_modal").val(price);
                    }else{
                        $("#remaining_money_offers_modal").val(remaining);
                    }
                }
            @endif

            @if($hasAbility['issue_certificates'])
                //{{--############################# <certificates> ##################################--}}
                    //{{--initialize change_level select2 in the levels modal--}}
                    $("#certificates").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Certificate",
                        allowClear: true,
                        dropdownParent: "#certificate_modal",
                        ajax: {
                            url: function (params) {
                                if(params.term == null){
                                    return '{{route("view.certificates.ajax")}}/undefined';
                                }else{
                                    var term = params.term.trim();
                                    if(term == ""){
                                        return '{{route("view.certificates.ajax")}}/undefined';
                                    }else{
                                        return '{{route("view.certificates.ajax")}}/' + term;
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
                    $('#issuance_date').datetimepicker({
                        format: 'YYYY-MM-DD',
                        date: moment().startOf('day')
                    });
                    //{{--fill out the form data on selecting--}}
                    $('#certificates').on('select2:select', function (e) {
                        var data = e.params.data;
                        $("#cost_certificate_modal").val(data["price"]);
                        $(".certificate-details").show();
                        $("#paid_money_certificate_modal").val("0");
                        $("#requested_money_certificate_modal").val("0");
                        $("#converted_money_certificate_modal").val("0");
                        calcRemainingCertificateModal();
                        $("#student_name_certificate_modal").val($("#student_name").val());
                        $("#student_phone_certificate_modal").val($("#student_phone").val());

                    });
                    //{{--clear the form data on selection clear--}}
                    $('#certificates').on('select2:clear', function (e) {
                        $(".certificate-details").hide();
                    });
                    //{{--clear the form data on modal show--}}
                    $('#certificate_modal').on('show.bs.modal', function(event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var modal = $(this);
                        modal.find('form').trigger('reset');
                        $("#issuance_date").datetimepicker('date', moment().startOf('day'));
                        $(".certificate-details").hide();
                        $('#certificates').val(null).trigger('change');
                        $(".dropify-clear").trigger("click")
                    })
                    //{{--calc the remaining money on input in the paid field--}}
                    $(document).on("input", "#paid_money_certificate_modal", function() {
                        calcRemainingCertificateModal();
                    });
                    //{{--Submit Certificate form--}}
                    $("#certificate_form").submit(function (e) {
                        e.preventDefault();
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        var formData = new FormData(this);
                        /* {{--change the text of the submit button--}} */
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        var certificate_id = $("#certificates").val();
                        var student_id = $("#students_search").val();
                        var url = "/admincp/certificates/reserve/" + certificate_id +"/to/" + student_id
                        $(this).attr("action", url);
                        //{{--submit day data--}}
                        $.ajax({
                            url: url,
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
                                        $("#student_points").val(Messages["student_points"]);
                                        $("#closeCertificateModal").click();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if (key == "receipt_link") {//{{--print receipt if existed--}}
                                        $("#print_receipt").attr("src", Messages['receipt_link']);
                                        $("#closeCertificateModal").click();
                                    }else if(key != "success" && key != "error" && key != "receipt_link" && key != "student_points"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    });
                    //{{--function o calculate the remaining money--}}
                    function calcRemainingCertificateModal() {
                        var paid = $("#paid_money_certificate_modal").val();
                        var price = $("#cost_certificate_modal").val();
                        var converted_money = $("#converted_money_certificate_modal").val();
                        var remaining = price-paid - converted_money;
                        
                        if(remaining <= 0){
                            $("#remaining_money_certificate_modal").val("0");
                            $("#paid_money_certificate_modal").val(price - converted_money);
                        }else{
                            $("#remaining_money_certificate_modal").val(remaining);
                        }
                    }

                    $(document).on("click", "#requested_money_converter_certificate_modal", function () {
                        var submitButton = $("#requested_money_converter_certificate_modal");
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html( '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        $.ajax({
                            url: "{{route('points.converter')}}/" + $("#students_search").val() + "/" + $("#requested_money_certificate_modal").val(),
                            type: "post",
                            data: {
                                "process": "certificate_reservation",
                                "id": $('#certificates').val(),
                                "_token": "{{csrf_token()}}"
                            },
                            success: function (Messages) {
                                for (var key in Messages) {
                                    if (key == "success"){//{{--if there is no error--}}
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                        $("#converted_money_certificate_modal").val(Messages[key]);
                                        calcRemainingCertificateModal();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if(key != "success" && key != "error" && key != "receipt_link"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error:function (Messages) {
                                toastr.error("Process Failed!");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    })
                //{{--############################# </certificates> ##################################--}}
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
