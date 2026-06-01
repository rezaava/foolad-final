<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\City;
use App\Models\Education;
use App\Models\Interest;
use App\Models\Physical;
use App\Models\Skill;
use App\Models\User;
use App\Models\WorkExperience;
use Hekmatinasser\Verta\Facades\Verta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    //
    public function profileUser(){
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
            // case 2:
            //     $user->edu_text = 'سیکل ';
            //     break;
            case 3:
                $user->edu_text = ' دیپلم';
                break;
            case 4:
                $user->edu_text = 'کاردانی ';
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
        return view('profile' , compact('user' , 'edus' , 'works' , 'skills' , 'physicals' , 'inters' , 'achiev'));
    }
}
