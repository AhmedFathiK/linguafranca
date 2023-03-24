<?php

use App\Http\Controllers\Admin\AccountingController;
use App\Http\Controllers\Admin\AttendanceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CoursesController;
use App\Http\Controllers\Admin\LevelsController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\LessonsController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\DictionariesController;
use App\Http\Controllers\Admin\GroupsController;
use App\Http\Controllers\Admin\GroupsTimelineController;
use App\Http\Controllers\Admin\QuestionsController;
use App\Http\Controllers\Admin\QuizzesController;
use App\Http\Controllers\Admin\ReceiptsController;
use App\Http\Controllers\Admin\VocabController;
use App\Http\Controllers\Admin\VouchersController;
use App\Http\Controllers\Admin\BooksController;
use App\Http\Controllers\Admin\BranchesController;
use App\Http\Controllers\Admin\CertificatesController;
use App\Http\Controllers\Admin\CoursesPackagesController;
use App\Http\Controllers\Admin\GrammarRulesController;
use App\Http\Controllers\Admin\LeadsController;
use App\Http\Controllers\Admin\OffersController;
use App\Http\Controllers\Admin\SiteSettingsController;
use App\Http\Controllers\Admin\StudentsReportsController;
use GuzzleHttp\Middleware;
use Illuminate\Auth\Access\Gate;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//AdminCP Routes
Route::group(['middleware' => ['controlPanel', 'auth']], function () {
    
        Route::get('/migrate', function () {
            if(userDetails('logged','role')['authority'] == 1){
                Artisan::call('migrate',['--force' => true]);
                return "All is done";
            }
        });
    

    //dashboard
    Route::get('/admincp', [DashboardController::class, 'getStatistics'])->name('dashboard');

    ###################################### Quizzes #######################################
    Route::group(['prefix' => 'admincp/quizzes'], function () {
        Route::get('/', [QuizzesController::class, 'index'])->name('view.quizzes');
        Route::post('/course/{course}/{type}/{search?}', [QuizzesController::class, 'getQuizzesAjax'])->name('get.quizzes.ajax');
        Route::post('/reserve-quiz/{quiz?}', [QuizzesController::class, 'reserveQuiz'])->name('reserve.quiz');
        Route::get('/create', [QuizzesController::class, 'create'])->name('create.quiz');
        Route::post('/', [QuizzesController::class, 'store'])->name('store.quiz');
        Route::get('/{quiz}', [QuizzesController::class, 'show'])->name('show.quiz');
        Route::get('/{quiz}/edit', [QuizzesController::class, 'edit'])->name('edit.quiz');
        Route::patch('/{quiz}', [QuizzesController::class, 'update'])->name('update.quiz');
        Route::post('/{quiz}/sections/{search?}', [QuizzesController::class, 'getQuizSectionsAjax'])->name('get.quiz.sections');
        Route::post('/{quiz}/add-section', [QuizzesController::class, 'storeQuizSection'])->name('store.quiz.section');
        Route::delete('/{quiz}/delete-section', [QuizzesController::class, 'deleteQuizSection'])->name('delete.quiz.section');
        Route::post('/{quiz}/questions', [QuizzesController::class, 'getQuizQuestionsAjax'])->name('get.quiz.questions.ajax');
        Route::patch('/{quiz}/questions/change-section', [QuizzesController::class, 'bulkQuestionsSectionChange'])->name('bulk.quiz.questions.section.change');
        Route::post('/{quiz}/questions-with-all-other-questions/{section?}', [QuizzesController::class, 'showQuestionsSortedByQuestionsAddedToQuiz'])->name('get.quiz.questions.with.all.other.questions');
        Route::delete('/{quiz}', [QuizzesController::class, 'destroy'])->name('delete.quiz');
        Route::patch('/{student_quiz?}/addon-marks', [QuizzesController::class, 'updateStudentQuizAddonMarks'])->name('update.student.quiz.addon.marks');
        Route::patch('/{student_quiz?}/update-state/{state}', [QuizzesController::class, 'updateStudentQuizState'])->name('update.student.quiz.state');
        Route::post('/{quiz}/question/{question}/{section?}', [QuizzesController::class, 'addOrRemoveQestionsToQuiz'])->name('add.quiz.question');
    });
    ###################################### End Quizzes #######################################

    ###################################### Questions #######################################
    Route::group(['prefix' => 'admincp/dictionaries/{dictionary}/questions'], function () {
        Route::get('/', [QuestionsController::class, 'index'])->name('view.questions');
        Route::post('/ajax', [QuestionsController::class, 'getQuestionsByAjax'])->name('view.questions.ajax');
        Route::post('/ajax/get/{question?}', [QuestionsController::class, 'getQuestionByIdByAjax'])->name('get.question.ajax');
        Route::get('/create', [QuestionsController::class, 'create'])->name('create.question');
        Route::post('/', [QuestionsController::class, 'store'])->name('store.question');
        Route::get('/{question}', [QuestionsController::class, 'show'])->name('show.question');
        Route::patch('/{question?}', [QuestionsController::class, 'update'])->name('update.question');
        Route::delete('/{question}', [QuestionsController::class, 'destroy'])->name('delete.question');
    });
    Route::post('/tags/ajax/{search?}', [QuestionsController::class, 'getTagsByAjax'])->name('view.tags.ajax');

    ###################################### End Questions #######################################

    ###################################### Dictionaries #######################################
    Route::group(['prefix' => 'admincp/dictionaries'], function () {
        Route::get('/', [DictionariesController::class, 'index'])->name('view.dictionaries');
        Route::get('/create', [DictionariesController::class, 'create'])->name('create.dictionary');
        Route::post('/', [DictionariesController::class, 'store'])->name('store.dictionary');
        Route::get('/{dictionary}', [DictionariesController::class, 'show'])->name('show.dictionary');
        Route::post('/{dictionary}', [DictionariesController::class, 'getDictionaryVocabByAjax'])->name('show.dictionary.vocab.ajax');
        Route::get('/{dictionary}/edit', [DictionariesController::class, 'edit'])->name('edit.dictionary');
        Route::patch('/{dictionary}', [DictionariesController::class, 'update'])->name('update.dictionary');
        Route::delete('/{dictionary}', [DictionariesController::class, 'destroy'])->name('delete.dictionary');
    });
    ###################################### End Dictionaries #######################################

    ###################################### Vocab #######################################
    Route::post('admincp/universal-dictionary/{searchString?}', [VocabController::class, 'getVocabForSelect'])->name('get.vocab');
    Route::group(['prefix' => 'admincp/dictionaries/{dictionary}/vocab'], function () {
        Route::post('/', [VocabController::class, 'store'])->name('store.vocab');
        Route::patch('/{word?}', [VocabController::class, 'update'])->name('update.vocab');
        Route::delete('/{word}', [VocabController::class, 'destroy'])->name('delete.vocab');
    });
    ###################################### End Vocab #######################################

    ###################################### Grammar #######################################
    Route::group(['prefix' => 'admincp/dictionaries/{dictionary?}/grammar'], function () {
        Route::get('/', [GrammarRulesController::class, 'index'])->name('view.grammar.rules');
        Route::post('/ajax/{type?}/{search?}', [GrammarRulesController::class, 'getGrammarByAjax'])->name('view.grammar.rules.ajax');
        Route::post('/sub/{searchString?}', [GrammarRulesController::class, 'getSubGrammarRulesByAjax'])->name('get.grammar.ajax');
        Route::post('/primary/{searchString?}', [GrammarRulesController::class, 'getPrimaryGrammarRulesByAjax'])->name('get.primary.grammar.ajax');
        Route::post('/', [GrammarRulesController::class, 'store'])->name('store.grammar');
        Route::patch('/{grammar_rule?}', [GrammarRulesController::class, 'update'])->name('update.grammar');
        Route::delete('/{grammar_rule}', [GrammarRulesController::class, 'destroy'])->name('delete.grammar');
    });
    ###################################### End Grammar #######################################

    ###################################### Courses #######################################
    Route::group(['prefix' => 'admincp/courses'], function () {
        //General
        Route::post('/{course}/levels/ajax/{search?}', [CoursesController::class, 'getCourseLevelsAjax'])->name('get.course.levels.ajax');
        Route::post('/{course}/{branch}/groups/ajax/{search?}', [CoursesController::class, 'getCourseGroupsAjax'])->name('get.course.groups.ajax');

        //courses page
        Route::get('/', [CoursesController::class, 'index'])->name('view.courses');
        Route::get('/ajax/{search?}/{state?}', [CoursesController::class, 'viewCoursesAjax'])->name('view.courses.ajax');
        Route::get('/{course?}/levels', [CoursesController::class, 'showCourseLevels'])->name('show.course.levels');
        Route::patch('/{course}', [CoursesController::class, 'update'])->name('update.course');
        Route::delete('/{course?}', [CoursesController::class, 'destroy'])->name('delete.course');
        Route::post('/', [CoursesController::class, 'store'])->name('store.course');

        //student options page
        Route::post('/ajax/student/{user}/{search?}', [CoursesController::class, 'viewStudentCoursesAjax'])->name('view.student.courses.ajax');
        Route::post('/{course}/enroll/{user}', [CoursesController::class, 'enrolment'])->name('enroll.course.user');
        Route::patch('/students/change-course-branch', [CoursesController::class, 'ChangeStudentCourseBranch'])->name('change.course.user.branch');
        Route::post('/postpone/{type}/user/{user?}', [CoursesController::class, 'postponeUserCourse'])->name('postpone.course.user');
        Route::patch('/rejoin/user/{user?}', [CoursesController::class, 'reJoinCourse'])->name('rejoin.course.user');

        //packages
        Route::post('/{course?}/packages/ajax/{excluded_package?}/{search?}', [CoursesPackagesController::class, 'getCoursePackagesAjax'])->name('get.course.packages.ajax');
        Route::get('/{course?}/packages', [CoursesPackagesController::class, 'index'])->name('show.course.packages');
        Route::post('/{course?}/package', [CoursesPackagesController::class, 'store'])->name('store.course.package');
        Route::patch('/{course?}/package/{package?}', [CoursesPackagesController::class, 'update'])->name('update.course.package');
        Route::delete('/{course?}/package/{package?}', [CoursesPackagesController::class, 'destroy'])->name('delete.course.package');
        
        //offers
        Route::post('/{course?}/offers/ajax/{search?}', [OffersController::class, 'getCourseOffersAjax'])->name('get.course.offers.ajax');
        Route::post('/offers/apply-for/{student_course?}', [OffersController::class, 'applyOffer'])->name('apply.course.offer');
        Route::get('/{course?}/offers', [OffersController::class, 'index'])->name('show.course.offers');
        Route::post('/{course?}/offer', [OffersController::class, 'store'])->name('store.course.offer');
        Route::patch('/{course?}/offer/{offer?}', [OffersController::class, 'update'])->name('update.course.offer');
        Route::delete('/{course?}/offer/{offer?}', [OffersController::class, 'destroy'])->name('delete.course.offer');

        //student reports
        Route::post('/{course?}/student/ajax/{search?}', [OffersController::class, 'getCourseOffersAjax'])->name('get.course.offers.ajax');
        Route::patch('/student/update/{student_course?}', [CoursesController::class, 'updateStudentCourse'])->name('update.student.course');

    });
    ###################################### End Courses #######################################

    ###################################### Levels ###########################################
    Route::patch('admincp/courses/change-student-level/{course_user?}', [LevelsController::class, 'ChangeStudentCourseLevel'])->name('change.student.course.level');
    Route::group(['prefix' => 'admincp/courses/{course}/levels'], function () {
        Route::post('/', [LevelsController::class, 'store'])->name('store.level');
        Route::patch('/{level}', [LevelsController::class, 'update'])->name('update.level');
        Route::delete('/{level}', [LevelsController::class, 'destroy'])->name('delete.level');
    });
    ###################################### End Levels ####################################### 

    ###################################### Lessons ###########################################
    Route::group(['prefix' => 'admincp/courses/{course}/levels/{level}/lessons'], function () {
        Route::get('/create', [LessonsController::class, 'create'])->name('create.lesson');
        Route::post('/', [LessonsController::class, 'store'])->name('store.lesson');
        Route::get('/{lesson}', [LessonsController::class, 'show'])->name('show.lesson');
        Route::get('/{lesson}/edit', [LessonsController::class, 'edit'])->name('edit.lesson');
        Route::patch('/{lesson}', [LessonsController::class, 'update'])->name('update.lesson');
        Route::delete('/{lesson}', [LessonsController::class, 'destroy'])->name('delete.lesson');
    });
    ###################################### End Lessons #######################################     
    
    ###################################### Groups ###########################################
    Route::group(['prefix' => 'admincp/groups'], function () {
        
        //groups listing page
        Route::get('/', [GroupsController::class, 'index'])->name('view.groups');
        Route::get('/timetable', [GroupsController::class, 'viewGroupsTimeline'])->name('view.groups.timetable');
        Route::post('/ajax', [GroupsController::class, 'getGroupsAjax'])->name('view.groups.ajax');
        Route::get('/{group}/info', [GroupsController::class, 'info'])->name('show.group.info');
        Route::post('/{group}/info/ajax', [GroupsController::class, 'getGroupStudentsAjax'])->name('show.group.info.ajax');
        Route::get('/course/{course}', [GroupsController::class, 'index'])->name('view.course.groups');
        Route::get('/create', [GroupsController::class, 'create'])->name('create.group');
        Route::post('/', [GroupsController::class, 'store'])->name('store.group');
        Route::get('/{group}/edit', [GroupsController::class, 'edit'])->name('edit.group');
        Route::patch('/{group}', [GroupsController::class, 'update'])->name('update.group');
        Route::delete('/{group}', [GroupsController::class, 'destroy'])->name('delete.group');
        //Groups timeline page
        Route::post('{group}/days', [GroupsTimelineController::class, 'addGroupDay'])->name('store.group.day');
        Route::delete('{group}/days/{day}', [GroupsTimelineController::class, 'removeGroupDay'])->name('delete.group.day');
        Route::get('/{group}/timeline', [GroupsTimelineController::class, 'showTimeline'])->name('show.group.timeline');
        Route::get('/{group}/timeline/ajax/', [GroupsTimelineController::class, 'showTimelineAjax'])->name('show.group.timeline.ajax');
        Route::patch('/{group}/timeline/sessions/{session?}', [GroupsTimelineController::class, 'updateGroupTimeline'])->name('update.group.timeline');
        Route::delete('/{group}/timeline/delete/{session}', [GroupsTimelineController::class, 'deleteGroupTimelineSession'])->name('delete.group.timeline');
        Route::post('/{group}/timeline/{type?}', [GroupsTimelineController::class, 'generateGroupTimeline'])->name('generate.group.timeline');
        //groups attendance page
        Route::get('/attendance/{ajax?}', [AttendanceController::class, 'index'])->name('show.groups.attendance');
        Route::get('/{group}/attendance/', [AttendanceController::class, 'showGroupAttendance'])->name('show.group.attendance');
        Route::post('/attendance/{search?}', [GroupsController::class, 'showTodayGroupsOrSearchGroupsAjax'])->name('search.groups.or.get.today.groups');
        Route::post('/{group}/attendance/generate/{day}', [AttendanceController::class, 'generateGroupAttendance'])->name('generate.group.attendance');
        Route::get('/{group?}/attendance/ajax/{day?}', [AttendanceController::class, 'showGroupAttendanceAjax'])->name('show.group.attendance.ajax');
        Route::patch('/{group}/attendance/{attendance}/{state}', [AttendanceController::class, 'takeGroupAttendance'])->name('take.group.attendance');
        //student options page
        Route::patch('/change-student-group/{user?}/{change_type?}', [GroupsController::class, 'ChangeStudentCourseGroup'])->name('change.student.course.group');
    });
    ###################################### End Groups ####################################### 

    ###################################### Roles #############################################
    Route::prefix('admincp/roles')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('view.roles');
        Route::post('/view/ajax/{search?}', [RoleController::class, 'getInferiorRoles'])->name('view.roles.ajax');
        Route::get('/create', [RoleController::class, 'create'])->name('create.role');
        Route::post('/', [RoleController::class, 'store'])->name('store.role');
        Route::get('/authority', [RoleController::class, 'editRolesAuthority'])->name('edit.roles.authority');
        Route::get('/custom-permissions', [RoleController::class, 'viewCustomPermissions'])->name('view.custom.permissions');
        Route::post('/custom-permissions', [RoleController::class, 'storeCustomPermission'])->name('store.custom.permissions');
        Route::patch('/custom-permissions/{custom_permission}', [RoleController::class, 'updateCustomPermission'])->name('update.custom.permissions');
        Route::delete('/custom-permissions/{custom_permission}', [RoleController::class, 'deleteCustomPermission'])->name('delete.custom.permissions');
        Route::get('/custom-permissions/ajax', [RoleController::class, 'viewCustomPermissionsAjax'])->name('view.custom.permissions.ajax');
        Route::post('/authority', [RoleController::class, 'updateRolesAuthority'])->name('update.roles.authority');
        Route::get('/{role}', [RoleController::class, 'show'])->name('show.role');
        Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit.role');
        Route::patch('/{role}', [RoleController::class, 'update'])->name('update.role');
        Route::delete('/{role?}', [RoleController::class, 'destroy'])->name('delete.role');
        Route::post('/get-role-users', [RoleController::class, 'getRoleUsers'])->name('get.role.users');
    });

    ###################################### End Roles #############################################

    ################################### Users ###############################################
    Route::prefix('admincp/users')->group(function () {
        //general
        Route::get('/type/{type?}', [UsersController::class, 'index'])->name('view.users');
        Route::post('/ajax/{type?}', [UsersController::class, 'showUsersAjax'])->name('view.users.ajax');
        Route::post('ajax/employee/{search?}', [UsersController::class, 'getEmployeeByPhoneOrName'])->name('get.employee.by.phone');
        Route::patch('/{user}', [UsersController::class, 'update'])->name('update.user');
        Route::delete('/{user}', [UsersController::class, 'SuspendUser'])->name('suspend.user');
        Route::post('/suspended/{user}', [UsersController::class, 'unsuspend'])->name('unsuspend.user');

        //Students
        Route::post('/student-search/{search}', [UsersController::class, 'getStudentByPhoneOrName'])->name('get.student.by.phone');
        Route::get('/options/student/{user?}', [UsersController::class, 'studentOptions'])->name('show.student');
        Route::get('/report/student/{user?}', [StudentsReportsController::class, 'index'])->name('show.student.report');
        Route::post('/report/{report}/student/{user}', [StudentsReportsController::class, 'report'])->name('show.student.report.ajax');
        Route::post('/follow-up/{user?}', [UsersController::class, 'followUp'])->name('follow.student.up');
        Route::post('/get/follow-up/{user?}', [UsersController::class, 'showFollowUp'])->name('get.student.follow.ups.ajax');
        Route::post('/add_student/{lead?}', [UsersController::class, 'add_student'])->name('add.student');
        Route::post('/points_converter/{user?}/{money?}', [UsersController::class, 'userPointsToMoney'])->name('points.converter');

        //instructors
        Route::get('/instructors/sessions', [GroupsTimelineController::class, 'showInstructorsSessions'])->name('view.instructors.sessions');
        Route::post('/instructors/sessions/{from?}/{to?}', [GroupsTimelineController::class, 'showInstructorsSessionsAjax'])->name('view.instructors.sessions.ajax');
        Route::patch('/instructors/sessions/group/{group}/session/{session}', [GroupsTimelineController::class, 'updateInstructorsession'])->name('update.instructor.session');
        Route::post('/', [UsersController::class, 'store'])->name('store.user');

        //Sales Employees
        Route::post('/sales-employee-search/{search}', [UsersController::class, 'getSalesManByPhoneOrName'])->name('get.student.by.phone');

    });
    ################################# End Users #############################################
    
    ################################### Branches ###############################################
    Route::prefix('admincp/branches')->group(function () {
        Route::post('/ajax/{search?}', [BranchesController::class, 'getBranchesAjax'])->name('view.branches.ajax');
        Route::get('/change-branch/{branch}', [BranchesController::class, 'changeBranch'])->name('change.branch');

    });
    ################################### End Branches ###########################################

    ################################### Leads ###############################################
    Route::prefix('admincp/leads')->group(function () {
        Route::post('/lead-search/{search}', [LeadsController::class, 'getLeadByPhoneOrName'])->name('get.lead.by.phone');
        Route::get('/', [LeadsController::class, 'index'])->name('view.leads');
        Route::get('/follow-up/{lead}', [LeadsController::class, 'followUp'])->name('follow.up.lead');
        Route::post('/follow-up/{lead}', [LeadsController::class, 'addLeadActivity'])->name('add.lead.follow.up.activity');
        Route::post('/follow-up-report/{lead}', [LeadsController::class, 'showReportAjax'])->name('lead.follow.up.report.ajax');
        Route::post('/ajax/{type?}', [LeadsController::class, 'showLeadsAjax'])->name('view.leads.ajax');
        Route::post('/change-to-dead/{lead}', [LeadsController::class, 'changeStateToDead'])->name('change.lead.to.dead');
        Route::patch('/change-to-dead', [LeadsController::class, 'bulkChangeLeadsToDead'])->name('bulk.change.leads.to.dead');
        Route::post('/switch-to-archive/{lead}', [LeadsController::class, 'switchArchive'])->name('switch.lead.archive');
        Route::post('/', [LeadsController::class, 'store'])->name('store.lead');
        Route::patch('/{lead}', [LeadsController::class, 'update'])->name('update.lead');
        Route::patch('/', [LeadsController::class, 'bulkUpdate'])->name('bulk.update.leads');
        Route::delete('/{lead}', [LeadsController::class, 'destroy'])->name('delete.lead');
    });
    ################################# End Leads #############################################

    ################################### Vouchers ###############################################
    Route::prefix('admincp/vouchers')->group(function () {
        Route::get('/', [VouchersController::class, 'index'])->name('view.vouchers');
        Route::post('/usage/ajax/{from?}/{to?}', [VouchersController::class, 'vouchersUsagesInEnrolmentAjax'])->name('view.vouchers.usage.ajax');
        Route::get('/usage', [VouchersController::class, 'vouchersUsagesInEnrolment'])->name('view.vouchers.usage');
        Route::post('/all/ajax', [VouchersController::class, 'viewVouchersAjax'])->name('view.vouchers.ajax');
        Route::post('/', [VouchersController::class, 'store'])->name('store.voucher');
        Route::patch('/{voucher}', [VouchersController::class, 'update'])->name('update.voucher');
        Route::delete('/{voucher}', [VouchersController::class, 'destroy'])->name('delete.voucher');
        Route::post('/apply/{code}', [VouchersController::class, 'getVoucher'])->name('get.voucher');
    });
    ################################### End Vouchers ###########################################

    ################################### Receipts ###############################################
    Route::prefix('admincp/receipts')->group(function () {
        Route::get('/print/{receipt}', [ReceiptsController::class, 'print'])->name('print.receipt');
        Route::post('/last_receipt', [ReceiptsController::class, 'lastReceiptByEmployee'])->name('last.receipt');
        Route::post('/', [ReceiptsController::class, 'store'])->name('store.receipt');
        Route::patch('/{receipt}', [ReceiptsController::class, 'update'])->name('update.receipt');
        Route::get('/{from?}/{to?}', [ReceiptsController::class, 'index'])->name('view.receipts');
        Route::post('ajax/{from?}/{to?}', [ReceiptsController::class, 'getReceiptsByAjax'])->name('view.receipts.ajax');
        
        Route::delete('/{receipt}', [ReceiptsController::class, 'destroy'])->name('update.receipt');
        Route::post('/installments/ajax/{user}', [ReceiptsController::class, 'installmentsAjax'])->name('get.installments');
        Route::patch('/installments/pay/{receipt?}', [ReceiptsController::class, 'payInstallments'])->name('pay.installment');
    });
    ################################### End Receipts ###########################################

    ################################### Accounting ###############################################
    Route::prefix('admincp/accounting')->group(function () {
        Route::get('/daily-report/{from?}/{to?}', [AccountingController::class, 'dailyReport'])->name('daily.financial.report');
        Route::post('/daily-report/{from?}/{to?}', [AccountingController::class, 'getDailyReportTransactionsByDateAjax'])->name('get.transactions.ajax');
        Route::post('/transactions', [AccountingController::class, 'storeTransaction'])->name('store.transaction');
        Route::patch('/transactions/{transaction}', [AccountingController::class, 'updateTransaction'])->name('update.transaction');
        Route::get('/expenses', [AccountingController::class, 'expenses'])->name('view.expenses');
        Route::post('/expenses/ajax/{from?}/{to?}', [AccountingController::class, 'getExpensesByAjax'])->name('get.expenses.ajax');
        Route::post('/add/expense', [AccountingController::class, 'addExpense'])->name('store.expense');
        Route::post('/add/expense-category', [AccountingController::class, 'addExpenseCategory'])->name('store.expense.category');
        Route::patch('/edit/expense/{expense}', [AccountingController::class, 'updateExpense'])->name('update.expense');
        Route::post('/expenses/categories/ajax/{search?}', [AccountingController::class, 'getExpensesCatogoriesByAjax'])->name('get.expenses.categories.ajax');

    });
    ################################### End Accounting ###########################################

    ################################### Books ###############################################
    Route::prefix('admincp/books')->group(function () {
        Route::get('/', [BooksController::class, 'index'])->name('view.books');
        Route::post('/ajax/{course?}/{search?}', [BooksController::class, 'getBooksByAjax'])->name('view.books.ajax');
        Route::post('/', [BooksController::class, 'store'])->name('store.book');
        Route::post('/sell/{book}/to/{student}', [BooksController::class, 'sell'])->name('sell.book');
        Route::patch('/issue/{book}/to/{user}', [BooksController::class, 'issue'])->name('issue.book');
        Route::patch('/{book?}', [BooksController::class, 'update'])->name('update.book');
        Route::delete('/{book?}', [BooksController::class, 'destroy'])->name('delete.book');
    });
    ################################### End Books ###########################################    
    
    ################################### Certificates ###############################################
    Route::prefix('admincp/certificates')->group(function () {
        Route::get('/', [CertificatesController::class, 'index'])->name('view.certificates');
        Route::post('/ajax/{search?}', [CertificatesController::class, 'getCertificatesByAjax'])->name('view.certificates.ajax');
        Route::post('/', [CertificatesController::class, 'store'])->name('store.certificate');
        Route::post('/reserve/{certificate}/to/{user}', [CertificatesController::class, 'certifcateReservation'])->name('reserve.certificate');
        Route::patch('/issue/{certificate}/to/{student}', [CertificatesController::class, 'issue'])->name('issue.certificate');
        Route::patch('/{certificate?}', [CertificatesController::class, 'update'])->name('update.certificate');
        Route::delete('/{certificate?}', [CertificatesController::class, 'destroy'])->name('delete.certificate');
    });
    ################################### End Certificates ###########################################    

    ################################### Settings ###############################################
    Route::prefix('admincp/settings')->group(function () {
        Route::get('/', [SiteSettingsController::class, 'index'])->name('view.settings');
        Route::patch('/update-general-settings', [SiteSettingsController::class, 'updateGeneralSettings'])->name('update.general.settings');
        Route::patch('/update-financials', [SiteSettingsController::class, 'updateFinancials'])->name('update.financials.settings');
        Route::patch('/update-fundamental-roles', [SiteSettingsController::class, 'updateFundamentalRoles'])->name('update.fundamental.roles');
    });
    ################################### End Settings ###########################################

    ################################### return empty array for ajax ###########################################
    Route::get('admincp/empty_array', function () {
        return array();
    })->name('get.empty.array');
    Route::post('admincp/empty_array', function () {
        return array();
    })->name('post.empty.array');
    ################################### End return empty array for ajax ###########################################

    

});
