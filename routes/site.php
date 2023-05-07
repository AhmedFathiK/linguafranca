<?php

use App\Http\Controllers\Admin\LeadsController;
use App\Http\Controllers\Admin\NotificationsController;
use App\Http\Controllers\Site\CoursesController;
use App\Http\Controllers\Site\GroupsController;
use App\Http\Controllers\Site\GroupsPostsController;
use App\Http\Controllers\Site\HomePageController;
use App\Http\Controllers\Site\MainSitePages;
use App\Http\Controllers\Site\StudentsQuizzesController;
use App\Http\Controllers\Site\StudentsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Site\UserAuth;
use App\Http\Controllers\Site\UsersController;
use App\Models\Group;
use App\Models\GroupsTimeline;
use App\Models\User;
use App\Models\Vocab;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizzesQuestions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

/*
|--------------------------------------------------------------------------
| Site Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//login
Route::post('/session', [UserAuth::class, 'userLogin'])->name("check.login");

Route::get('/facebook_page', function () {
    return redirect("https://facebook.com/topnotch.academy.official");
})->name("facebook.page");

/* Route::get('login/', function () {
    App::setlocale('en');
    if (session()->has('user')) {
        return redirect(route('main'));
    } else {
        return view('login');
    }
})->name('login'); */

//logout page
Route::get('/logout', function () {
    Session::flush();
    Auth::logout();
    header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
    header("Pragma: no-cache"); // HTTP 1.0.
    header("Expires: 0"); // Proxies.
    return redirect(route('login'))->header('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0, max-age=0');
})->name("logout");

//main page (landing pages for logged in users and for visitors)
Route::get('/', [HomePageController::class, 'index'])->name('main');
Route::get('/home', [HomePageController::class, 'home'])->name('home');
Route::get('/contact', [MainSitePages::class, 'contactPage'])->name('contact');
Route::get('/certificates', [MainSitePages::class, 'certificateCheckPage'])->name('certificates.check.page');
Route::get('/certificates/show/{certificate}', [MainSitePages::class, 'showCertificate'])->name('show.certificate');
Route::get('/certificates/verify/{certificate}', [MainSitePages::class, 'verifyCertificate'])->name('verify.certificate');

Route::group(['middleware' => ['auth']], function () {
    Route::get('/registration_form', [StudentsController::class, 'registrationForm'])->name("registration.form");
    Route::post('/registration_form', [LeadsController::class, 'storeRegistrationFormLeads'])->name("register.new.lead");
    ################################### Notifications ###########################################
    Route::prefix('notifications')->group(function () {
        Route::post('/ajax/{action?}', [NotificationsController::class, 'loadNotificationsAjax'])->name('get.notifications.ajax');
    });
    ################################# End Notifications #########################################

    ####################################### Users ########################################
    Route::get('profile/{user?}', [UsersController::class, 'profile'])->name('site.user.profile');
    Route::patch('profile/{user?}', [UsersController::class, 'updateProfileData'])->name('site.update.user.profile');
    Route::patch('profile/change-picture/{user}', [UsersController::class, 'changeProfilePicture'])->name('site.update.user.profile.picture');
    Route::get('change-locale/{locale}', [UsersController::class, 'changeLocale'])->name('site.user.change.locale');
    ##################################### End Users #####################################

    ################################### Courses Pages ####################################
    Route::group(['prefix' => 'courses'], function () {
        Route::get('/{course?}', [CoursesController::class, 'index'])->name('site.browse.courses');
        //->quizzes
        Route::post('/quizzes/{search?}', [CoursesController::class, 'showQuizes'])->name('site.get.course.quizzes.ajax');
        //Instructors pages
        //-> Instructor's Additions
        Route::get('/{course}/instructor-additions', [CoursesController::class, 'instructorLessonsAdditions'])->name('site.course.instructor.additions');
        Route::patch('/{course}/instructor-additions/', [CoursesController::class, 'updateInstructorLessonsAdditions'])->name('site.update.course.instructor.additions');
        Route::post('/{course}/lessons/{lesson?}', [CoursesController::class, 'getInstructorLessonsAdditionsAjax'])->name('site.get.instructor.lesson.additions.ajax');

        //Students pages
        //-> Student's Quizzes
        Route::post('/{course?}/quiz/{quiz}/take', [StudentsQuizzesController::class, 'takeQuiz'])->name('site.take.quiz');
        Route::get('/{course?}/quiz/{quiz}/results', [StudentsQuizzesController::class, 'showResults'])->name('site.show.quiz.results');
        Route::get('/{course?}/quiz/{quiz}/{retake?}', [StudentsQuizzesController::class, 'showQuiz'])->name('site.show.quiz');
        Route::post('/{course?}/quiz/{quiz}/question/{question}/check/', [StudentsQuizzesController::class, 'checkQuestion'])->name('site.check.quiz.question');
        //-> Navigate though student's courses
        Route::get('/{course}/browse', [CoursesController::class, 'show'])->name('site.browse.course');
        Route::get('/{course}/lesson/{lesson}', [CoursesController::class, 'showLesson'])->name('site.show.lesson');
        Route::post('/{course}/lesson/{lesson}', [CoursesController::class, 'setStudentLessonAsStudied'])->name('site.set.lesson.as.studied');
    });
    ################################ End Courses Pages ####################################

    ####################################### Groups ########################################
    Route::group(['prefix' => 'groups'], function () {
        Route::get('/{group}', [GroupsController::class, 'index'])->name('site.group.page');
        Route::get('/{group}/members', [GroupsController::class, 'showMembers'])->name('site.group.members');
        Route::post('/{group}/members', [GroupsController::class, 'showMembersByAjax'])->name('site.get.group.members.ajax');
        Route::post('/{group}/members/{search}', [GroupsController::class, 'searchMembersByAjax'])->name('site.search.group.members.ajax');
        Route::post('/{group}/statistics/{user?}', [GroupsController::class, 'showGroupStatistics'])->name('site.get.group.statistics');
        Route::get('/{group}/quizzes/{quiz?}', [GroupsController::class, 'showGroupTakenQuizzes'])->name('site.group.quizzes');
        Route::post('/{group}/quizzes/{quiz?}', [GroupsController::class, 'showGroupTakenQuizzesByAjax'])->name('site.group.quizzes.ajax');
        Route::patch('/{group}/quizzes/{student_quiz?}/addon-marks', [StudentsQuizzesController::class, 'updateStudentQuizAddonMarks'])->name('site.update.student.quiz.addon.marks');
        Route::get('/{group}/stats/{user?}', [GroupsController::class, 'showGroupStats'])->name('site.group.stats');

        //->posts
        Route::post('/{group}/posts', [GroupsPostsController::class, 'addPost'])->name('site.add.group.post');
        /*Route::patch('/{group}/posts/{post}', [GroupsPostsController::class, 'update'])->name('site.update.group.post');
        Route::delete('/{group}/posts/{post}', [GroupsPostsController::class, 'destroy'])->name('site.delete.group.post'); */
        Route::post('/{group}/posts/{post}/comments', [GroupsPostsController::class, 'getComments'])->name('site.get.group.post.comments.ajax');
        Route::post('/{group}/posts/{post}/comment', [GroupsPostsController::class, 'addComment'])->name('site.add.group.post.comment');
        Route::post('/{group}/posts/{post}/comment/{comment}/likes', [GroupsPostsController::class, 'commentLikes'])->name('site.group.post.comment.likes');
        Route::patch('/{group}/posts/{post}/comment/{comment}', [GroupsPostsController::class, 'updateComment'])->name('site.update.group.post.comment');
        Route::delete('/{group}/posts/{post}/comment/{comment}', [GroupsPostsController::class, 'destroyComment'])->name('site.delete.group.post.comment');
    });
    ##################################### End Gropups #####################################

    ###################################### Review #########################################
    Route::group(['prefix' => 'review'], function () {
        Route::get('/{dictionary}/vocab/revision/{revision_quiz?}', [StudentsQuizzesController::class, 'reviewVocab'])->name('site.review.student.vocab');
        Route::get('/{dictionary}/grammar/revision/{revision_quiz?}', [StudentsQuizzesController::class, 'reviewGrammar'])->name('site.review.student.grammar');
        Route::post('/{dictionary}/revision/{revision_quiz}', [StudentsQuizzesController::class, 'reviewQuizNextQuestion'])->name('site.review.student.quiz.next.question');
        Route::post('/{dictionary}/revision/{revision_quiz}/question/{question}/check', [StudentsQuizzesController::class, 'checkReviewQuizQuestion'])->name('site.student.quiz.question.check');
        route::get("/{dictionary?}/{module?}/{filter?}", [StudentsQuizzesController::class, "review"])->name("site.student.review");
    });
    Route::post('vocab/add-favorite/{student_word?}', [StudentsController::class, 'toggleStudentFavoriteWord'])->name('site.Add.student.favorite.word');
    Route::post('grammar/add-favorite/{student_rule?}', [StudentsController::class, 'toggleStudentFavoriteGrammarRule'])->name('site.Add.student.favorite.grammar.rule');
    ###################################### End Review #######################################
});
