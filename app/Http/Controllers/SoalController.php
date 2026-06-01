<?php

namespace App\Http\Controllers;

use App\Models\Banksoal;
use Illuminate\Http\Request;
use Validator;

class SoalController extends Controller
{
    //
    public function soal($id = null){
        $soals = Banksoal::get();

        $editSoal = null;
        if ($id) {
            $editSoal = Banksoal::find($id); // سوالی که باید ویرایش بشه
        }

        return view('soal' , compact('soals' , 'editSoal'));
    }

    public function soalPost(Request $req){
         $data = $req->all();

        $rule = [

            'no_soal' => 'required',
            'time_soal' => 'required',
            'no_azmon' => 'required',
            'sath_azmon' => 'required',
            'onvan_soal' => 'required',
            'javab_darest' => 'required',
            'javab_ghalt_one' => 'required',
            'javab_ghalt_two' => 'required',
            'javab_ghalt_three' => 'required',
            'excel_file' => 'nullable|file|mimes:xlsx,xls',
            
        ];

        $message = [
            
            'no_soal.required' => 'نوع سؤال الزامی است.',
            'time_soal.required' => 'تایم سؤال الزامی است.',
            'no_azmon.required' => 'نوع آزمون الزامی است.',
            'sath_azmon.required' => 'سطح آزمون الزامی است.',
            'onvan_soal.required' => 'عنوان سؤال الزامی است.',
            'javab_darest.required' => 'پاسخ درست الزامی است.',
            'javab_ghalt_one.required' => 'پاسخ غلط اول الزامی است.',
            'javab_ghalt_two.required' => 'پاسخ غلط دوم الزامی است.',
            'javab_ghalt_three.required' => 'پاسخ غلط سوم الزامی است.',
            'excel_file.required' => 'لطفاً فایل اکسل را انتخاب کنید.',
            'excel_file.file' => 'فایل انتخاب‌شده معتبر نیست.',
            'excel_file.mimes' => 'فرمت فایل باید xlsx یا xls باشد.',
            
        ];

        $validator = Validator::make($data,$rule,$message);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if ($req->id) {
            $soal = Banksoal::where('id' , $req->id)->first();
        } else {
            $soal = new Banksoal();
        }
        $soal->no_soal = $req->no_soal;
        $soal->time_soal = $req->time_soal;
        $soal->no_azmon = $req->no_azmon;
        $soal->sath_azmon = $req->sath_azmon;
        $soal->onvan_soal = $req->onvan_soal;
        $soal->javab_darest = $req->javab_darest;
        $soal->javab_ghalt_one = $req->javab_ghalt_one;
        $soal->javab_ghalt_two = $req->javab_ghalt_two;
        $soal->javab_ghalt_three = $req->javab_ghalt_three;
        $soal->save();
        return redirect('/admin/soal');
    }

    public function soalDelete($id){
        $soal = Banksoal::find($id);
        if ($soal) {
            $soal->delete();
        }
        return redirect()->back();
    }

}
