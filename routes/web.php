<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\AzmonController;
use App\Http\Controllers\CheckingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FilterController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SoalController;
use App\Http\Controllers\StatusController;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;
use Intervention\Image\Facades\Image;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/excell', [AuthController::class, 'test2'])->name('excell');
Route::get('/checkExel', [Controller::class, 'importFromServer']);
Route::get('/end', [AuthController::class, 'end'])->name('hhhh');
Route::get('/correction', [AuthController::class, 'correction'])->name('corrections');
Route::post('/correction', [AuthController::class, 'correctionPost'])->name('correction.post');

Route::get('/test-pdf', [AdminController::class, 'pdfCard']);
Route::get('/test-name-img', [AdminController::class, 'renameFiles']);

Route::prefix('/')->group(function () {


//Route::get('/add/role' , [AuthController::class , 'addRole']);

// مرحله اول
Route::get('/login', [AuthController::class, 'step1Form'])->name('login');
Route::post('/login/check', [AuthController::class, 'checkUser'])->name('login.check');

// مرحله دوم (اگر کاربر وجود داشت → وارد‌کردن رمز)
Route::get('/login/password', [AuthController::class, 'passwordForm'])->name('login.password');
Route::post('/login/password', [AuthController::class, 'login']);

// مرحله دوم (اگر کاربر جدید بود → ساخت رمز)
Route::get('/register/password', [AuthController::class, 'registerPasswordForm'])->name('register.password');
Route::post('/register/password', [AuthController::class, 'registerPassword']);



// Route::get('/login', [AuthController::class, 'login'])->name('login');
// Route::post('/login', [AuthController::class, 'loginPost']);

Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/test-role-assign', function () {

    $roleName = 'admin_control';
    $permissions = [
        'DocumetConfirm',
        'ApplyingEmploymentConditions',
        'EmploymentConditionsReport',
    ];

    // نقش را اگر وجود نداشت ایجاد کن
    $role = \App\Models\Role::firstOrCreate(
        ['name' => $roleName],
    );

    // اتصال پرمیژن‌ها به نقش
    $permIds = \App\Models\Permission::whereIn('name', $permissions)->pluck('id')->toArray();

    if (method_exists($role, 'attachPermissions')) {
        $role->attachPermissions($permIds);
    } else {
        $role->permissions()->syncWithoutDetaching($permIds);
    }

    return "نقش و مجوزها به کاربر متصل شد";
});




Route::middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    //بخش ثبت نام متقاضی و نهایی کردن فرم
    Route::get('/singup', [FormController::class, 'index'])->name('singup');
    Route::get('/get-cities/{provinceId}', [FormController::class, 'indexCity']);
    Route::get('/get-cities1/{provinceId}', [FormController::class, 'indexCity2']);
    Route::post('/singup', [FormController::class, 'userPost']);
    Route::post('/finalsubmit', [StatusController::class, 'final']);

    //بخش ثبت مدارک تحصیلی و غیره در فرم ثبت نام
    Route::post('/achievement', [FormController::class, 'achievementPost']);
    Route::post('/education', [FormController::class, 'educationPost']);
    Route::post('/skill', [FormController::class, 'skillPost']);
    Route::post('/work', [FormController::class, 'workPost']);
    Route::post('/intere', [FormController::class, 'interestPost']);
    Route::post('/physicalCondition', [FormController::class, 'physicalPost']);

    //بخش نمایش وضعیت استخدام کاربر و پروفیل فرد در سایت
    Route::get('/profile', [ProfileController::class, 'profileUser'])->name('profile-user');
    Route::get('/user/status', [StatusController::class, 'showStatus'])->name('status-user');

    //بخش برگزاری آزمون
    Route::get('/azmon', [AzmonController::class, 'azmon'])->name('azmon');
    Route::get('/azmon/start/{id}', [AzmonController::class, 'azmonStart'])->name('azmon');
    Route::post('/azmon/start/submit', [AzmonController::class, 'azmonStartPost']);


    Route::post('/edu/{id}/delete', [FormController::class, 'eduDelete']);
    Route::post('/work/{id}/delete', [FormController::class, 'workDelete']);
    Route::post('/skill/{id}/delete', [FormController::class, 'skillDelete']);
    Route::post('/interest/{id}/delete', [FormController::class, 'interestDelete']);
    Route::post('/achevment/{id}/delete', [FormController::class, 'achevmentDelete']);

    //بخش ادمین های سایت
    Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
    Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

    //بخش کارشناس سوال
    //حذف و ویرایش سوال
    //اضافه کردن سوال
    Route::get('/admin/soal', [SoalController::class, 'soal'])->name('soal');
    Route::get('/admin/soal/edit/{id}', [SoalController::class, 'soal'])->name('soal');
    Route::get('/admin/soal/delete/{id}', [SoalController::class, 'soalDelete']);
    Route::post('/admin/soal/add', [SoalController::class, 'soalPost']);

    //بخش کارشناس آزمون
    //تعریف آزمون
    //ویرایش آزمون
    //حذف آزمون
    //بخش برگزرای آزمون
    Route::get('/admin/newazmon', [AzmonController::class, 'azmonNew'])->name('add-azmon');
    Route::get('/admin/azmon', [AzmonController::class, 'panelAzmon'])->name('panel-azmon');
    Route::get('/admin/newazmon/edit/{id}', [AzmonController::class, 'azmonNew'])->name('panel-azmon');
    Route::get('/admin/azmon/addsoal/{id}', [AzmonController::class, 'soalAzmon'])->name('panel-azmon');
    Route::get('/admin/newazmon/delete/{id}', [AzmonController::class, 'azmonDelete']);
    //فعال کردن و غیر فعال کردن آزمون ها
    Route::get('/admin/azmon/active/{id}', [AzmonController::class, 'activeAzmon']);
    Route::get('/admin/azmon/unactive/{id}', [AzmonController::class, 'unactiveAzmon']);
    //بخش کارشناس گزینش
    //شرایط عمومی گزینش مشاهده متقاضی یانه رد شده و اضافه کردن فیلتر های شریط عمومی
    Route::get('/admin/filter', [FilterController::class, 'filterUser'])->name('filter-user');
    Route::get('/admin/reject', [FilterController::class, 'rejectUser'])->name('reject-user');
    Route::post('/admin/add/filter', [FilterController::class, 'filterUserPost']);

    //دکمه اعمال فیلتر برای اعمال فیلتر سیستمی
    Route::get('/admin/filter/add', [StatusController::class, 'filterUser']);

    //مشاهده کاربران تایید اولیه شرایط عمومی و مشاهده مدارکی که بارگذاری کرده اند
    Route::get('/admin/user', [AdminController::class, 'user'])->name('user');
    Route::get('/admin/user/work/{id}', [CheckingController::class, 'showWork']);
    Route::get('/admin/user/physical/{id}', [CheckingController::class, 'showPhysical']);
    Route::get('/admin/user/skill/{id}', [CheckingController::class, 'showSkill']);
    Route::get('/admin/user/interest/{id}', [CheckingController::class, 'showInterest']);
    Route::get('/admin/user/achievement/{id}', [CheckingController::class, 'showAchievement']);
    Route::get('/admin/user/education/{id}', [CheckingController::class, 'showEducation']);

    //بخش مدیر سامانه
    //اضافه کردن کارمند جدید و مشاهده کارمندان
    Route::get('/admin/worker', [AdminController::class, 'worker'])->name('worker');
    Route::post('/admin/worker/add', [AdminController::class, 'workerPost']);
    Route::post('/admin/worker/add', [AdminController::class, 'workerPost']);
    Route::post('/admin/newazmon/add', [AzmonController::class, 'azmonNewPost'])->name('add-azmon');
    Route::post('/admin/azmon/soal/add', [AzmonController::class, 'addSoalPost'])->name('add-soal');

    // permissions
    // دریافت لیست مجوزهای یک کاربر (برای مودال)
    Route::get('/users/{id}/permissions', [AdminController::class, 'edit'])
        ->name('users.permissions.edit');

    // ذخیره مجوزهای جدید
    Route::post('/users/{id}/permissions', [AdminController::class, 'update'])
        ->name('users.permissions.update');
    // جستجو کاربر بر اساس موبایل یا کد ملی
    Route::get('/admin/worker/search', [AdminController::class, 'searchUser']);

    // ذخیره و تبدیل کاربر به کارمند + اتصال مجوزها
    Route::post('/admin/worker/store', [AdminController::class, 'storeWorker']);

    Route::get('/admin/list/azmon', [AdminController::class, 'listAzmon'])->name('list_azmon');
// eslahie
Route::get('/admin/error', [CheckingController::class, 'error'])->name('error');
Route::post('/admin/error/reject', [CheckingController::class, 'reject']);
Route::post('/admin/error/accept', [CheckingController::class, 'accept']);
Route::post('/admin/error/{id}', [CheckingController::class, 'errorSave']);

Route::get('/admin/check/one', [CheckingController::class, 'check1'])->name('check1');
Route::get('/admin/check/two', [CheckingController::class, 'check2'])->name('check2');
Route::get('/admin/check/one', [CheckingController::class, 'check1Post']);
Route::get('/admin/check/two', [CheckingController::class, 'check2Post']);
});

Route::get('/admin/setting', [AdminController::class, 'setting'])->name('setting');
Route::post('/admin/setting/poster/upload', [AdminController::class, 'settingPosterPost']);


Route::get('/admin/setting/test/1', [AdminController::class, 'test1']);
Route::get('/admin/setting/test/2', [AdminController::class, 'test2'])->name('final_bemeh');
Route::get('/admin/setting/test/3', [AdminController::class, 'test3'])->name('list_user');
Route::get('/admin/setting/test/4', [AdminController::class, 'test4']);
Route::get('/admin/setting/test/5', [AdminController::class, 'test5']);
Route::get('/admin/setting/test/6', [AdminController::class, 'test6']);
Route::get('/admin/setting/test/7', [AdminController::class, 'test7']);

Route::post('/admin/setting/Logo/upload', [AdminController::class, 'settingLogoPost']);


Route::get('/img-test', [AdminController::class, 'gneratImg']);

// Route::get('/education/{id}/pdf', [CheckingController::class, 'downloadEducationPdf'])->name('education.pdf');



Route::get('/admin/user/check/{id}/1', [CheckingController::class, 'info']);
Route::get('/admin/user/check/{id}/1/yes', [CheckingController::class, 'tayidInfo']);
Route::get('/admin/user/check/{id}/1/no', [CheckingController::class, 'radInfo']);

Route::get('/admin/user/check/{id}/2', [CheckingController::class, 'info1']);
Route::get('/admin/user/check/{id}/2/yes', [CheckingController::class, 'tayidInfo1']);
Route::get('/admin/user/check/{id}/2/no', [CheckingController::class, 'radInfo1']);



Route::get('/admin/user/check/{id}/3', [CheckingController::class, 'info2']);
Route::get('/admin/user/check/{id}/3/yes', [CheckingController::class, 'tayidInfo2']);
Route::get('/admin/user/check/{id}/3/no', [CheckingController::class, 'radInfo2']);

Route::get('/admin/user/check/{id}/4', [CheckingController::class, 'school']);
Route::get('/admin/user/check/{id}/4/yes', [CheckingController::class, 'tayidSchool']);
Route::get('/admin/user/check/{id}/4/no', [CheckingController::class, 'radSchool']);

Route::get('/admin/user/check/{id}/5', [CheckingController::class, 'work']);
Route::get('/admin/user/check/{id}/5/yes', [CheckingController::class, 'tayidWork']);
Route::get('/admin/user/check/{id}/5/no', [CheckingController::class, 'radWork']);

Route::get('/admin/user/check/{id}/6', [CheckingController::class, 'skill']);
Route::get('/admin/user/check/{id}/6/yes', [CheckingController::class, 'tayidSkill']);
Route::get('/admin/user/check/{id}/6/no', [CheckingController::class, 'radSkill']);

Route::get('/admin/user/check/{id}/7', [CheckingController::class, 'inter']);
Route::get('/admin/user/check/{id}/7/yes', [CheckingController::class, 'tayidInter']);
Route::get('/admin/user/check/{id}/7/no', [CheckingController::class, 'radInter']);

Route::get('/admin/user/check/{id}/8', [CheckingController::class, 'achev']);
Route::get('/admin/user/check/{id}/8/yes', [CheckingController::class, 'tayidAchev']);
Route::get('/admin/user/check/{id}/8/no', [CheckingController::class, 'radAchev']);

Route::get('/admin/user/check/{id}/9', [CheckingController::class, 'pay']);
Route::get('/admin/user/check/{id}/9/yes', [CheckingController::class, 'tayidPay']);
Route::get('/admin/user/check/{id}/9/no', [CheckingController::class, 'radPay']);

Route::get('/admin/user/finalYes/{id}', [CheckingController::class, 'finalYes']);
Route::get('/admin/user/finalNo/{id}', [CheckingController::class, 'finalNo']);


//Route::get('/admin/list/age/user', [AdminController::class, 'ageUser']);
Route::get('/admin/add/age/user', [AdminController::class, 'saveAge']);
Route::get('/admin/add/age/30/user', [AdminController::class, 'ageUserStatus']);
Route::get('/admin/add/age/37/user', [AdminController::class, 'ageUserStatus2']);

Route::get('/admin/add/age/between/user', [AdminController::class, 'ageUserCompany']);

Route::get('/admin/add/age/jamBemeh/user', [AdminController::class, 'ageUserCompany2']);

Route::get('/admin/add/age/inYear/user', [AdminController::class, 'addAge']);

Route::get('/admin/add/fianlPay/user', [AdminController::class, 'fianlPay']);
Route::get('/admin/add/statusPay/user', [AdminController::class, 'statusPay']);




});
