<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Filter;
use App\Models\Physical;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;

class StatusController extends Controller
{
    //
    public function showStatus(){
        return view('status-user');
    }
    public function final(Request $req){
        $data = $req->all();

        $rule = [
            'fileInput12' => 'required',

            

        ];

        $message = [
            'fileInput12.required' => 'لطفا عکس فیش پرداختی خود را بارگذاری کنید',
        ];

        $validator = Validator::make($data,$rule,$message);
        if($validator->fails()){
            session(['currentStep' => 9]);
            return redirect()->back()->withErrors($validator)->withInput();
        }
        

        $user = User::where('id' , Auth::user()->id)->first();
        $user->status = '1';
        if($req->hasfile('fileInput12')){
            $file  =$req->file('fileInput12');
            $file_name = time() . "." . $file->getClientOriginalExtension();
            $destination_path = 'files/fileInput12';
            $file->move($destination_path , $file_name);
            $user->img_pay=$destination_path . '/' . $file_name;
        }
        $user->save(); 
        session(['currentStep' => 1]);
        return redirect('/')->with('signUpComplete' , 'ثبت نهایی با موفقیت انجام شد!');

    }

    public function filterUser(){
        $users = User::where('status' ,  '3')->get();

        $filter1 = Filter::where('name' , 'age_start')->first();
        $filter2 = Filter::where('name' , 'age_end')->first();
        $filter3 = Filter::where('name' , 'score')->first();
        $filter4 = Filter::where('name' , 'people')->first();
        $filter5 = Filter::where('name' , 'gender1')->first();
        $filter6 = Filter::where('name' , 'gender2')->first();
        $filter7 = Filter::where('name' , 'marriage1')->first();
        $filter8 = Filter::where('name' , 'marriage2')->first();
        $filter9 = Filter::where('name' , 'religion1')->first();
        $filter10 = Filter::where('name' , 'religion2')->first();
        $filter11 = Filter::where('name' , 'religion3')->first();
        $filter12 = Filter::where('name' , 'degree')->pluck('value');
        //return $filter12;

        $filter17 = Filter::where('name' , 'military1')->first();
        $filter18 = Filter::where('name' , 'military2')->first();
        $filter19 = Filter::where('name' , 'military3')->first();

        $filter20 = Filter::where('name' , 'health1')->first();
        $filter21 = Filter::where('name' , 'health2')->first();
        $filter22 = Filter::where('name' , 'health3')->first();
        $filter23 = Filter::where('name' , 'health4')->first();
        $filter24 = Filter::where('name' , 'health5')->first();

        

        foreach($users as $user){
            $status = true;

            $edu = Education::where('user_id' , $user->id)->orderBy('degree', 'desc')->first();
            $health = Physical::where('user_id' , $user->id)->orderBy('name_physical', 'desc')->first();
            $now = Carbon::now();
            $age = $now->diffInYears($user->birtday);

            if($filter1 || $filter2){
                if(
                    ($filter1 && $age < $filter1->value) || ($filter2 && $age > $filter2->value)){
                    $status = false;
                    //return 1;
                }  
            }

            if($filter12){
               if(!in_array($user->edu , $filter12->toArray())){
                    $status = false;
               } 
            }

            if($filter3){
                if($edu->score < $filter3->value){
                    $status = false;
                    //return 3;
                }
            }

            if($filter4){
                if($user->sponsored_persons >= $filter4->value){
                    $status = false;
                    //return 4;
                }
            }

            if($filter5 || $filter6){
                if(
                    ($filter5->value && $user->gender != $filter5->value) || ($filter6->value && $user->gender != $filter6->value)){
                        $status = false;
                        //return 5;
                }
            }

            if($filter7 || $filter8){
                if(
                    ($filter7->value && $user->marital_status != $filter7->value) || ($filter8->value && $user->marital_status != $filter8->value)){
                        $status = false;
                        //return 6;
                    }
            }

            if($filter9 || $filter10 || $filter11){
                if(
                    ($filter9->value && $user->religion != $filter9->value) || ($filter10->value && $user->religion != $filter10->value) || ($filter11->value && $user->religion != $filter11->value)){
                    $status = false;
                    //return 7;   
                }
            }

            if($filter17 || $filter18 || $filter19){
                if(
                    ($filter17->value && $user->kedmat != $filter17->value) || ($filter18->value && $user->kedmat != $filter18->value) || ($filter19->value && $user->kedmat != $filter19->value)){
                    $status = false;
                    //return 8;
                }
            }

            if($filter20){
                if($filter20->value){
                    $salamati=Physical::where('user_id' , $user->id)->where('name_physical',1)->first();
                    if($salamati){
                        $status = false;
                    } 
                }
            }
            if($filter21){
                if($filter21->value){
                    $salamati=Physical::where('user_id' , $user->id)->where('name_physical',2)->first();
                    if($salamati){
                        $status = false;
                    }  
                }
            }         
            if($filter22){
                if($filter22->value){
                    $salamati=Physical::where('user_id' , $user->id)->where('name_physical',3)->first();
                    if($salamati){
                        $status = false;
                    } 
                }
            }    
            if($filter23){
                if($filter23->value ){
                    $salamati=Physical::where('user_id' , $user->id)->where('name_physical',4)->first();
                    if($salamati){
                        $status = false;
                    }
                }
            }
            if($filter24){
                if($filter24->value ){
                    $salamati=Physical::where('user_id' , $user->id)->where('name_physical',5)->first();
                    if($salamati){
                        $status = false;
                    }
                }
            }
                   
            

            if ($status) {
                $user->status = '5';
                // return '33';
            } else {
                $user->status = '4'; 
                // return '32';
            }
            $user->save();
               
        }
        return redirect('/admin/filter')->with('success', 'فیلترها با موفقیت اعمال شدند!');
    }
}
