<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Azmonha;
use App\Models\Banksoal;
use App\Models\SoalAzmon;
use Illuminate\Http\Request;
use Auth;
use Hekmatinasser\Verta\Verta;
use Illuminate\Support\Facades\Log;
use Morilog\Jalali\Jalalian;
use Validator;

class AzmonController extends Controller
{
    //
    public function azmon(){
        $azmonha = Azmonha::where('status' , 1)->get();

        foreach($azmonha as $azmon){
            $jalaliDate = new Jalalian(
                (int) $azmon->year,   // 1404
                (int) $azmon->month,  // 8
                (int) $azmon->day,    // 21
                (int) $azmon->clock,  // 11
                (int) $azmon->minute  // 42
            );

            $azmonDateStart = $jalaliDate->toCarbon()->setTimezone('Asia/Tehran');
            $duration = (int) $azmon->time_azmon;
            
            $azmonDateEnd = $azmonDateStart->copy()->addMinutes($duration);
            $now = now()->setTimezone('Asia/Tehran');
           
            if($now->lt($azmonDateStart)){
                $azmon->azmon_status = 1;
            }elseif($now->between($azmonDateStart, $azmonDateEnd)){
                $azmon->azmon_status = 2;
            }else{
                $azmon->azmon_status = 3;
            }
            //dd($azmon_status);
        }

        foreach($azmonha as $azmon){
            switch($azmon->no_soal){
                case 1:
                    $azmon->text_no_soal = 'تستی';
                    break;
                case 2:
                    $azmon->text_no_soal = 'تک کلمه ای';
                    break;
                case 3:
                    $azmon->text_no_soal = 'تستی و تک کلمه ای';
                    break;
                default:
                    $azmon->text_no_soal = 'سایر';
                    break;
            }

            switch($azmon->no_azmon){
                case 1:
                    $azmon->text_no_azmon = 'آزمون تخصصی';
                    break;
                case 2:
                    $azmon->text_no_azmon = ' اطلاعات عمومی';
                    break;
                case 3:
                    $azmon->text_no_azmon = 'زبان انگلیسی    ';
                    break;
                case 4:
                    $azmon->text_no_azmon = 'احکام و معارف اسلامی ';
                    break;
                case 5:
                    $azmon->text_no_azmon = ' هوش و استعداد ';
                    break;
                case 6:
                    $azmon->text_no_azmon = 'ادبیات فارسی';
                    break;
                default:
                    $azmon->text_no_azmon = 'سایر';
                    break;
            }

        }

        return view('azmon' , compact('azmonha'));
    }
    public function azmonStart($azmon_id){
        $answeredSoalIds = Answer::where('user_id', Auth::user()->id)->pluck('soal_id');
        $azmon = Azmonha::where('id' , $azmon_id)->first();
        $tedad = $azmon->tedad_soal;
        //return $tedad;
        $soalNums = SoalAzmon::where('azmon_id' , $azmon_id)->whereNotIn('soal_id', $answeredSoalIds)->inRandomOrder()->limit($tedad)->pluck('soal_id');
        
        $soal = Banksoal::whereIn('id' , $soalNums)->first();

       
        
        //return $soal;

        if (!$soal) {
        // وقتی دیگه سوالی باقی نمونده
            return redirect('/azmon')->with('message', 'آزمون تمام شد');
        }
        
        return view('show-azmon' , compact('soal' , 'azmon_id'));
    }

    public function azmonStartPost(Request $req){
        $azmon = new Answer();

        $azmon->soal_id = $req->soal_id;
        $azmon->javab = $req->question ?? null;
        $azmon->status = $req->type;
        $azmon->user_id = Auth::user()->id;
        $azmon->save();
        return redirect("/azmon/start/{$req->azmon_id}");

    }

    public function panelAzmon(){
        
        $azmons = Azmonha::get();

        foreach($azmons as $azmon){
            $jalaliDate = new Jalalian(
                (int) $azmon->year,   // 1404
                (int) $azmon->month,  // 8
                (int) $azmon->day,    // 21
                (int) $azmon->clock,  // 11
                (int) $azmon->minute  // 42
            );

            $azmonDateStart = $jalaliDate->toCarbon()->setTimezone('Asia/Tehran');
            $duration = (int) $azmon->time_azmon;
            $azmonDateEnd = $azmonDateStart->copy()->addMinutes($duration);
            $now = now()->setTimezone('Asia/Tehran');
           
            if($now->lt($azmonDateStart)){
                $azmon->azmon_status = 1;
            }elseif($now->between($azmonDateStart, $azmonDateEnd)){
                $azmon->azmon_status = 2;
            }else{
                $azmon->azmon_status = 3;
            }
            //dd($azmon->azmon_status);
        }

        
        
        foreach($azmons as $azmon){
            switch($azmon->no_azmon){
                case 1:
                    $azmon->text_azmon = 'آزمون تخصصی';
                    break;
                case 2:
                    $azmon->text_azmon = 'اطلاعات عمومی ';
                    break;
                case 3:
                    $azmon->text_azmon = ' زبان انگلیسی';
                    break;
                case 4:
                    $azmon->text_azmon = 'احکام و معارف اسلامی ';
                    break;
                case 5:
                    $azmon->text_azmon = 'هوش و استعداد ';
                    break;
                case 6:
                    $azmon->text_azmon = 'ادبیات فارسی ';
                    break;
                default:
                $azmon->text_azmon = 'سایر';
                break;
            }
            switch($azmon->no_soal){
                case 1:
                    $azmon->text_soal = 'تستی';
                    break;
                case 2:
                    $azmon->text_soal = 'تک کلمه ای  ';
                    break;
                case 3:
                    $azmon->text_soal = ' تستی و تک کلمه ای ';
                    break;
                default:
                $azmon->text_soal = 'سایر';
                break;
            }
            switch($azmon->status){
                case 0:
                    $azmon->text_status = 'آماده برگزاری نیست ';
                    break;
                case 1:
                    $azmon->text_status = 'آماده برگزاری ';
                    break;
                case 2:
                    $azmon->text_status = 'در حال برگزرای ';
                    break;
                case 3:
                    $azmon->text_status = 'برگزرای تمام شد ';
                    break;
                default:
                $azmon->text_status = 'سایر';
                break;
            }
        }

        return view('panel-azmon' , compact('azmons'));
    }

    public function azmonNew($id = null){

        $azmon = Azmonha::get();

        $editAzmon = null;
        if($id){
            $editAzmon = Azmonha::find($id);
        }
        return view('add-azmon' , compact('azmon' , 'editAzmon' ));
    }

    public function azmonNewPost(Request $req){

        $data = $req->all();

        $rules = [
            'no_azmon'      => 'required|string|max:255',
            'no_soal'       => 'required|integer|min:0',
            'onvan_azmon'   => 'required|string|max:255',

            'sath_azmon_1'  => 'nullable|integer|min:0',
            'sath_azmon_2'  => 'nullable|integer|min:0',
            'sath_azmon_3'  => 'nullable|integer|min:0',
            'sath_azmon_4'  => 'nullable|integer|min:0',

            'tedad_soal'    => 'required|integer|min:1',
            'description'   => 'nullable|string|max:1000',

            'time_azmon'    => 'required|string',
            'hor'           => 'required|string|min:0|max:23',
            'min'           => 'required|string|min:0|max:59',

            'day'           => 'required|integer|min:1|max:31',
            'mon'           => 'required|integer|min:1|max:12',
            'year'          => 'nullable|integer|min:1300|max:1500',

            'time_soal'     => 'required|integer|min:0',
            'time_delay'    => 'required|integer|min:0',
        ];

        $messages = [

            'no_azmon.required'     => 'نوع آزمون الزامی است.',
            'no_azmon.string'       => 'شماره آزمون باید به صورت متنی باشد.',
            'no_azmon.max'          => 'شماره آزمون نباید بیشتر از ۲۵۵ کاراکتر باشد.',
            'no_soal.required'      => 'نوع سؤال الزامی است.',
            'no_soal.integer'       => 'شماره سؤال باید عدد باشد.',
            'no_soal.min'           => 'شماره سؤال نمی‌تواند منفی باشد.',
            'onvan_azmon.required'  => 'عنوان آزمون الزامی است.',
            'onvan_azmon.string'    => 'عنوان آزمون باید متنی باشد.',
            'onvan_azmon.max'       => 'عنوان آزمون نباید بیشتر از ۲۵۵ کاراکتر باشد.',
            'sath_azmon_1.integer'  => 'سطح آزمون ۱ باید عدد باشد.',
            'sath_azmon_1.min'      => 'سطح آزمون ۱ نمی‌تواند منفی باشد.',
            'sath_azmon_2.integer'  => 'سطح آزمون ۲ باید عدد باشد.',
            'sath_azmon_2.min'      => 'سطح آزمون ۲ نمی‌تواند منفی باشد.',
            'sath_azmon_3.integer'  => 'سطح آزمون ۳ باید عدد باشد.',
            'sath_azmon_3.min'      => 'سطح آزمون ۳ نمی‌تواند منفی باشد.',
            'sath_azmon_4.integer'  => 'سطح آزمون ۴ باید عدد باشد.',
            'sath_azmon_4.min'      => 'سطح آزمون ۴ نمی‌تواند منفی باشد.',
            'tedad_soal.required'   => 'تعداد سؤالات الزامی است.',
            'tedad_soal.integer'    => 'تعداد سؤالات باید عدد باشد.',
            'tedad_soal.min'        => 'تعداد سؤالات باید حداقل ۱ باشد.',
            'description.string'    => 'توضیحات باید متنی باشد.',
            'description.max'       => 'توضیحات نباید بیشتر از ۱۰۰۰ کاراکتر باشد.',
            'time_azmon.required'   => 'زمان آزمون الزامی است.',
            'time_azmon.string'     => 'فرمت زمان آزمون معتبر نیست.',
            'hor.required'          => 'ساعت آزمون را وارد کنید.',
            'hor.min'               => 'ساعت نمی‌تواند کمتر از ۰ باشد.',
            'hor.max'               => 'ساعت باید بین ۰ تا ۲۳ باشد.',
            'min.required'          => 'دقیقه آزمون را وارد کنید.',
            'min.min'               => 'دقیقه نمی‌تواند کمتر از ۰ باشد.',
            'min.max'               => 'دقیقه باید بین ۰ تا ۵۹ باشد.',
            'day.required'          => 'روز آزمون را وارد کنید.',
            'day.integer'           => 'روز باید عدد باشد.',
            'day.min'               => 'روز نمی‌تواند کمتر از ۱ باشد.',
            'day.max'               => 'روز باید بین ۱ تا ۳۱ باشد.',
            'mon.required'          => 'ماه آزمون را وارد کنید.',
            'mon.integer'           => 'ماه باید عدد باشد.',
            'mon.min'               => 'ماه نمی‌تواند کمتر از ۱ باشد.',
            'mon.max'               => 'ماه باید بین ۱ تا ۱۲ باشد.',
            'year.integer'          => 'سال باید عدد باشد.',
            'year.min'              => 'سال نمی‌تواند کمتر از ۱۳۰۰ باشد.',
            'year.max'              => 'سال نمی‌تواند بیشتر از ۱۵۰۰ باشد.',
            'time_soal.required'    => 'زمان هر سؤال را وارد کنید.',
            'time_soal.integer'     => 'زمان سؤال باید عدد باشد.',
            'time_soal.min'         => 'زمان سؤال نمی‌تواند منفی باشد.',
            'time_delay.required'   => 'زمان تاخیر  در امتحان را وارد کنید.',
            'time_delay.integer'    => 'زمان فاصله باید عدد باشد.',
            'time_delay.min'        => 'زمان فاصله نمی‌تواند منفی باشد.',
        ];


        

        $validator = Validator::make($data, $rules, $messages);

         if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        if($req->azmon_id){
            $azmon = Azmonha::where('id' , $req->azmon_id)->first();
        }else{
            $azmon = new Azmonha();
        }
        $azmon->no_azmon = $req->no_azmon;
        $azmon->no_soal = $req->no_soal;
        $azmon->onvan_azmon = $req->onvan_azmon;
        $azmon->sath_soal = $req->sath_azmon_1;
        $azmon->sath_soal_2 = $req->sath_azmon_2;
        $azmon->sath_soal_3 = $req->sath_azmon_3;
        $azmon->sath_soal_4 = $req->sath_azmon_4;
        $azmon->tedad_soal = $req->tedad_soal ;
        $azmon->description = $req->description;
        $azmon->time_azmon = $req->time_azmon;
        $azmon->clock = $req->hor;
        $azmon->minute = $req->min;
        $azmon->day = $req->day;
        $azmon->month= $req->mon;
        $azmon->year = $req->year;
        $azmon->time_soal = $req->time_soal;
        $azmon->time_delay = $req->time_delay;
        $azmon->status = '0' ;

        $azmon->save();

        return redirect('/admin/azmon');
    }

    public function soalAzmon($id){

        $azmon = Azmonha::where('id' , $id)->first();

        $soal_azmon = soalAzmon::where('azmon_id' , $id)->pluck('soal_id')->toArray();

        $sathValues = [];
        if (!($azmon->sath_soal == null)) {
            $sathValues[] = $azmon->sath_soal;
        }
        if (!($azmon->sath_soal_2 == null)) {
            $sathValues[] = $azmon->sath_soal_2;
        }
        if (!($azmon->sath_soal_3 == null)) {
            $sathValues[] = $azmon->sath_soal_3;
        }
        if (!($azmon->sath_soal_4 == null)) {
            $sathValues[] = $azmon->sath_soal_4;
        }

        $soals = Banksoal::where('no_azmon', $azmon->no_azmon);

        if (!empty($sathValues)) {
            $soals->whereIn('sath_azmon', $sathValues);
        }

        if($azmon->no_soal == 3){
            $soals->whereIn('no_soal', [1, 2]);
        }
        if($azmon->no_soal == 1){
            $soals->where('no_soal' , 1);
        }
        if($azmon->no_soal == 2){
            $soals->where('no_soal' , 2);
        }

        $soals = $soals->get();

        foreach($soals as $soal){
            switch($soal->sath_azmon){
                case 1:
                    $soal->text_sath = 'آسان';
                    break;
                case 2:
                    $soal->text_sath = 'متوسط';
                    break;
                case 3:
                    $soal->text_sath = 'سخت';
                    break;
                case 4:
                    $soal->text_sath = 'خیلی سخت';
                    break;
                default:
                    $soal->text_sath = 'سایر';
            }
        }
        return view('add-soal' , compact('azmon' , 'soals' , 'soal_azmon'));
    }

    public function azmonDelete($id){
        $azmon = Azmonha::find($id);
        if ($azmon) {
            $azmon->delete();
        }
        return redirect()->back();
    }

    public function addSoalPost(Request $req){
        $azmon_id = $req->azmon_id;

        $soal_ids = $req->soal_id;

        if(!$soal_ids){
            return back()->with('error', 'هیچ سوالی انتخاب نشده است!');
        }

        SoalAzmon::where('azmon_id', $azmon_id)->delete();

        foreach ($soal_ids as $soal_id) {
            $soal_azmon = new SoalAzmon();

            $soal_azmon->azmon_id = $azmon_id;
            $soal_azmon->soal_id = $soal_id;
            $soal_azmon->save();

        }
        
        return redirect('/admin/azmon')->with('success', 'سوال‌ها با موفقیت اضافه شدند!');
    }

    public function activeAzmon($id){
        $azmon = Azmonha::where('id' , $id)->first();
        $soal_azmon = SoalAzmon::where('azmon_id' , $id)->count();
        if($soal_azmon >= $azmon->tedad_soal){
            $azmon->status = '1';
            $azmon->save();
            return redirect()->back()->with('success1', 'آزمون با موفقیت  فعال شد!');
        }else{
            return redirect()->back()->with('error', 'تعداد سئوال های انتخابی کمتر  مقدار مجاز میباشد!');
        }
    }

    public function unactiveAzmon($azmon_id){
        $azmon = Azmonha::where('id' , $azmon_id)->first();
        $azmon->status = '0';
        $azmon->save();
        return redirect()->back()->with('success2', 'آزمون با موفقیت  غیرفعال شد!');
    }

    
}
