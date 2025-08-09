<?php

use App\Http\Controllers\GroupPhotoController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\userController;
use App\Http\Middleware\validUser;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutClubController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AdminMemberController;
use App\Http\Controllers\AdminSubMemberController;
use App\Http\Controllers\StudentCommonController;
use App\Http\Controllers\TeacherCommonController;
use App\Http\Controllers\EventCommonController;
use App\Http\Controllers\teacherPanelController;
use App\Http\Controllers\ForgotPasswordController;



// Static views
Route::get('/', function () {return view('index');})->name('index');
Route::view('/footer', 'footer');
Route::view('/navbar', 'navbar');
Route::view('/student-previous-panel', 'student-previous-panel');
Route::view('/student-current-panel', 'student-current-panel');
Route::view('/teacher-current-panel', 'teacher-current-panel');
Route::view('/edit-student-panel', 'edit-student-panel')->name('editStudent');
Route::view('/edit-teacher-panel', 'edit-teacher-panel');
Route::view('/admin-house', 'admin-house');
Route::view('/test', 'test');
Route::view('/log-in', 'log-in')->name('log-in');
Route::view('/editGroupPhoto', 'editGroupPhoto');
Route::view('/editEvent', 'editEvent');
Route::view('/all-event', 'all-event');

Route::view('/showAllEvent', 'showAllEvent');
Route::view('/editAboutData', 'editAboutData');
Route::view('/editNotice', 'editNotice');
Route::view('/editCourse', 'editCourse');
Route::view('/previous-s-panel', 'previous-s-panel');
Route::view('/teacher-previous-panel', 'teacher-previous-panel');
Route::view('/upload-new-s-panel', 'upload-new-s-panel')->name('uploadform');
Route::view('/teacher-panel-form', 'teacher-panel-form')->name('teacher-panel-upload');

Route::view('/forgot-password-form', 'forgot-password-form')->name('forgotForm');
Route::view('/forgotpassword', 'forgotpassword');
Route::view('/reset-password-form', 'reset-password-form');


//=========================================== Log in route ===============================


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::post('login', [UserController::class, 'loginMatch'])->name('loginMatch');
Route::get('login', function () {return view('login');})->name('login');
Route::get('admin-house', [userController::class, 'adminHousePage'])->name('admin-house')->middleware(ValidUser::Class);
Route::get('logout', [UserController::class, 'logout'])->name('logout');



//=========================================== forgot system route ===============================




Route::get('password/forgot', [ForgotPasswordController::class, 'forgotPassword'])->name('password.forgot');
Route::post('password/forgot', [ForgotPasswordController::class, 'forgotPasswordpost'])->name('password.forgot.post');
Route::get('password/forgot/{token}', [ForgotPasswordController::class, 'showlinkform'])->name('password.forgot.link');
Route::post('password/forgot/email/submit', [ForgotPasswordController::class, 'resetPassword'])->name('resetPassword');







//=========================================== group photo route ===============================

Route::post('editGroupPhoto', [GroupPhotoController::class, 'uploadPhotos']);
Route::get('editGroupPhoto', [GroupPhotoController::class, 'fetchData'])->name('editGroupPhoto')->middleware(ValidUser::Class);
Route::get('deletData/{id}', [GroupPhotoController::class, 'deletData']);
Route::get('editData/{id}', [GroupPhotoController::class, 'editData']);
Route::post('updateData/{id}', [GroupPhotoController::class, 'updateData']);

//=============================== Event Route ==========================================

Route::post('editEvent', [EventController::class, 'uploadEvent']);
Route::get('all-event', [EventCommonController::class, 'showAllEvent'])->name('showAllEvent');
Route::delete('deleteData/{id}', [EventController::class, 'deleteData'])->name('events.delete');
Route::put('updateEvent/{id}', [EventController::class, 'updateEvent'])->name('events.update');
Route::get('editEvent', [EventController::class, 'fetchData'])->name('editEvent')->middleware(ValidUser::Class);


//======================================== About Route ===================================


Route::get('/editAboutData', [AboutClubController::class,'fetchData'])->name('editAboutData')->middleware(ValidUser::Class);

Route::put('/about-update/{id}', [AboutClubController::class, 'update'])->name('about.update');



//======================================= Notice Route ==================================


Route::post('editNotice',[NoticeController::class,'uploadNotice'])->middleware(ValidUser::Class);
Route::get('editNotice', [NoticeController::class,'fetchNotice'])->name('editNotice')->middleware(ValidUser::Class);
Route::delete('deleteNotice/{id}', [NoticeController::class,'deleteNotice'])->name('notices.destroy');
Route::put('updateNotice/{id}', [NoticeController::class,'updateNotice']);


//======================================= Course Route =======================================

Route::post('editCourse', [CourseController::class, 'uploadCourse'])->name('courses.store');
Route::put('updateCourse/{id}', [CourseController::class, 'updateCourse'])->name('courses.update');
Route::get('editCourse/{id}', [CourseController::class, 'fetchCourse'])->name('courses.fetch');
Route::get('editCourse', [CourseController::class, 'fetchCourse'])->name('editCourse')->middleware(ValidUser::Class);
Route::delete('deleteCourse/{id}', [CourseController::class, 'deleteCourse'])->name('courses.delete');




//======================================= Student panel Route =======================================


Route::get('create', [AdminMemberController::class, 'create'])->name('admin-panels.create');
Route::post('/upload-new-s-panel', [AdminMemberController::class, 'store'])->name('uploadStudentPanel')->middleware(ValidUser::Class);
Route::get('/student-previous-panel', [AdminMemberController::class, 'fetch_s_p_panel'])->name('studentPreviousPanel');
Route::put('/admin-member/{id}', [AdminMemberController::class, 'update'])->name('admin-member.update');


Route::get('/edit-student-panel', [StudentCommonController::class, 'fetch'])->name('editStudentPanel')->middleware(ValidUser::Class);
Route::get('/student-current-panel', [StudentCommonController::class, 'fetch2'])->name('studentCurrentPanel');


Route::put('update/{id}', [AdminSubMemberController::class, 'update'])->name('members.update');


//======================================= teacher Panel Route =======================================


Route::get('/teacher-current-panel', [TeacherCommonController::class, 'fetch_t_panel'])->name('teacherCurrentPanel');
Route::get('/edit-teacher-panel', [teacherPanelController::class, 'fetch_t_panel_e'])->name('editTeacherPanel')->middleware(ValidUser::Class);
Route::put('/edit-teacher-panel/{id}', [teacherPanelController::class, 'update_teacher_panel'])->name('faculty.profile.update');
Route::post('/teacher-panel-form', [teacherPanelController::class, 'store'])->name('uploadTeacherPanel')->middleware(ValidUser::Class);
Route::get('/teacher-previous-panel', [TeacherCommonController::class, 'fetch_t_p_panel'])->name('teacherPreviousPanel');





Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});



