<?php

namespace App\Exports;


use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Morilog\Jalali\Jalalian;
use App\Models\User;
use App\Models\ExamType;
use App\Models\Skill;
use App\Models\WorkExperience;
use App\Models\Education;
use App\Models\Correction;
class fExport implements FromView,WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
//    public function collection()
//    {
//        return User::all();
//    }

    /**
     * @return View
     */
    public function view(): View
    {
        // $type=ExamType::where('major','كامپيوتر')
        // ->pluck('user_id');
        $users=User::where('peyment','موفق')->
        // whereIn('id',$type)->
        get();
        
        // foreach($users as $user){
        //     $user['skill']=Skill::where('user_id',$user->id)->get();
        //     $user['edu']=Education::where('user_id',$user->id)->get();

        // }
        return view('excell4',compact('users'));


        $users=Correction::get();
        return view('excell2',compact('users'));

        $users=User::skip(1000)->take(1000)->get();
        foreach($users as $user){
            $user['exam']=ExamType::where('user_id',$user->id)->get();
            $user['work']=WorkExperience::where('user_id',$user->id)->get();
            $user['edu']=Education::where('user_id',$user->id)->get();
        }

        return view('excell',compact('users'));
    }

    /**
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $cellRange = 'A1:Z1'; // All headers
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(14);
            },
        ];
    }

    function convert($string) {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $arabic = ['٩', '٨', '٧', '٦', '٥', '٤', '٣', '٢', '١','٠'];

        $num = range(0, 9);
        $convertedPersianNums = str_replace($persian, $num, $string);
        $englishNumbersOnly = str_replace($arabic, $num, $convertedPersianNums);

        return $englishNumbersOnly;
    }
}
