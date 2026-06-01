<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\City;
use App\Models\Education;
use App\Models\ExamType;
use App\Models\Interest;
use App\Models\Physical;
use App\Models\Skill;
use App\Models\User;
use App\Models\Test;
use App\Models\WorkExperience;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Hekmatinasser\Verta\Verta;
use Illuminate\Http\Request;

class CheckingController extends Controller
{
    //

    public function check1(){
        $user = null;
        $userTest = Test::where('check_azmoon',1)->where('status',1)->first();
        if($userTest){
            $user = User::where('code',$userTest->code)->first();
            if($user){
                // بقیه مراحل 
                $count = Test::where('check',1)->count();
                return view('check1',compact('user','count'));
            }else{
                // $userTest->check_azmoon = 0;
                // $userTest->save();
                // return redirect('/admin/check/one');
            }
        }else{
            return "هیچ کاربری وجود ندارد.";
        }
        
        
    }
    public function  (Request $request)
    {
        $user = User::findOrFail($request->id);
        $userTest = Test::where('code', $user->code)->first();

        // آپدیت سطح مدارک
            if ($request->has('edus')) {
                foreach ($request->edus as $eduId => $data) {
                    if (isset($data['level'])) {
                        Edu::where('id', $eduId)
                            ->where('user_id', $user->id) // برای امنیت بیشتر
                            ->update(['edu_sath' => $data['level']]);
                    }
                }
            }
        if ($request->status == 1) {
            $userTest->status = 2;
            $userTest->save();
            return redirect('/admin/check/one')->with('success', 'کاربر با موفقیت تایید شد');
            
        } else {
            $userTest->status = -2;
            $userTest->save();
            return redirect('/admin/check/one')->with('success', 'کاربر با موفقیت رد شد');
        }
    }

    public function check2(){
        $user = null;
        $userTest = Test::where('check_azmoon',1)->where('status',2)->first();
        if($userTest){
            $user = User::where('code',$userTest->code)->first();
            if($user){
                // بقیه مراحل 
                $count = Test::where('check',1)->count();
                return view('check2',compact('user','count','userTest'));
            }else{
                // $userTest->check_azmoon = 0;
                // $userTest->save();
                // return redirect('/admin/check/two');
            }
        }else{
            return "هیچ کاربری وجود ندارد.";
        }
        
    }
    public function check2Post(){
        $user = User::findOrFail($request->id);
        $userTest = Test::where('code', $user->code)->first();

        if ($request->status == 1) {
            $userTest->status = 3;
            $userTest->save();
            return redirect('/admin/check/two')->with('success', 'کاربر با موفقیت تایید شد');
        } else {
            $userTest->status = -3;
            $userTest->save();
            return redirect('/admin/check/two')->with('success', 'کاربر با موفقیت رد شد');
        }
    }
    public function error(){
        $userTest = Test::where('check_azmoon',1)->where('status',0)->first();
        $user = User::where('code',$userTest->code)->first();
        if($user){
            $count = Test::where('check_azmoon',1)->count();
            if($user && $user->birtday)
                $farsi_date = verta($user->birtday)->format('Y/m/d');
            else
                $farsi_date=0;
            return view('error',compact('user','farsi_date','count','userTest'));
        }else{
            // $userTest->check_azmoon = 0;
            //  $userTest->save();
            //  return redirect('/admin/error');
        }
           
        // $user = User::where('status',1)->inRandomOrder()->first();
        // $count = User::where('status',1)->count();
                 
                 
        
    }
    public function accept(Request $request){
        $user = User::findOrFail($request->id);
        $userTest = Test::where('code',$user->code)->first();
        $userTest->status = 1;
        $userTest->save();
        return redirect()->back()->with('success','کاربر با موفقیت تایید شد.');
    }
    public function reject(){
        $user = User::findOrFail($request->id);
        $userTest = Test::where('code',$user->code)->first();
        $userTest->status = -1;
        $userTest->save();
        return redirect()->back()->with('success','کاربر با موفقیت رد شد.');
    }
    public function errorSave(Request $req,$id){
        $user=User::find($id);
        if($req->birth)
        $date=$start = Verta::parse($req->birth)->toCarbon()->format('Y/m/d');
        else
        $date=null;
        
        $b = Carbon::parse($date);
    $targetDate = Carbon::create(2025, 12, 12);

    $days = $b->diffInDays($targetDate);

    $sal= round($days / 365.2425, 3);
            $user->name=$req->name;
            $user->family=$req->family;
            $user->birtday=$date;
            $user->checker=Auth::user()->id;
//   $now = Carbon::now();
//             $age = $now->diffInYears($user->birtday);
            $user->age = $sal;
            $user->save();

        return redirect('/admin/error');
    }

    public function showWork($id){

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


        return view('showData.showWork' , compact('works' , 'city' , 'user'));
    }

    public function showAchievement($id){

        $user = User::where('id' , $id)->first();

        switch($user->gender){
            case 1:
                $user->name_gender = 'آقای';
                break;
            case 2:
                $user->name_gender = 'خانم';
                break;
            default:
                $user->name_gender = 'سایر';
                break;
        }

        $city = City::where('id' , $user->aderess_birt_2)->first();
        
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
                    $ach->name_ach = 'ندارم';
                    break;
                default:
                    $ach->name_ach = 'سایر';
                    break;
            }
        }

        return view('showData.showAchevment' , compact('achiev' , 'city' , 'user'));
    }

    public function showInterest($id){

        $user = User::where('id' , $id)->first();

        switch($user->gender){
            case 1:
                $user->name_gender = 'آقای';
                break;
            case 2:
                $user->name_gender = 'خانم';
                break;
            default:
                $user->name_gender = 'سایر';
                break;
        }

        $city = City::where('id' , $user->aderess_birt_2)->first();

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
                default:
                    $inte->name_int = 'سایر';
                    break;
            }
        }

        return view('showData.showInterest' , compact('inters' , 'city' , 'user'));
    }

    public function showPhysical($id){

        $user = User::where('id' , $id)->first();

        switch($user->gender){
            case 1:
                $user->name_gender = 'آقای';
                break;
            case 2:
                $user->name_gender = 'خانم';
                break;
            default:
                $user->name_gender = 'سایر';
                break;
        }

        $city = City::where('id' , $user->aderess_birt_2)->first();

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

        return view('showData.showPhysical' , compact('physicals' , 'city' , 'user'));
    }

    public function showSkill($id){

        $user = User::where('id' , $id)->first();

        switch($user->gender){
            case 1:
                $user->name_gender = 'آقای';
                break;
            case 2:
                $user->name_gender = 'خانم';
                break;
            default:
                $user->name_gender = 'سایر';
                break;
        }

        $city = City::where('id' , $user->aderess_birt_2)->first();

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
                default:
                    $skill->name_skill_text = 'سایر';
                    break;
            }
        }
       

        return view('showData.showSkill' , compact('skills' , 'city' , 'user'));
    }

    public function showEducation($id){
        $user = User::where('id' , $id)->first();

        switch($user->gender){
            case 1:
                $user->name_gender = 'آقای';
                break;
            case 2:
                $user->name_gender = 'خانم';
                break;
            default:
                $user->name_gender = 'سایر';
                break;
        }

        $city_birth = City::where('id' , $user->place_birth)->first();
        
        $farsi_date = verta($user->birtday)->format('Y/m/d');
        $user['farsi_date'] = $farsi_date ;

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

        return view('showData.showEducation' , compact('city_birth' , 'user'));
    }

    public function info($id){

        $user = User::where('id' , $id)->first();
        $farsi_date = verta($user->birtday)->format('Y/m/d');
        $user['farsi_date'] = $farsi_date;
        $city_birth = City::where('id' , $user->place_birth)->first();
        $city_birth_2 = City::where('id' , $user->aderess_birt_2)->first();
        $city = City::where('id' , $user->city)->first();
        $city_2 = City::where('id' , $user->city2)->first();
        $now = Carbon::now();
        $age = $now->diffInYears($user->birtday);

        switch($user->gender){
            case 1:
                $user->name_gender = 'آقای';
                break;
            case 2:
                $user->name_gender = 'خانم';
                break;
            default:
                $user->name_gender = 'سایر';
                break;
        }

        switch($user->religion){
            case 1:
                $user->text_diyn = 'اسلام';
                break;
            case 2:
                $user->text_diyn = 'زرتشت';
                break;
            case 3:
                $user->text_diyn = 'مسیحیت';
                break;
            default:
                $user->text_diyn = $user->religion2;
                break;
        }

        switch($user->marital_status){
            case 1:
                $user->text_marital = 'مجرد';
                break;
            case 2:
                $user->text_marital = 'متاهل';
                break;
            default:
                $user->text_marital = 'سایر';
                break;
        }

        switch($user->religion2){
            case 1:
                $user->text_diyn2 = 'شیعه';
                break;
            case 2:
                $user->text_diyn2 = 'سنی';
                break;
            case 3:
                $user->text_diyn2 = 'کاتولیک';
                break;
            case 4:
                $user->text_diyn2 = 'پروتستان';
                break;
            case 5:
                $user->text_diyn2 = 'ارتودوکس';
                break;
        }

        return view('showData.showEducation' , compact('user' , 'city_birth' , 'city_birth_2' , 'city' , 'city_2' , 'age'));
    }

    public function tayidInfo($id){
        $user = User::where('id' , $id)->first();
        $user->check_status = '1';
        $user->admin_check = Auth::user()->id;
        $user->status  = '2';
        $user->save();
        return redirect("/admin/user/check/$id/2");
    }

    public function radInfo($id , Request $req){
        $user = User::where('id' , $id)->first();
        $user->check_status = '0';
        $user->admin_check = Auth::user()->id;

        $newPart = $req->cheack_status . '_' . '1';

        // اگر desc_status خالی نبود، قبل از مقدار جدید یک کاما می‌گذاریم
        $user->desc_status = trim($user->desc_status);

        if (!empty($user->desc_status)) {
            $user->desc_status .= ',' . $newPart;
        } else {
            $user->desc_status = $newPart;
        }
        $user->status  = '2';
        $user->save();
        return redirect("/admin/user/check/$id/2");
    }

    public function info1($id){
        $step = 2;
        $user = User::where('id' , $id)->first();
        // $edu = Education::where('degree' , 1)->where('user_id' , $id)->first();
        // $title = 'فوق دیپلم';
        
        // if($edu == null){
        //     $user->check_status = $user->check_status.',null';
        //     $user->save();
        //     return redirect("/admin/user/check/$id/3");
        // }

        
        
        $city_birth = City::where('id' , $user->place_birth)->first();
        $farsi_date = verta($user->birtday)->format('Y/m/d');
        $user['farsi_date'] = $farsi_date;

        switch($user->gender){
            case 1:
                $user->name_gender = 'آقای';
                break;
            case 2:
                $user->name_gender = 'خانم';
                break;
            default:
                $user->name_gender = 'سایر';
                break;
        }

        return view('showData.showPhysical' , compact('city_birth' , 'user' , 'step'));
    }

    public function tayidInfo1($id){
        $user = User::where('id' , $id)->first();
        $user->check_status = $user->check_status.',1';
        $user->save();
        return redirect("/admin/user/check/$id/3");
    }

    public function radInfo1($id , Request $req){
        $user = User::where('id' , $id)->first();
        $user->check_status = $user->check_status.',0';

        $newPart = $req->cheack_status . '_' . '2';

        // اگر desc_status خالی نبود، قبل از مقدار جدید یک کاما می‌گذاریم
        $user->desc_status = trim($user->desc_status);

        if (!empty($user->desc_status)) {
            $user->desc_status .= ',' . $newPart;
        } else {
            $user->desc_status = $newPart;
        }
        $user->save();
        return redirect("/admin/user/check/$id/3");
    }

    public function info2($id){

        $step = 3;

        $user = User::where('id' , $id)->first();

        // $edu = Education::where('degree' , 2)->where('user_id' , $id)->first();
        // $title = 'دیپلم';
        if($user->gender == 2){
            $user->check_status = $user->check_status.',null';
            $user->save();
            return redirect("/admin/user/check/$id/4");
        }

        
        $city_birth = City::where('id' , $user->place_birth)->first();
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
        //return $user->img_kedmat;

        return view('showData.showInterest' , compact('user' , 'city_birth' ,'step'));
    }

    public function tayidInfo2($id){
        $user = User::where('id' , $id)->first();
        $user->check_status = $user->check_status.',1';
        $user->save();
        return redirect("/admin/user/check/$id/4");
    }

    public function radInfo2($id , Request $req){
        $user = User::where('id' , $id)->first();
        $user->check_status = $user->check_status.',0';
        
        $newPart = $req->cheack_status . '_' . '3';

        // اگر desc_status خالی نبود، قبل از مقدار جدید یک کاما می‌گذاریم
        $user->desc_status = trim($user->desc_status);

        if (!empty($user->desc_status)) {
            $user->desc_status .= ',' . $newPart;
        } else {
            $user->desc_status = $newPart;
        }
        $user->save();
        return redirect("/admin/user/check/$id/4");
    }

    public function school($id){
        $step = 4;
        $user = User::where('id' , $id)->first();
        $edus = Education::where('user_id', $id)->get();
        $type_azmon = ExamType::where('user_id', $id)->first();
            
        /* =========================
           تحصیلات کاربر
        ========================= */
        $user->edu_text = '';
            
        if (!empty($user->edu)) {
            switch ($user->edu) {
                case 1:
                    $user->edu_text = 'بی سواد';
                    break;
                case 2:
                    $user->edu_text = 'زیر دیپلم';
                    break;
                case 3:
                    $user->edu_text = 'دیپلم';
                    break;
                case 4:
                    $user->edu_text = 'فوق دیپلم';
                    break;
                case 5:
                    $user->edu_text = 'لیسانس';
                    break;
                case 6:
                    $user->edu_text = 'فوق لیسانس';
                    break;
                case 7:
                    $user->edu_text = 'دکتری';
                    break;
                default:
                    $user->edu_text = '';
                    break;
            }
        }
        
        /* =========================
           نوع آزمون
        ========================= */
        if (!empty($type_azmon->level)) {
            switch ($type_azmon->level) {
                case 'diploma':
                    $type_azmon->text = 'دیپلم';
                    break;
                case 'associate':
                    $type_azmon->text = 'فوق دیپلم';
                    break;
                case 'bachelor':
                    $type_azmon->text = 'لیسانس';
                    break;
                default:
                    $type_azmon->text = '';
                    break;
            }
        }
        
        /* =========================
           سوابق تحصیلی
        ========================= */
        foreach ($edus as $edu) {
        
            $edu->degree_name = '';
        
            if (!empty($edu->degree)) {
                switch ($edu->degree) {
                    case 1:
                        $edu->degree_name = 'دیپلم';
                        break;
                    case 2:
                        $edu->degree_name = 'فوق دیپلم';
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
                        $edu->degree_name = '';
                        break;
                }
            }
        }

        // $edus = Education::where('user_id' , $id)->get();
        // $type_azmon = ExamType::where('user_id' , $id)->first();

        // switch($user->edu){
        //     case 1:
        //         $user->edu_text = 'بی سواد';
        //         break;
        //     case 2:
        //         $user->edu_text = 'فوق دیپلم ';
        //         break;
        //     case 3:
        //         $user->edu_text = ' دیپلم';
        //         break;
        //     case 4:
        //         $user->edu_text = 'فوق دیپلم ';
        //         break;
        //     case 5:
        //         $user->edu_text = 'لیسانس ';
        //         break;
        //     case 6:
        //         $user->edu_text = 'فوق لیسانس ';
        //         break;
        //     case 7:
        //         $user->edu_text = 'دکتری ';
        //         break;
        //     default:
        //         $user->edu_text = 'سایر ';
        //         break;
        // }

        // switch($type_azmon->level){
        //     case 'diploma':
        //         $type_azmon->text = 'دیپلم';
        //         break;
        //     case 'associate':
        //         $type_azmon->text = 'فوق دیپلم';
        //         break;
        //     case 'bachelor':
        //         $type_azmon->text = 'لیسانس';
        //         break;
        //     default:
        //         $type_azmon->text = 'سایر موارد';
        //         break;
        // }

        // foreach($edus as $edu){
        //     switch($edu->degree){
        //         case 1:
        //             $edu->degree_name = 'فوق دیپلم';
        //             break;
        //         case 2:
        //             $edu->degree_name = 'دیپلم';
        //             break;
        //         case 3:
        //             $edu->degree_name = 'کارشناسی';
        //             break;
        //         case 4:
        //             $edu->degree_name = 'کارشناسی ارشد';
        //             break;
        //         case 5:
        //             $edu->degree_name = 'دکترا';
        //             break;
        //         default:
        //             $edu->degree_name = 'سایر';
        //             break;
        //     }
        // }

        // if($edu == null){
        //     $user->check_status = $user->check_status.',null';
        //     $user->save();
        //     return redirect("/admin/user/check/$id/5");
        // }

        /* =========================
           نوع آزمون
        ========================= */
        if (!empty($type_azmon->level)) {
            switch ($type_azmon->level) {
                case 'diploma':
                    $type_azmon->text = 'دیپلم';
                    break;
                case 'associate':
                    $type_azmon->text = 'فوق دیپلم';
                    break;
                case 'bachelor':
                    $type_azmon->text = 'لیسانس';
                    break;
                default:
                    $type_azmon->text = '';
                    break;
            }
        }


        /* =========================
           سوابق تحصیلی
        ========================= */
        foreach ($edus as $edu) {
        
            $edu->degree_name = '';
        
            if (!empty($edu->degree)) {
                switch ($edu->degree) {
                    case 1:
                        $edu->degree_name = 'دیپلم';
                        break;
                    case 2:
                        $edu->degree_name = 'فوق دیپلم';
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
                        $edu->degree_name = '';
                        break;
                }
            }
        }

        // $edus = Education::where('user_id' , $id)->get();
        // $type_azmon = ExamType::where('user_id' , $id)->first();

        // switch($user->edu){
        //     case 1:
        //         $user->edu_text = 'بی سواد';
        //         break;
        //     case 2:
        //         $user->edu_text = 'فوق دیپلم ';
        //         break;
        //     case 3:
        //         $user->edu_text = ' دیپلم';
        //         break;
        //     case 4:
        //         $user->edu_text = 'فوق دیپلم ';
        //         break;
        //     case 5:
        //         $user->edu_text = 'لیسانس ';
        //         break;
        //     case 6:
        //         $user->edu_text = 'فوق لیسانس ';
        //         break;
        //     case 7:
        //         $user->edu_text = 'دکتری ';
        //         break;
        //     default:
        //         $user->edu_text = 'سایر ';
        //         break;
        // }

        // switch($type_azmon->level){
        //     case 'diploma':
        //         $type_azmon->text = 'دیپلم';
        //         break;
        //     case 'associate':
        //         $type_azmon->text = 'فوق دیپلم';
        //         break;
        //     case 'bachelor':
        //         $type_azmon->text = 'لیسانس';
        //         break;
        //     default:
        //         $type_azmon->text = 'سایر موارد';
        //         break;
        // }

        // foreach($edus as $edu){
        //     switch($edu->degree){
        //         case 1:
        //             $edu->degree_name = 'فوق دیپلم';
        //             break;
        //         case 2:
        //             $edu->degree_name = 'دیپلم';
        //             break;
        //         case 3:
        //             $edu->degree_name = 'کارشناسی';
        //             break;
        //         case 4:
        //             $edu->degree_name = 'کارشناسی ارشد';
        //             break;
        //         case 5:
        //             $edu->degree_name = 'دکترا';
        //             break;
        //         default:
        //             $edu->degree_name = 'سایر';
        //             break;
        //     }
        // }

        // if($edu == null){
        //     $user->check_status = $user->check_status.',null';
        //     $user->save();
        //     return redirect("/admin/user/check/$id/5");
        // }

        

        switch($user->gender){
            case 1:
                $user->name_gender = 'آقای';
                break;
            case 2:
                $user->name_gender = 'خانم';
                break;
            default:
                $user->name_gender = 'سایر';
                break;
        }

        $city_birth = City::where('id' , $user->place_birth)->first();
        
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

        return view('showData.showSkill' , compact('user' , 'city_birth' , 'edus' , 'step' , 'type_azmon'));
    }

    public function tayidSchool($id){
        $user = User::where('id' , $id)->first();
        $user->check_status = $user->check_status.',1';
        $user->save();
        return redirect("/admin/user/check/$id/5");
    }

    public function radSchool($id , Request $req){
        $user = User::where('id' , $id)->first();
        $user->check_status = $user->check_status.',0';
        
        $newPart = $req->cheack_status . '_' . '4';

        // اگر desc_status خالی نبود، قبل از مقدار جدید یک کاما می‌گذاریم
        $user->desc_status = trim($user->desc_status);

        if (!empty($user->desc_status)) {
            $user->desc_status .= ',' . $newPart;
        } else {
            $user->desc_status = $newPart;
        }
        $user->save();
        return redirect("/admin/user/check/$id/5");
    }

    public function work($id){
        $step = 5;
        $user = User::where('id' , $id)->first();
        $works = WorkExperience::where('user_id' , $id)->get();
        if(!($works && $works->count() > 0)){
            $user->check_status = $user->check_status.',null';
            $user->save();
            return redirect("/admin/user/check/$id/6");
        }
        foreach($works as $work){
            switch($work->bemeh){
                case 1:
                    $work->text_bemeh = 'بیمه بودم';
                    break;
                case 2:
                    $work->text_bemeh = 'بیمه نبودم';
                    break;
                case 3:
                    $work->text_bemeh = 'بیمه خود  شرکت های تابعه شرکت فولاد آلیاژی ایران';
                    break;
                default:
                    $work->text_bemeh = 'بیمه خود  شرکت های تابعه شرکت فولاد آلیاژی ایران';
                    break;
            }
            $now = Carbon::now();
            $age = $now->diffInYears($user->birtday);

            if ($work->date_stsart && $work->date_end) {
                $start = Verta::parse($work->date_stsart);
                $end   = Verta::parse($work->date_end);

                $diff = $start->diff($end);

                $work->diff_text = $diff->y . ' سال و ' . $diff->m . ' ماه و ' . $diff->d . ' روز';
            } else {
                $work->diff_text = '-';
            }

        }
        

        switch($user->gender){
            case 1:
                $user->name_gender = 'آقای';
                break;
            case 2:
                $user->name_gender = 'خانم';
                break;
            default:
                $user->name_gender = 'سایر';
                break;
        }

        $city_birth = City::where('id' , $user->place_birth)->first();
        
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

        return view('showData.showWork' , compact('user' , 'city_birth' , 'works' , 'step' , 'age'));
    }

    public function tayidWork($id){
        $user = User::where('id' , $id)->first();
        $user->check_status = $user->check_status.',1';
        $user->save();
        return redirect("/admin/user/check/$id/6");
    }

    public function radWork($id , Request $req){
        $user = User::where('id' , $id)->first();
        $user->check_status = $user->check_status.',0';
        
        $newPart = $req->cheack_status . '_' . '5';

        // اگر desc_status خالی نبود، قبل از مقدار جدید یک کاما می‌گذاریم
        $user->desc_status = trim($user->desc_status);

        if (!empty($user->desc_status)) {
            $user->desc_status .= ',' . $newPart;
        } else {
            $user->desc_status = $newPart;
        }
        $user->save();
        return redirect("/admin/user/check/$id/6");
    }

    public function skill($id){
        $step = 6;
        $user = User::where('id' , $id)->first();
        $skills = Skill::where('user_id' , $id)->get();

        foreach($skills as $skill){
            switch($skill->name_skill){
                case 1:
                    $skill->text_skill = 'رانندگی';
                    break;
                case 2:
                    $skill->text_skill = 'مدیریتی';
                    break;
                case 3:
                    $skill->text_skill = 'روابط عمومی';
                    break;
                case 4:
                    $skill->text_skill = 'نرم افزاری';
                    break;
                case 5:
                    $skill->text_skill = 'فنی';
                    break;
                case 6:
                    $skill->text_skill = 'زبان تخصصی';
                    break;
                case 7:
                    $skill->text_skill = 'تخصصی';
                    break;
                case 8:
                    $skill->text_skill = 'سایر موارد';
                    break;
                case 9:
                    $skill->text_skill = 'مهارتی ندارم';
                    break;
                default:
                    $skill->text_skill = 'سایر';
                    break;
            }

        }

        // if($edu == null){
        //     $user->check_status = $user->check_status.',null';
        //     $user->save();
        //     return redirect("/admin/user/check/$id/7");
        // }

        

        switch($user->gender){
            case 1:
                $user->name_gender = 'آقای';
                break;
            case 2:
                $user->name_gender = 'خانم';
                break;
            default:
                $user->name_gender = 'سایر';
                break;
        }

        $city_birth = City::where('id' , $user->place_birth)->first();
        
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

        return view('showData.skill' , compact('user' , 'city_birth' , 'step' ,'skills'));
    }

    public function tayidSkill($id){
        $user = User::where('id' , $id)->first();
        $user->check_status = $user->check_status.',1';
        // $user->status = '2';
        $user->save();
        return redirect("/admin/user/check/$id/7");
    }

    public function radSkill($id , Request $req){
        $user = User::where('id' , $id)->first();
        $user->check_status = $user->check_status.',0';

        $newPart = $req->cheack_status . '_' . '6';

        // اگر desc_status خالی نبود، قبل از مقدار جدید یک کاما می‌گذاریم
        $user->desc_status = trim($user->desc_status);

        if (!empty($user->desc_status)) {
            $user->desc_status .= ',' . $newPart;
        } else {
            $user->desc_status = $newPart;
        }
        // $user->status = '2';
        $user->save(); 
        return redirect("/admin/user/check/$id/7");
    }

    public function inter($id){
        $step = 7;
        $user = User::where('id' , $id)->first();
        $inters= Interest::where('user_id' , $id)->get();
        // // $title = 'م';
        // if($edu == null){
        //     $user->check_status = $user->check_status.',null';
        //     $user->save();
        //     return redirect("/admin/user");
        // }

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

        switch($user->gender){
            case 1:
                $user->name_gender = 'آقای';
                break;
            case 2:
                $user->name_gender = 'خانم';
                break;
            default:
                $user->name_gender = 'سایر';
                break;
        }

        $city_birth = City::where('id' , $user->place_birth)->first();
        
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

        return view('showData.inter' , compact('user' , 'city_birth' , 'step' , 'inters'));
    }

    public function tayidInter($id){
        $user = User::where('id' , $id)->first();
        $user->check_status = $user->check_status.',1';
        $user->status = '2';
        $user->save();
        return redirect("/admin/user/check/$id/8");
    }

    public function radInter($id , Request $req){
        $user = User::where('id' , $id)->first();
        $user->check_status = $user->check_status.',0';

        $newPart = $req->cheack_status . '_' . '7';

        // اگر desc_status خالی نبود، قبل از مقدار جدید یک کاما می‌گذاریم
        $user->desc_status = trim($user->desc_status);

        if (!empty($user->desc_status)) {
            $user->desc_status .= ',' . $newPart;
        } else {
            $user->desc_status = $newPart;
        }
        $user->status = '2';
        $user->save(); 
        return redirect("/admin/user/check/$id/8");
    }

        public function achev($id){
        $step = 8;
        $user = User::where('id' , $id)->first();
        $achevs= Achievement::where('user_id' , $id)->get();
        // // $title = 'م';
        // if($edu == null){
        //     $user->check_status = $user->check_status.',null';
        //     $user->save();
        //     return redirect("/admin/user");
        // }

        foreach($achevs as $ach){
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

        switch($user->gender){
            case 1:
                $user->name_gender = 'آقای';
                break;
            case 2:
                $user->name_gender = 'خانم';
                break;
            default:
                $user->name_gender = 'سایر';
                break;
        }

        $city_birth = City::where('id' , $user->place_birth)->first();
        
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

        return view('showData.achev' , compact('user' , 'city_birth' , 'step' , 'achevs'));
    }

    public function tayidAchev($id){
        $user = User::where('id' , $id)->first();
        $user->check_status = $user->check_status.',1';
        $user->status = '2';
        $user->save();
        return redirect("/admin/user/check/$id/9");
    }

    public function radAchev($id , Request $req){
        $user = User::where('id' , $id)->first();
        $user->check_status = $user->check_status.',0';

        $newPart = $req->cheack_status . '_' . '8';

        // اگر desc_status خالی نبود، قبل از مقدار جدید یک کاما می‌گذاریم
        $user->desc_status = trim($user->desc_status);

        if (!empty($user->desc_status)) {
            $user->desc_status .= ',' . $newPart;
        } else {
            $user->desc_status = $newPart;
        }
        $user->status = '2';
        $user->save(); 
        return redirect("/admin/user/check/$id/9");
    }

    public function pay($id){
        $step = 9;
        $user = User::where('id' , $id)->first();
        // $pay = User::where('img_pay' , 5)->where('user_id' , $id)->first();
        // // $title = 'م';
        // if($edu == null){
        //     $user->check_status = $user->check_status.',null';
        //     $user->save();
        //     return redirect("/admin/user");
        // }

        

        switch($user->gender){
            case 1:
                $user->name_gender = 'آقای';
                break;
            case 2:
                $user->name_gender = 'خانم';
                break;
            default:
                $user->name_gender = 'سایر';
                break;
        }

        $city_birth = City::where('id' , $user->place_birth)->first();
        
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

        return view('showData.showAchevment' , compact('user' , 'city_birth' , 'step'));
    }

    public function tayidPay($id){
        $user = User::where('id' , $id)->first();
        $user->check_status = $user->check_status.',1';
        $user->status = '2';
        $user->save();
        return redirect("/admin/user");
    }

    public function radPay($id , Request $req){
        $user = User::where('id' , $id)->first();
        $user->check_status = $user->check_status.',0';

        $newPart = $req->cheack_status . '_' . '9';

        // اگر desc_status خالی نبود، قبل از مقدار جدید یک کاما می‌گذاریم
        $user->desc_status = trim($user->desc_status);

        if (!empty($user->desc_status)) {
            $user->desc_status .= ',' . $newPart;
        } else {
            $user->desc_status = $newPart;
        }
        $user->status = '2';
        $user->save(); 
        return redirect("/admin/user");
    }

    public function finalYes($id){
        $user = User::where('id' , $id)->first();
        $user->status  = '4';
        $user->desc_status = null;
        $user->save();
        return redirect('/admin/setting/test/1');
    }

    public function finalNo($id){
        $user = User::where('id' , $id)->first();
        $user->status  = '3';
        $user->desc_status = null;
        $user->save();
        return redirect('/admin/setting/test/1');
    }

    // public function physical1($id){

    //     $step = 7;
    //     $user = User::where('id' , $id)->first();
    //     $physical = Physical::where('name_physical' , 1)->where('user_id' , $id)->first();
    //     $title = 'هیچ محدودیتی ندارم';

    //     if($physical == null){
    //         $user->check_status = $user->check_status.',null';
    //         $user->save();
    //         return redirect("/admin/user/check/$id/8");
    //     }

    //     switch($user->gender){
    //         case 1:
    //             $user->name_gender = 'آقای';
    //             break;
    //         case 2:
    //             $user->name_gender = 'خانم';
    //             break;
    //         default:
    //             $user->name_gender = 'سایر';
    //             break;
    //     }

    //     $city_birth = City::where('id' , $user->place_birth)->first();

    //     return view('showData.showPhysical' , compact('user' , 'city_birth' , 'step' , 'title' , 'physical'));
    // }

    // public function tayidPhysical1($id){
    //     $user = User::where('id' , $id)->first();
    //     $user->check_status = $user->check_status.',1';
    //     $user->save();
    //     return redirect("/admin/user/check/$id/8");
    // }

    // public function radPhysical1($id){
    //     $user = User::where('id' , $id)->first();
    //     $user->check_status = $user->check_status.',0';
    //     $user->save();
    //     return redirect("/admin/user/check/$id/8");
    // }

    // public function physical2($id){

    //     $step = 8;
    //     $user = User::where('id' , $id)->first();
    //     $physical = Physical::where('name_physical' , 2)->where('user_id' , $id)->first();
    //     $title = ' دارای محدودیت حرکتی';

    //     if($physical == null){
    //         $user->check_status = $user->check_status.',null';
    //         $user->save();
    //         return redirect("/admin/user/check/$id/9");
    //     }

    //     switch($user->gender){
    //         case 1:
    //             $user->name_gender = 'آقای';
    //             break;
    //         case 2:
    //             $user->name_gender = 'خانم';
    //             break;
    //         default:
    //             $user->name_gender = 'سایر';
    //             break;
    //     }

    //     $city_birth = City::where('id' , $user->place_birth)->first();

    //     return view('showData.showPhysical' , compact('user' , 'city_birth' , 'step' , 'title' , 'physical'));
    // }

    // public function tayidPhysical2($id){
    //     $user = User::where('id' , $id)->first();
    //     $user->check_status = $user->check_status.',1';
    //     $user->save();
    //     return redirect("/admin/user/check/$id/9");
    // }

    // public function radPhysical2($id){
    //     $user = User::where('id' , $id)->first();
    //     $user->check_status = $user->check_status.',0';
    //     $user->save();
    //     return redirect("/admin/user/check/$id/9");
    // }

    // public function physical3($id){

    //     $step = 9;
    //     $user = User::where('id' , $id)->first();
    //     $physical = Physical::where('name_physical' , 3)->where('user_id' , $id)->first();
    //     $title = '  محدودیت شنوایی';

    //     if($physical == null){
    //         $user->check_status = $user->check_status.',null';
    //         $user->save();
    //         return redirect("/admin/user/check/$id/10");
    //     }

    //     switch($user->gender){
    //         case 1:
    //             $user->name_gender = 'آقای';
    //             break;
    //         case 2:
    //             $user->name_gender = 'خانم';
    //             break;
    //         default:
    //             $user->name_gender = 'سایر';
    //             break;
    //     }

    //     $city_birth = City::where('id' , $user->place_birth)->first();

    //     return view('showData.showPhysical' , compact('user' , 'city_birth' , 'step' , 'title' , 'physical'));
    // }

    // public function tayidPhysical3($id){
    //     $user = User::where('id' , $id)->first();
    //     $user->check_status = $user->check_status.',1';
    //     $user->save();
    //     return redirect("/admin/user/check/$id/10");
    // }

    // public function radPhysical3($id){
    //     $user = User::where('id' , $id)->first();
    //     $user->check_status = $user->check_status.',0';
    //     $user->save();
    //     return redirect("/admin/user/check/$id/10");
    // }

    // public function physical4($id){

    //     $step = 10;
    //     $user = User::where('id' , $id)->first();
    //     $physical = Physical::where('name_physical' , 4)->where('user_id' , $id)->first();
    //     $title = '  محدودیت بینایی';

    //     if($physical == null){
    //         $user->check_status = $user->check_status.',null';
    //         $user->save();
    //         return redirect("/admin/user/check/$id/11");
    //     }

    //     switch($user->gender){
    //         case 1:
    //             $user->name_gender = 'آقای';
    //             break;
    //         case 2:
    //             $user->name_gender = 'خانم';
    //             break;
    //         default:
    //             $user->name_gender = 'سایر';
    //             break;
    //     }

    //     $city_birth = City::where('id' , $user->place_birth)->first();

    //     return view('showData.showPhysical' , compact('user' , 'city_birth' , 'step' , 'title' , 'physical'));
    // }

    // public function tayidPhysical4($id){
    //     $user = User::where('id' , $id)->first();
    //     $user->check_status = $user->check_status.',1';
    //     $user->save();
    //     return redirect("/admin/user/check/$id/11");
    // }

    // public function radPhysical4($id){
    //     $user = User::where('id' , $id)->first();
    //     $user->check_status = $user->check_status.',0';
    //     $user->save();
    //     return redirect("/admin/user/check/$id/11");
    // }

    // public function physical5($id){

    //     $step = 11;
    //     $user = User::where('id' , $id)->first();
    //     $physical = Physical::where('name_physical' , 5)->where('user_id' , $id)->first();
    //     $title = '  محدودیت گفتاری';

    //     if($physical == null){
    //         $user->check_status = $user->check_status.',null';
    //         $user->save();
    //         return redirect("/admin/user/check/$id/12");
    //     }

    //     switch($user->gender){
    //         case 1:
    //             $user->name_gender = 'آقای';
    //             break;
    //         case 2:
    //             $user->name_gender = 'خانم';
    //             break;
    //         default:
    //             $user->name_gender = 'سایر';
    //             break;
    //     }

    //     $city_birth = City::where('id' , $user->place_birth)->first();

    //     return view('showData.showPhysical' , compact('user' , 'city_birth' , 'step' , 'title' , 'physical'));
    // }

    // public function tayidPhysical5($id){
    //     $user = User::where('id' , $id)->first();
    //     $user->check_status = $user->check_status.',1';
    //     $user->save();
    //     return redirect("/admin/user/check/$id/12");
    // }

    // public function radPhysical5($id){
    //     $user = User::where('id' , $id)->first();
    //     $user->check_status = $user->check_status.',0';
    //     $user->save();
    //     return redirect("/admin/user/check/$id/12");
    // }

    // public function physical6($id){

    //     $step = 12;
    //     $user = User::where('id' , $id)->first();
    //     $physical = Physical::where('name_physical' , 6)->where('user_id' , $id)->first();
    //     $title = '  سایر';

    //     if($physical == null){
    //         $user->check_status = $user->check_status.',null';
    //         $user->status = '2';
    //         $user->save();
    //         return redirect("/admin/user");
    //     }

    //     switch($user->gender){
    //         case 1:
    //             $user->name_gender = 'آقای';
    //             break;
    //         case 2:
    //             $user->name_gender = 'خانم';
    //             break;
    //         default:
    //             $user->name_gender = 'سایر';
    //             break;
    //     }

    //     $city_birth = City::where('id' , $user->place_birth)->first();

    //     return view('showData.showPhysical' , compact('user' , 'city_birth' , 'step' , 'title' , 'physical'));
    // }

    // public function tayidPhysical6($id){
    //     $user = User::where('id' , $id)->first();
    //     $user->check_status = $user->check_status.',1';
    //     $user->status = '2';
    //     $user->save();
    //     return redirect("/admin/user");
    // }

    // public function radPhysical6($id){
    //     $user = User::where('id' , $id)->first();
    //     $user->check_status = $user->check_status.',0';
    //     $user->status = '2';
    //     $user->save();
    //     return redirect("/admin/user");
    // }

}
