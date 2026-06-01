<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Models\Correction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\fExport;
use carbon\Carbon;
class AuthController extends Controller
{
    //

    public function test2(){
        return Excel::download(new fExport, "statistics" . '.xlsx');

    }
    public function correction(){
        return view('correction');
    }
    public function correctionPost(Request $request)
    {
        // اعتبارسنجی داده‌ها
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'birth_day' => 'required|integer|between:1,31',
            'birth_month' => 'required|integer|between:1,12',
            'birth_year' => 'required|integer|between:1300,1405',
            'national_code' => 'required|digits:10|unique:corrections,national_code',
            'education_level' => 'required|in:diploma,associate,bachelor',
            'exam_type' => 'required',
        ], [
            'first_name.required' => 'لطفا نام خود را وارد کنید.',
            'first_name.max' => 'نام نمی‌تواند بیشتر از ۱۰۰ کاراکتر باشد.',
            'last_name.required' => 'لطفا نام خانوادگی خود را وارد کنید.',
            'last_name.max' => 'نام خانوادگی نمی‌تواند بیشتر از ۱۰۰ کاراکتر باشد.',
            'birth_day.required' => 'لطفا روز تولد را وارد کنید.',
            'birth_day.between' => 'روز تولد باید بین ۱ تا ۳۱ باشد.',
            'birth_month.required' => 'لطفا ماه تولد را وارد کنید.',
            'birth_month.between' => 'ماه تولد باید بین ۱ تا ۱۲ باشد.',
            'birth_year.required' => 'لطفا سال تولد را وارد کنید.',
            'birth_year.between' => 'سال تولد باید بین ۱۳۰۰ تا ۱۴۰۵ باشد.',
            'national_code.required' => 'لطفا کد ملی خود را وارد کنید.',
            'national_code.digits' => 'کد ملی باید ۱۰ رقم باشد.',
            'national_code.unique' => 'این کد ملی قبلا ثبت شده است.',
            'education_level.required' => 'لطفا مقطع آزمون را انتخاب کنید.',
            'education_level.in' => 'مقطع انتخابی معتبر نیست.',
            'exam_type.required' => 'لطفا نوع آزمون را انتخاب کنید.',
            'exam_type.in' => 'نوع آزمون انتخابی معتبر نیست.',
        ]);

        // اگر اعتبارسنجی شکست خورد
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // تبدیل تاریخ شمسی به میلادی (در صورت نیاز)
            // اینجا فرض می‌کنیم birth_date باید به صورت تاریخ میلادی ذخیره شود
            $birthDate = $this->convertToGregorian(
                $request->birth_year,
                $request->birth_month,
                $request->birth_day
            );

            // ایجاد رکورد جدید در دیتابیس
            $correction = Correction::create([
                'name' => $request->first_name,
                'family' => $request->last_name,
                'birth_date' => $birthDate,
                'national_code' => $request->national_code,
                'exam_level' => $request->education_level,
                'exam_type' => $request->exam_type,
            ]);

            // موفقیت‌آمیز بودن عملیات
            return redirect()->route('corrections')
                ->with('success', 'اطلاعات با موفقیت ثبت شد. کد رهگیری: ' . $correction->id);

        } catch (\Exception $e) {
            // خطا در ذخیره اطلاعات
            return redirect()->back()
                ->with('fail', 'خطا در ثبت اطلاعات: ' . $e->getMessage())
                ->withInput();
        }
    }
    private function convertToGregorian($year, $month, $day)
    {
        // اگر از پکیج jalali استفاده می‌کنید:
        // return \Morilog\Jalali\Jalalian::fromJalali($year, $month, $day)->toCarbon();
        
        // در صورت عدم استفاده از پکیج، تاریخ را به صورت رشته ذخیره کنید:
        // یا از تابع زیر برای تبدیل استفاده کنید
        
        // راه ساده: ذخیره به صورت رشته (در صورتی که نیاز به محاسبات تاریخی ندارید)
        // return sprintf('%04d-%02d-%02d', $year, $month, $day);
        
        // اگر می‌خواهید به صورت تاریخ میلادی ذخیره شود:
        return Carbon::createFromDate($year, $month, $day, 'Asia/Tehran');
    }
    private function convert($string)
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٤', '٥', '٦'];
        $arabic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩', '۴', '۵', '۶'];
        $num = range(0, 9);

        $convertedPersian = str_replace($persian, $num, $string);
        $convertedArabic = str_replace($arabic, $num, $convertedPersian);

        return $convertedArabic;
    }

    public function loginPost(Request $req)
    {

        $req->merge([
            'username' => $this->convert($req->username),
            'pass' => $this->convert($req->pass),
        ]);

        $data = $req->all();

        $rule = [

            'username' => 'required|digits:10',
            'pass' => 'required|digits:11',

        ];

        $message = [

            'username.required' => 'لطفاً  نام کاربری خود را وارد کنید.',
            'username.digits' => 'نام کاربری عدد میباشد لطفا درست وارد کنید.',
            'pass.required' => 'لطفا رمز عبور خود را وارد کنید.',
            'pass.digits' => 'رمز عبورعدد میباشد لطفا درست وارد کنید.',


        ];

        $validator = Validator::make($data, $rule, $message);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::where('code_id', $req->username)->first();
        $limit_time = 0;




        if (!$user) {
            $user = new User();
            $user->code_id = $req->username;
            $user->password = bcrypt($req->pass);
            $user->phone = $req->pass;
            session(['currentStep' => 1]);
            $user->status = '0';
            do {
                $code = $this->generateVolunteerCode();
            } while (User::where('code_ex', $code)->exists());

            $user->code_ex = $code;
            $user->save();
            $user->addRole('user');
            Auth::login($user);
            return redirect('/')->with('message', 'ورود با موفقیت انجام شد خوش آمدید !');
        }
        if (Hash::check($req->pass, $user->password)) {
            session(['currentStep' => 1]);
            Auth::login($user);
            return redirect('/')->with('message', 'ورود با موفقیت انجام شد خوش آمدید !');
        } else {
            return redirect()->back()->with('error', 'رمز عبور یا نام کاربری اشتباه است!')->withInput();
            $limit_time = $limit_time + 1;
        }
    }

    public function logout()
    {
        session(['currentStep' => 1]);
        Auth::logout();
        return redirect()->back();
    }

    // public function login()
    // {
    //     $logo = Setting::where('name', 'logo')->first();
    //     return view('auth.login', compact('logo'));
    // }

    public function addRole()
    {
        $role = new Role();
        $role->name = 'user';
        $role->display_name = 'متقاضی';

        $role->save();

        $role = new Role();
        $role->name = 'admin_soal';
        $role->display_name = 'کارشناس سوال';

        $role->save();

        $role = new Role();
        $role->name = 'admin_azmon';
        $role->display_name = 'کارشناس آزمون';

        $role->save();

        $role = new Role();
        $role->name = 'manager';
        $role->display_name = 'مدیر سامانه ';

        $role->save();

        $role = new Role();
        $role->name = 'admin_control';
        $role->display_name = 'کارشناس گزینش ';

        $role->save();

        $role = new Role();
        $role->name = 'admin_interview';
        $role->display_name = 'کارشناس مصاحبه ';

        $role->save();

        return redirect('/');
    }




    public function end()
    {
        $logo = Setting::where('name', 'logo')->first();
        return view('auth.end', compact('logo'));
    }
    // new
    // مرحله اول → نمایش فرم
    public function step1Form()
    {
        $logo = Setting::where('name', 'logo')->first();
        return view('auth.step1', compact('logo'));
    }

    // مرحله اول → چک وجود کاربر
    public function checkUser(Request $request)
    {
        $request->validate([
            'national_id' => 'required',
            'phone' => 'required',
        ]);

        $user = User::where('code_id', $request->national_id)
            ->orWhere('phone', $request->phone)
            ->first();

        if (!$user) {
            // کاربر جدید است
            session([
                'register_national_id' => $request->national_id,
                'register_phone' => $request->phone,
            ]);
            return redirect()->route('register.password');
        }
        if ($user->phone != $request->phone or $user->code_id != $request->national_id) {
            return redirect()->back()->with('error', 'شماره موبایل یا کد ملی اشتباه است');
        }

        // کاربر وجود دارد
        session(['login_user_id' => $user->id]);
        return redirect()->route('login.password');
    }

    // فرم وارد کردن رمز برای کاربر موجود
    public function passwordForm()
    {
        $logo = Setting::where('name', 'logo')->first();
        return view('auth.password', compact('logo'));
    }

    // ورود کاربر قدیمی
    public function login(Request $request)
    {
        $request->validate([
            'password' => 'required'
        ]);

        $user = User::find(session('login_user_id'));

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'رمز اشتباه است');
        }

        Auth::login($user);
        session(['currentStep' => 1]);
        return redirect(route('dashboard'));
    }

    // فرم ساخت رمز برای کاربر جدید
    public function registerPasswordForm()
    {
        $logo = Setting::where('name', 'logo')->first();
        return view('auth.register_password', compact('logo'));
    }

    // ساخت حساب جدید
    public function registerPassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'min:6', 'confirmed'],
            // confirmed یعنی باید فیلد password_confirmation برابر باشد
        ], [
            'password.confirmed' => 'رمز و تکرار رمز یکسان نیستند.',
            'password.min' => 'رمز عبور حداقل باید ۶ کاراکتر باشد.',
        ]);

        $user = User::create([
            'status' => 0,
            'code_id' => session('register_national_id'),
            'phone' => session('register_phone'),
            'password' => Hash::make($request->password),
        ]);
        do {
            $code = $this->generateVolunteerCode();
        } while (User::where('code_ex', $code)->exists());

        $user->code_ex = $code;
        $user->save();
        $user->addRole('user');
        Auth::login($user);
        session(['currentStep' => 1]);

        return redirect(route('dashboard'));
    }
    function generateVolunteerCode()
        {
            $number = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
            return $number;
        }
}
