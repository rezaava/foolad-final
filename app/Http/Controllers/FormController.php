<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\City;
use App\Models\Education;
use App\Models\ExamType;
use App\Models\Interest;
use App\Models\Physical;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\User;
use App\Models\WorkExperience;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Hekmatinasser\Verta\Facades\Verta;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class FormController extends Controller
{
    //

    public function indexCity($provinceId){
        $city = City::where('parent', $provinceId)->get();
        return $city;
    }
    public function indexCity2($provinceId){
        $city = City::where('parent', $provinceId)->get();
        return $city;
    }

    public function index(){
        $citys = City::where('parent' , null)->get();
        if(Auth::user()){
            //$city2 = City::where('id' , Auth::user()->city2)->first();
            // $city = City::where('id' , Auth::user()->city)->first();
            $aderess_birt_2 = City::where('id' , Auth::user()->aderess_birt_2)->first();
            $aderess_birt = City::where('id' , Auth::user()->place_birth)->first();
            $works = WorkExperience::where('user_id' , Auth::user()->id)->get();
            $achevs = Achievement::where('user_id' , Auth::user()->id)->get();
            $intes = Interest::where('user_id' , Auth::user()->id)->get();
            $edus = Education::where('user_id' , Auth::user()->id)->get();
            $skills = Skill::where('user_id' , Auth::user()->id)->get();
            $physicals = Physical::where('user_id' , Auth::user()->id)->get();
            $user = Auth::user();
            $shamsi = Verta::instance($user->birtday)->format('Y/m/d');
            $now = Carbon::now();
            $age = $now->diffInYears($user->birtday);
            $examType = ExamType::where('user_id' , Auth::user()->id)->first();
        }else{
            $works = null;
            $achevs = null;
            $intes = null;
            $edus = null;
            $skills = null;
            $user = null;
            $physicals = null;
            $shamsi = null;
            $now = null;
            $age = null;
            $aderess_birt_2 = null;
            $aderess_birt = null;
            // $city = null;
            $city2 = null;
            $examType = null;
        }

        //return City::where('id' , Auth::user()->place_birth)->first();
        $currentStep = session('currentStep', 1);

        $poster = Setting::where('name' , 'poster')->first();







        $user = User::where('id' , Auth::user()->id)->first();

        $id = Auth::user()->id;

        $city_birth = City::where('id' , $user->place_birth)->first();
        $city_birth_2 = City::where('id' , $user->aderess_birt_2)->first();
        $city = City::where('id' , $user->city)->first();
        $city2 = City::where('id' , $user->city2)->first();
        $user['city_birth'] = $city_birth;
        $user['city_birth_2'] = $city_birth_2;

        $user['city'] = $city;
        $user['city2'] = $city2;

        //return $user->city_birth_2->title;

        switch($user->edu){
            case 1:
                $user->edu_text = 'بی سواد';
                break;
            case 2:
                $user->edu_text = 'فوق دیپلم ';
                break;
            case 3:
                $user->edu_text = ' دیپلم';
                break;
            case 4:
                $user->edu_text = 'فوق دیپلم ';
                break;
            case 5:
                $user->edu_text = 'لیسانس ';
                break;
            case 6:
                $user->edu_text = 'فوق لیسانس ';
                break;
            case 7:
                $user->edu_text = 'دکتری ';
                break;
            default:
                $user->edu_text = 'سایر ';
                break;
        }

        if($examType){
            switch($examType->level){
                case 'diploma':
                    $examType->text = 'دیپلم';
                    break;
                case 'associate':
                    $examType->text = 'فوق دیپلم';
                    break;
                case 'bachelor':
                    $examType->text = 'لیسانس';
                    break;
                default:
                    $examType->text = 'سایر موارد';
                    break;
            }
        }


        $farsi_date = verta($user->birtday)->format('Y/m/d');
        $user['farsi_date'] = $farsi_date ;

        switch($user->kedmat){
            case 1:
                $user->sarbazi = 'سربازی رفته';
                break;
            case 2:
                switch($user->kedmat2){
                    case 1:
                        $user->sarbazi = ' معافیت خرید خدمت';
                        break;
                    case 2:
                        $user->sarbazi = ' معافیت پزشکی ';
                        break;
                    case 3:
                        $user->sarbazi = ' معافیت بنیاد ملی نخبگان ';
                        break;
                    case 4:
                        $user->sarbazi = ' معافیت موارد خاص ';
                        break;
                }
                break;
            case 3:
                $user->sarbazi = 'سربازی نرفته';
                break;
            default:
                $user->sarbazi = 'سایر';
                break;
        }

        switch($user->gender){
            case 1:
                $user->gender_name = 'مرد';
                break;
            case 2:
                $user->gender_name = 'زن';
                break;
            default:
                $user->sarbazi = 'سایر';
                break;
        }

        switch($user->marital_status){
            case 1:
                $user->marital_status_name = 'مجرد';
                break;
            case 2:
                $user->marital_status_name = 'متاهل';
                break;
            default:
                $user->sarbazi = 'سایر';
                break;
        }

        switch($user->religion){
            case 1:
                $user->religion_name = 'اسلام';
                break;
            case 2:
                $user->religion_name = 'زرتشت';
                break;
            case 3:
                $user->religion_name = 'مسحیت';
                break;
            default:
                $user->sarbazi = 'سایر';
                break;
        }
        switch($user->religion2){
            case 1:
                $user->religion_name2 = 'شیعه';
                break;
            case 2:
                $user->religion_name2 = 'سنی';
                break;
            case 3:
                $user->religion_name2 = 'کاتولیک';
                break;
            case 4:
                $user->religion_name2 = 'پروتستان';
                break;
            default:
                $user->religion_name2 = 'سایر';
                break;
        }

        $works = WorkExperience::where('user_id' , $id)->get();

        foreach( $works as $work){

            switch($work->bemeh){
                case 1:
                    $work->bemeh_name = 'بیمه بودم';
                    break;
                case 2:
                    $work->bemeh_name = 'بیمه نبودم';
                    break;
                default:
                    $work->bemeh_name = 'سایر ';
                    break;
            }
        }

         $achiev = Achievement::where('user_id' , $id)->get();

        foreach($achiev as $ach){
            switch($ach->name_achievement){
                case 1:
                    $ach->name_ach = 'جوایز و تقدیر نامه';
                    break;
                case 2:
                    $ach->name_ach = 'انتشارات و  مقالات';
                    break;
                case 3:
                    $ach->name_ach = 'پروژه علمی';
                    break;
                case 4:
                    $ach->name_ach = 'عضویت در انجمن ها';
                    break;
                case 5:
                    $ach->name_ach = 'سایر افتخارات';
                    break;
                default:
                    $ach->name_ach = 'سایر';
                    break;
            }
        }

        $inters = Interest::where('user_id' , $id)->get();
        foreach($inters as $inte){
            switch($inte->name_interest){
                case 1:
                    $inte->name_int = 'ورزشی';
                    break;
                case 2:
                    $inte->name_int = 'هنری';
                    break;
                case 3:
                    $inte->name_int = 'فرهنگی ';
                    break;
                case 4:
                    $inte->name_int = 'اجتماعی';
                    break;
                 case 5:
                    $inte->name_int = 'سایر علاقه مندی ها';
                    break;
                default:
                    $inte->name_int = 'سایر';
                    break;
            }
        }

        $physicals = Physical::where('user_id' , $id)->get();
        foreach($physicals as $physical){
            switch($physical->name_physical){
                case 1:
                    $physical->name_physical_text = 'هیچ محدودیتی ندارد';
                    break;
                case 2:
                    $physical->name_physical_text = '  داری محدودیت حرکتی';
                    break;
                case 3:
                    $physical->name_physical_text = 'داری محدودیت شنوایی';
                    break;
                case 4:
                    $physical->name_physical_text = 'داری محدودیت بینایی';
                    break;
                case 5:
                    $physical->name_physical_text = 'دارای محدویدت گفتاری';
                    break;
                default:
                    $physical->name_physical_text = 'سایر';
                    break;
            }
        }

        $skills = Skill::where('user_id' , $id)->get();
        foreach($skills as $skill){
            switch($skill->name_skill){
                case 1:
                    $skill->name_skill_text = 'رانندگی';
                    break;
                case 2:
                    $skill->name_skill_text = 'مدیریتی ';
                    break;
                case 3:
                    $skill->name_skill_text = 'روابط عمومی ';
                    break;
                case 4:
                    $skill->name_skill_text = 'نرم افزاری';
                    break;
                case 5:
                    $skill->name_skill_text = 'فنی و حرفه ای ';
                    break;
                case 6:
                    $skill->name_skill_text = 'زبن خارجی';
                    break;
                case 7:
                    $skill->name_skill_text = 'تحصصی';
                    break;
                case 8:
                    $skill->name_skill_text = 'ندارم';
                    break;
                case 9:
                    $skill->name_skill_text = 'سایر موارد';
                    break;
                default:
                    $skill->name_skill_text = 'سایر';
                    break;
            }
        }

        $edus = Education::where('user_id' , $id)->get();
        foreach($edus as $edu){
            switch($edu->degree){
                case 1:
                    $edu->degree_name = 'فوق دیپلم';
                    break;
                case 2:
                    $edu->degree_name = 'دیپلم';
                    break;
                case 3:
                    $edu->degree_name = 'کارشناسی';
                    break;
                case 4:
                    $edu->degree_name = 'کارشناسی ارشد';
                    break;
                case 5:
                    $edu->degree_name = 'دکترا';
                    break;
                default:
                    $edu->degree_name = 'سایر';
                    break;
            }
        }
        return view('index' , compact('examType' , 'user' , 'edus' , 'works' , 'skills' , 'physicals' , 'inters' , 'achiev','poster' , 'works' , 'achevs' , 'intes' , 'edus' , 'skills' , 'currentStep' , 'shamsi' , 'age' , 'physicals' , 'citys' , 'aderess_birt_2' , 'aderess_birt'));
    }

    private function convert($string){
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٤', '٥', '٦'];
        $arabic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩', '۴', '۵', '۶'];
        $num = range(0, 9);

        $convertedPersian = str_replace($persian, $num, $string);
        $convertedArabic = str_replace($arabic, $num, $convertedPersian);

        return $convertedArabic;
    }

    public function userPost(Request $req){

        $req->merge([
            'code_post'  => $this->convert($req->code_post),
            'people'     => $this->convert($req->people),
        ]);

        $data = $req->all();

        $rule = [

            'name' => 'required|string|max:255',
            'family' => 'required|string|max:255',
            'name_fa' => 'required|string|max:255',
            'date' => 'required|string',
            'gender' => 'required|in:1,2',
            'single' => 'required|in:1,2',
            'aderess' => 'required|string|max:500',
            'code_post' => 'required|digits:10',
            'payan_card' => 'requiredIf:gender,1|in:1,2,3',
            'city' => 'required|string',
            'edu' => 'required|in:1,2,3,4,5,6,7',
            'people' => 'required|digits:1',
            'diyn' => 'required|in:1,2,3,4',
            'city2' => 'required|string',
            'aderess_birt' => 'required',
            'aderess_birt_2' => 'required',

            'fileInput'  => Auth::user()->img_id  ? 'nullable' : 'required',
            'fileInput2' => Auth::user()->img_birth ? 'nullable' : 'required',
            'fileInput3' => Auth::user()->img_kedmat ? 'nullable' : 'requiredIf:gender,1',
            'fileInput4' => Auth::user()->img_user ? 'nullable' : 'required',
            // 'date' => Auth::user()->birtday ? 'nullable' : 'required',



        ];

        $message = [

            'date.required' => 'لطفا  تاریخ تولد خود را وارد کنید',
            'fileInput.required' => 'لطفا عکس شناسنامه خود را بارگذاری کنید',
            'fileInput2.required' => 'لطفا عکس کارت ملی خود را بارگذاری کنید',
            'fileInput3.required_if' => 'لطفا عکس کارت پایان خدمت خود را بارگذاری کنید',
            'fileInput4.required' => 'لطفا عکس   3x4  خود را بارگذاری کنید',

            'diyn.in' => 'لطفا دین خود را انتخاب کنید.',
            'diyn.required' => 'لطفا دین خود را انتخاب کنید.',
            'aderess_birt.required' => 'لطفا استان محل تولد را انتخاب کنید.',
            'aderess_birt_2.required' => 'لطفا شهر محل تولد را انتخاب کنید.',

            'people.digits' => 'تعداد افراد تحت تکلف باید عدد باشد و عددی ببین 0 تا 9 باشد.',
            'people.required' => 'تعداد افراد تحت تکلف باید عدد باشد و عددی ببین 0 تا 9 باشد.',

            'name.required' => 'لطفاً نام خود را وارد کنید.',
            'name.string' => 'نام باید به صورت متنی وارد شود.',
            'name.max' => 'نام نباید بیش از ۲۵۵ کاراکتر باشد.',

            'family.required' => 'لطفاً نام خانوادگی خود را وارد کنید.',
            'family.string' => 'نام خانوادگی باید به صورت متنی باشد.',
            'family.max' => 'نام خانوادگی نباید بیش از ۲۵۵ کاراکتر باشد.',

            'name_fa.required' => 'لطفاً نام پدر خود را وارد کنید.',
            'name_fa.string' => 'نام پدر باید به صورت متنی باشد.',
            'name_fa.max' => 'نام پدر نباید بیش از ۲۵۵ کاراکتر باشد.',

            // 'date.required' => 'لطفاً تاریخ تولد خود را وارد کنید.',
            'date.date' => 'تاریخ تولد وارد شده معتبر نیست.',

            'city.string' => 'اسم استان محل سکونت به صورت متنی میباشد.',
            // 'city.string' => 'اسم شهر محل سکونت به صورت متنی میباشد.',

            'payan_card.in' => 'وضعیت خدمت انتخاب شده معتبر نمی‌باشد.',
            'payan_card.required_if' => 'وضعیت خدمت انتخاب شده معتبر نمی‌باشد.',


            'aderess.required' => 'لطفاً آدرس خود را وارد کنید.',
            'aderess.string' => 'آدرس باید به صورت متنی باشد.',
            'aderess.max' => 'آدرس نباید بیش از ۵۰۰ کاراکتر باشد.',

            'code_post.required' => 'لطفاً کدپستی خود را وارد کنید.',
            'code_post.digits' => 'کدپستی باید به صورت عددی باشد و 10 رقم باشد.',


            'single.in' => 'لطفاً وضعیت خود را انتخاب کنید.',
            'single.required' => 'لطفاً وضعیت خود را انتخاب کنید.',


            'edu.in' => 'لطفاً مدرک تحصیلی خود را انتخاب کنید.',
            'edu.required' => 'لطفاً مدرک تحصیلی خود را انتخاب کنید.',

            'gender.in' => 'لطفاً  جنسیت خود را انتخاب کنید.',
            'gender.required' => 'لطفاً  جنسیت خود را انتخاب کنید.',

        ];

        $validator = Validator::make($data,$rule,$message);
        if($validator->fails()){
            session(['currentStep' => 2]);
            return redirect()->back()->withErrors($validator)->withInput();
        }


        $user = User::where('id' , Auth::user()->id)->first();

        $miladiDate = Verta::parse($req->date)->formatGregorian('Y-m-d');

        $user->name = $req->name;
        $user->family = $req->family;
        $user->name_fa = $req->name_fa;
        $user->phone = Auth::user()->phone ?? $req->phone;
        $user->birtday = $miladiDate;
        $user->gender = $req->gender;
        $user->edu = $req->edu;
        $user->kedmat = $req->payan_card ?? 4;
        $user->kedmat2 = $req->payan_card2;
        $user->address = $req->aderess;
        $user->city = $req->city;
        $user->city2 = $req->city2;
        $user->code_post = $req->code_post;
        $user->religion = $req->diyn;
        $user->religion2 = $req->religion2 ?? $req->other_religion ?? null;
        $user->sponsored_persons = $req->people;
        $user->marital_status = $req->single;
        $user->place_birth = $req->aderess_birt;
        $user->aderess_birt_2 = $req->aderess_birt_2;
        if($req->hasfile('fileInput')){
            $file  =$req->file('fileInput');
            $file_name = time() . "." . $file->getClientOriginalExtension();
            $destination_path = 'files/fileInput1';
            $file->move($destination_path , $file_name);
            $user->img_id=$destination_path . '/' . $file_name;

        }

        if($req->hasfile('fileInput2')){
            $file  =$req->file('fileInput2');
            $file_name = time() . "." . $file->getClientOriginalExtension();
            $destination_path = 'files/fileInput2';
            $file->move($destination_path , $file_name);
            $user->img_birth=$destination_path . '/' . $file_name;

        }

        if($req->hasfile('fileInput3')){
            $file  =$req->file('fileInput3');
            $file_name = time() . "." . $file->getClientOriginalExtension();
            $destination_path = 'files/fileInput3';
            $file->move($destination_path , $file_name);
            $user->img_kedmat=$destination_path . '/' . $file_name;

        }

        if($req->hasfile('fileInput4')){
            $file  =$req->file('fileInput4');
            $file_name = time() . "." . $file->getClientOriginalExtension();
            $destination_path = 'files/fileInput4';
            $file->move($destination_path , $file_name);
            $user->img_user=$destination_path . '/' . $file_name;

        }

        if($req->hasfile('fileInput5')){
            $file  =$req->file('fileInput5');
            $file_name = time() . "." . $file->getClientOriginalExtension();
            $destination_path = 'files/fileInput5';
            $file->move($destination_path , $file_name);
            $user->img_child=$destination_path . '/' . $file_name;

        }

        $user->save();

        session(['currentStep' => 3]);
        return redirect()->back();


    }

    public function educationPost(Request $req){

        $data = $req->all();

        $rule = [

            'university' => 'required|string|max:255',
            'reshteh' => 'required|string|max:255',
            'nomreh' => 'required|numeric|min:0|max:20',
            'date_s_s' => 'required',
            'corse' => 'required|string|in:1,2,3,4,5',

        ];

        $message = [

            'university.string' => 'نام دانشگاه باید به صورت متنی وارد شود.',
            'university.max' => 'نام دانشگاه نباید بیش از ۲۵۵ کاراکتر باشد.',
            'university.required' => 'لطفا نام دانشگاه را وارد کنید',

            'reshteh.string' => 'رشته تحصیلی باید به صورت متنی وارد شود.',
            'reshteh.max' => 'رشته تحصیلی نباید بیش از ۲۵۵ کاراکتر باشد.',
            'reshteh.required' => 'لطفا نام رشته را وارد کنید',

            'nomreh.string' => 'معدل باید به صورت متنی وارد شود.',
            'nomreh.numeric' => 'معدل باید به صورت عدد وارد شود.',
            'nomreh.required' => 'لطفا معدل  را وارد کنید',

            'nomreh.min' => 'معدل نمی‌تواند کمتر از ۰ باشد.',
            'nomreh.max' => 'معدل نمی‌تواند بیشتر از ۲۰ باشد.',

            'date_s_s.date' => 'تاریخ فارغ التحصیلی   معتبر نیست.',
            'date_s_s.required' => 'لطفا تاریخ فارغ التحصیلی  را وارد کنید',

            'corse.required' => 'لطفاً مقطع تحصیلی خود را انتخاب کنید.',
            'corse.in' => 'مقطع تحصیلی انتخاب شده معتبر نمی‌باشد.',

        ];


        $validator = Validator::make($data,$rule,$message);
        if($validator->fails()){
            session(['currentStep' => 4]);
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $educa = new Education();
        //$miladiDate = Verta::parse($req->date_s_s)->formatGregorian('Y-m-d');

        $educa->name_school = $req->university;
        $educa->degree = $req->corse;
        $educa->score = $req->nomreh;
        $educa->graduation_date	 = $req->date_s_s;
        $educa->field_name = $req->reshteh;
        // $educa->edu_cheack = $req->exam_status;
        $educa->user_id = Auth::user()->id;
        if($req->hasfile('fileInput7')){
            $file  =$req->file('fileInput7');
            $file_name = time() . "." . $file->getClientOriginalExtension();
            $destination_path = 'files/fileInput7';
            $file->move($destination_path , $file_name);
            $educa->img=$destination_path . '/' . $file_name;

        }

        $educa->save();

        session(['currentStep' => 4]);
        return redirect()->back();

    }

    public function eduDelete($id){
        $edu = Education::findOrFail($id);
        $edu->delete();
        return redirect()->back();
    }
    public function workDelete($id){
        $edu = WorkExperience::findOrFail($id);
        $edu->delete();
        return redirect()->back();
    }
    public function skillDelete($id){
        $edu = Skill::findOrFail($id);
        $edu->delete();
        return redirect()->back();
    }
    public function interestDelete($id){
        $edu = Interest::findOrFail($id);
        $edu->delete();
        return redirect()->back();
    }
    public function achevmentDelete($id){
        $edu = Achievement::findOrFail($id);
        $edu->delete();
        return redirect()->back();
    }
    public function skillPost(Request $req){

        $data = $req->all();

        $rule = [

            'skills' => 'required|string|in:1,2,3,4,5,6,7,8,9',
            'text_s' =>'required_if:skills,!=,8',

        ];

        $message = [

            'skills.required' => 'لطفاً نوع مهارت خود را انتخاب کنید.',
            'skills.in' => 'مهارت انتخاب شده معتبر نمی‌باشد.',
            'text_s.string' => 'توضیح مهارت باید به صورت متنی باشد.',
            'text_s.required_if' => 'لطفا توضیحی درباره مهارت خود بنویسید',


        ];

        $validator = Validator::make($data,$rule,$message);
        if($validator->fails()){
            session(['currentStep' => 6]);
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $skill = new Skill();

        $skill->name_skill = $req->skills;
        $skill->description = $req->text_s;
        $skill->user_id = Auth::user()->id;
        if($req->hasfile('fileInput9')){
            $file  =$req->file('fileInput9');
            $file_name = time() . "." . $file->getClientOriginalExtension();
            $destination_path = 'files/fileInput9';
            $file->move($destination_path , $file_name);
            $skill->img=$destination_path . '/' . $file_name;

        }

        $skill->save();

        session(['currentStep' => 6]);
        return redirect()->back();

    }

    public function interestPost(Request $req){

        $data = $req->all();

        $rule = [

            'interests' => 'required|string|in:1,2,3,4,5',
            'text_int' => 'required|string',

        ];

        $message = [

            'interests.required' => 'لطفاً نوع علاقه خود را انتخاب کنید.',
            'text_int.required' => 'لطفاً توضیحی درباره علاقه خود   بنویسید.',
            'interests.in' => 'نوع علاقه انتخاب شده معتبر نمی‌باشد.',

        ];

        $validator = Validator::make($data,$rule,$message);
        if($validator->fails()){
            session(['currentStep' => 7]);
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $inter = new Interest();

        $inter->name_interest= $req -> interests;
        $inter->description= $req -> text_int;
        $inter->user_id= Auth::user()->id;
        if($req->hasfile('fileInput10')){
            $file  =$req->file('fileInput10');
            $file_name = time() . "." . $file->getClientOriginalExtension();
            $destination_path = 'files/fileInput10';
            $file->move($destination_path , $file_name);
            $inter->img=$destination_path . '/' . $file_name;

        }


        $inter->save();

        session(['currentStep' => 7]);
        return redirect()->back();

    }

    public function achievementPost(Request $req){

        $data = $req->all();

        $rule = [

            'achivements' => 'required|string|in: 1,2,3,4,5',
            'text_ach' => 'required|string',

        ];

        $message = [

            'achivements.required' => 'لطفاً نوع افتخار خود را انتخاب کنید.',
            'achivements.in' => 'نوع افتخار انتخاب شده معتبر نمی‌باشد.',
            'text_ach.string' => 'توضیح افتخار باید به صورت متنی باشد.',


        ];

        $validator = Validator::make($data,$rule,$message);
        if($validator->fails()){
            session(['currentStep' => 8]);
            return redirect()->back()->withErrors($validator)->withInput(array_merge($req->all(), ['current_step' => 5]));
        }

        $achev = new Achievement();

        $achev->name_achievement = $req->achivements;
        $achev->description = $req->text_ach;
        $achev->user_id = Auth::user()->id;

        if($req->hasfile('fileInput11')){
            $file  =$req->file('fileInput11');
            $file_name = time() . "." . $file->getClientOriginalExtension();
            $destination_path = 'files/fileInput11';
            $file->move($destination_path , $file_name);
            $achev->img=$destination_path . '/' . $file_name;

        }
        $achev->save();

        session(['currentStep' => 8]);
        return redirect()->back();

    }

    public function workPost(Request $req){

        $data = $req->all();

        $rule = [

            'name_job' => 'required|string|max:255',
            'name_company' => 'required|string|max:255',
            'masolyat' => 'required|string|max:100',
            'date_s_w' => 'requiredIf:bemeh,3,1',
            'date_e_w' => 'requiredIf:bemeh,3,1',
            'text_w' => 'required|string|max:2000',
            'bemeh' => 'required|string|in:1,2,3',
            'fileInput8' => 'requiredIf:bemeh,3,1',
        ];

        $message = [

            'fileInput8.required_if' => 'لطفا مدرک بیمه خود را بارگذاری کنید',
            'name_job.string' => 'عنوان شغلی باید به صورت متنی باشد.',
            'name_job.max' => 'عنوان شغلی نباید بیش از ۲۵۵ کاراکتر باشد.',
            'name_company.string' => 'نام شرکت باید به صورت متنی باشد.',
            'name_company.max' => 'نام شرکت نباید بیش از ۲۵۵ کاراکتر باشد.',
            'masolyat.string' => 'مسئولیت باید به صورت متنی باشد.',
            'masolyat.max' => 'مسئولیت نباید بیش از ۱۰۰ کاراکتر باشد.',
            'text_w.string' => 'شرح وظایف باید به صورت متنی باشد.',
            'text_w.max' => 'شرح وظایف نباید بیش از ۲۰۰۰ کاراکتر باشد.',

            'name_job.required' => 'لطفا عنوان شغلی خود را وارد کنید',
            'name_company.required' => 'لطفانام شرکت را وارد کنید',
            'masolyat.required' => 'لطفا  مسئولیت خود را وارد کنید',

            'date_s_w.required' => 'لطفا  تاریخ شروع  را وارد کنید',
            // 'date_s_w.date'         => 'تاریخ شروع باید فرمت تاریخ معتبر داشته باشد',

            'date_e_w.required' => 'لطفاتاریخ پایان را وارد کنید',
            // 'date_e_w.date'         => 'تاریخ پایان باید فرمت تاریخ معتبر داشته باشد',
            //'date_e_w.after'        => 'تاریخ پایان باید بعد از تاریخ شروع باشد',

            'text_w.required' => 'لطفا  شرح وظایف خود را وارد کنید',
            'bemeh.required' => 'لطفا وضعیت بیمه خود را انتخاب کنید.',
            'bemeh.in' => 'وضعیت انتخابی بیمه درست نمیباشد.',



        ];

        $validator = Validator::make($data,$rule,$message);
        if($validator->fails()){
            session(['currentStep' => 5]);
            return redirect()->back()->withErrors($validator)->withInput(array_merge($req->all(), ['current_step' => 6]));
        }

        $work = new WorkExperience();



        $work->name_job = $req->name_job;
        $work->name_compony =  $req->name_company;
        $work->responsibility =  $req->masolyat;
        $work->tasks =  $req->text_w;
        $work->date_stsart =  $req->date_s_w;
        $work->date_end =  $req->date_e_w;
        $work ->bemeh = $req->bemeh;
        $work->user_id = Auth::user()->id;
        if($req->hasfile('fileInput8')){
            $file  =$req->file('fileInput8');
            $file_name = time() . "." . $file->getClientOriginalExtension();
            $destination_path = 'files/fileInput8';
            $file->move($destination_path , $file_name);
            $work->img=$destination_path . '/' . $file_name;

        }

        $work->save();

        session(['currentStep' => 5]);
        return redirect()->back();

    }

    public function physicalPost(Request $req){

        // $data = $req->all();

        // $rule = [

        //     'physical' => 'required|string|in:1,2,3,4,5,6',

        // ];

        // $message = [

        //     'physical.required' => 'لطفاً یک وضعیت جسمی را انتخاب کنید.',
        //     'physical.in' => 'نوع  انتخاب شده معتبر نمی‌باشد.',

        // ];

        // $validator = Validator::make($data,$rule,$message);
        // if($validator->fails()){
        //     session(['currentStep' => 3]);
        //     return redirect()->back()->withErrors($validator)->withInput();
        // }

        // $phys = new Physical();

        // $phys->name_physical= $req -> physical;
        // $phys->text_physical= $req -> text_physical;
        // $phys->user_id= Auth::user()->id;
        // if($req->hasfile('fileInput6')){
        //     $file  =$req->file('fileInput6');
        //     $file_name = time() . "." . $file->getClientOriginalExtension();
        //     $destination_path = 'files/fileInput6';
        //     $file->move($destination_path , $file_name);
        //     $phys->img=$destination_path . '/' . $file_name;

        // }
        // $phys->save();

        $req->validate([
            'level'=>'required',
            'major'=>'required',
        ],[
            'level.required'=>'لطفا مقطع تحصیلی را انتخاب کنید',
            'major.required'=>'لطفا رشته تحصیلی را انتخاب کنید',
        ]);

        $examType = ExamType::where('user_id',auth()->id())->first();
        if (!$examType) {
            $examType = new ExamType();
        }
        $examType->level = $req->level;
        $examType->major = $req->major;
        $examType->user_id = Auth::user()->id;
        $examType->save();


        session(['currentStep' => 4]);
        return redirect()->back();

    }
}
