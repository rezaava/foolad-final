<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Education;
use App\Models\ExamType;
use App\Models\Pay;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Hekmatinasser\Verta\Facades\Verta;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use Auth;
use App\Models\Permission;
use App\Models\Test;
use App\Models\WorkExperience;
use Exception;
use Illuminate\Support\Facades\Storage;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use PgSql\Lob;

class AdminController extends Controller
{
    //

    public function renameFiles()
    {
        $users = User::all();
    
       foreach ($users as $user) {
    if (empty($user->img_user)) continue; // اگر مسیر خالی است رد شود

    $test = explode('files/fileInput4/', $user->img_user);
    $oldFileName = end($test);

    if (empty($oldFileName)) continue; // اگر نام فایل پیدا نشد رد شود

    $oldPath = public_path('files/fileInput4/' . $oldFileName);
    $extension = pathinfo($oldFileName, PATHINFO_EXTENSION);
    $newFileName = $user->code_id . '.' . $extension;
    $newPath = public_path('files/fileInput4/' . $newFileName);

    if (File::exists($oldPath)) {
        File::move($oldPath, $newPath);
    } else {
        Log::warning("فایل یافت نشد: $oldPath");
    }
}
    }




    public function dashboard()
    {
        // $user = Auth::user();
        // $test = Test::where('code' , $user->code)->first();
        //return $user;
        return view('dashboard' );
    }

    public function pdfCard(){
        $tests = Test::where('accepted' , 'مجاز')->get();
        foreach($tests as $test){
            $user = User::where('code_id' , $test->code)->first();
            $test['user'] = $user;
        }
        return $tests->count();
        $pdf = PDF::loadView("pdf_num_card" , compact('tests'));
        return $pdf->stream("foolad.pdf");
    }

    public function user()
    {
        $users = User::where('status', '1')->get();
                 $now = Carbon::now();

        if ($users) {

            foreach ($users as $user) {
             $shamsi = Verta::instance($user->created_at)->format('Y/m/d');
                $user['shamsi'] = $shamsi;
                $age = $now->diffInYears($user->birtday);

                $user['age'] = $age;
                
            }
                                  /*
                switch ($user->edu) {
                    case 1:
                        $user->edu_text = 'بی سواد';
                        break;
                    case 2:
                        $user->edu_text = 'سیکل ';
                        break;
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
               
                $city_birth = City::where('id', $user->place_birth)->first();
                $city_birth_2 = City::where('id', $user->aderess_birt_2)->first();
                $user['city_birth'] = $city_birth;
                $user['city_birth_2'] = $city_birth_2;

                $city = City::where('id', $user->city)->first();
                $city_2 = City::where('id', $user->city2)->first();
                $user['city'] = $city;
                $user['city_2'] = $city_2;

               

                switch ($user->kedmat) {
                    case 1:
                        $user->sarbazi = 'سربازی رفته';
                        break;
                    case 2:
                        switch ($user->kedmat2) {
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

                switch ($user->gender) {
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

                switch ($user->marital_status) {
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

                switch ($user->religion) {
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

                $farsi_date = verta($user->birtday)->format('Y/m/d');

                $user['farsi_date'] = $farsi_date;

                $madrak = Education::where('user_id', $user->id)->orderByDesc('degree')->first();
                if ($madrak) {
                    switch ($madrak->degree) {
                        case 1: // بدون کوتیشن
                            $madrak->degree_name = 'سیکل';
                            break;
                        case 2:
                            $madrak->degree_name = 'دیپلم';
                            break;
                        case 3:
                            $madrak->degree_name = 'کارشناسی';
                            break;
                        case 4:
                            $madrak->degree_name = 'کارشناسی ارشد';
                            break;
                        case 5:
                            $madrak->degree_name = 'دکتری';
                            break;
                        default:
                            $madrak->degree_name = 'سایر';
                            break;
                    }
                    $user['madrak'] = $madrak;
                }
            }
        */
            // return $user;
            return view('user', compact('users'));
        } else {
            return view('user');
        }
    }

    public function setting()
    {
        return view('setting');
    }

    public function settingPosterPost(Request $req)
    {
        $poster = Setting::where('name', 'poster')->first();

        if ($req->hasfile('fileInput')) {
            $file  = $req->file('fileInput');
            $file_name = time() . "." . $file->getClientOriginalExtension();
            $destination_path = 'files/poster';
            $file->move($destination_path, $file_name);
            $poster->value = $destination_path . '/' . $file_name;
        }
        $poster->save();
        return redirect()->back();
    }

    public function settingLogoPost(Request $req)
    {

        $logo = Setting::where('name', 'logo')->first();

        if ($req->hasfile('fileInput1')) {

            $file1 = $req->file('fileInput1');
            $file_name1 = time() . "." . $file1->getClientOriginalExtension();
            $destination_path1 = 'files/logo';
            $file1->move($destination_path1, $file_name1);
            $logo->value = $destination_path1 . '/' . $file_name1;
        }

        $logo->save();
        return redirect()->back();
    }

    public function worker()
    {
        $users = User::where('status', 5)->with('roles')->get();
        return view('worker', compact('users'));
    }
    public function edit($id)
    {
        $user = User::with('permissions')->findOrFail($id);
        $permissions = Permission::all();

        return response()->json([
            'user' => $user,
            'permissions' => $permissions,
            'userPermissions' => $user->permissions->pluck('id')->toArray()
        ]);
    }
    public function searchUser(Request $request)
    {
        $request->validate([
            'query' => 'required'
        ]);

        $query = $request->query('query');

        $user = User::where('phone', $query)
            ->orWhere('code_id', $query)
            ->first();

        if (!$user) {
            return response()->json([
                'status' => 'not_found'
            ]);
        }

        $permissions = Permission::all();

        return response()->json([
            'status' => 'found',
            'user' => $user,
            'permissions' => $permissions
        ]);
    }



    public function storeWorker(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);


        $permissions = $request->input('permissions', []);

        if (!is_array($permissions)) {
            $permissions = [];
        }

        $user = User::find($request->user_id);

        $user->status = 5;
        $user->save();

        $user->permissions()->sync($permissions);

        return response()->json(['status' => 'success']);
    }


    // ذخیره مجوزهای جدید
    public function update(Request $request, $id)
    {
        $request->validate([
            'permissions' => 'array'
        ]);

        $user = User::findOrFail($id);

        // مجوزها مستقیم به کاربر متصل می‌شوند
        $user->permissions()->sync($request->permissions ?? []);

        return response()->json([
            'status' => 'success',
            'message' => 'مجوزها با موفقیت ذخیره شدند'
        ]);
    }

    public function workerPost(Request $req)
    {
        $user = new User();
        $user->name = $req->name;
        $user->family = $req->family;
        $user->code_id = $req->code_id;
        $user->phone = $req->phone;
        $user->password = bcrypt($req->phone);
        $user->status = '5';
        $user->save();
        if ($req->role == 1) {
            $user->addRole('admin_soal');
        } elseif ($req->role == 2) {
            $user->addRole('admin_azmon');
        } elseif ($req->role == 3) {
            $user->addRole('admin_interview');
        } elseif ($req->role == 4) {
            $user->addRole('admin_control');
        } else {
            $user->addRole('user');
        }
        return redirect()->back();
    }

    public function gneratImg()
    {
        $user = Test::where('code' , Auth::user()->code)->first();
        $pdf = PDF::loadView("card_azmon_pdf" , compact('user'));
        return $pdf->stream("azmon_foolad.pdf");
    }

    public function test1()
    {

        $users = User::where('desc_status' ,"!=", null)->get();

        if ($users) {

            $statuses = [];

            foreach ($users as $user) {

                // لیست مرحله‌ها برای هر کاربر
                $rawStatuses = explode(',', $user->desc_status);
                $statuses[$user->id] = [];

                foreach ($rawStatuses as $status) {
                
                    $step = explode('_', $status);
                    $stepNum = $step[1] ?? null;
                    $reason = $step[0] ?? null;
                    
                
                    switch ($stepNum) {
                        case '1':
                            $step_text = 'مرحله تایید مشخصات';
                            break;
                        case '2':
                            $step_text = 'مرحله تایید مدرک تحصیلی فوق دیپلم';
                            break;
                        case '3':
                            $step_text = 'مرحله تایید مدرک تحصیلی دیپلم';
                            break;
                        case '4':
                            $step_text = 'مرحله تایید مدرک تحصیلی لیسانس';
                            break;
                        case '5':
                            $step_text = 'مرحله تایید مدرک تحصیلی فوق لیسانس';
                            break;
                        case '6':
                            $step_text = 'مرحله تایید مدرک تحصیلی دکترا';
                            break;
                        case '7':
                            $step_text = 'مرحله تایید فیش پرداخت';
                            break;
                        default:
                            $step_text = 'سایر';
                    }
                
                    // ذخیره مرحله به صورت آرایه (رفع کامل خطا)
                    $statuses[$user->id][] = [
                        'reason' => $reason, // دلیل بدون عدد
                        'step' => $step_text,
                    ];
                }

                // پیدا کردن ادمین مربوط
                $admin = User::find($user->admin_check);
                $user['admin'] = $admin;
            }

            return view('finalDegree' , compact('users' , 'statuses'));
        }

    }

    public function test2(){

        $zer30 = User::whereIn('status' , [1,2])->where('age_status' , 1)->count(); 
        $up37 = User::whereIn('status' , [1,2])->where('age_status' , 2)->count(); 
        $bet3037 = User::whereIn('status' , [1,2])->where('age_status' , 3)->count(); 
        $bet3035 = User::whereIn('status' , [1,2])->where('age_status' , 4)->count(); 
        $userNull = User::whereIn('status' , [1,2])->whereNull('age_status')->count(); 

        $pardakhtok=User::whereIn('status',[1,2])->where('pay',1)->count();
        $pardakht2=User::whereIn('status',[1,2])->where('pay',2)->count();
        $pardakht3=User::whereIn('status',[1,2])->where('pay',3)->count();
        $pardakhtno=User::whereIn('status',[0])->where('pay','>',0)->count();
        $nook=User::whereIn('status',[1,2])->where('pay',0)->count();
        $noPay = Pay::where('status'  ,0)->count();

        
        
        $bemeh_1 = WorkExperience::where('bemeh' , 1)->pluck('user_id');
        $bemeh_2 = WorkExperience::where('bemeh' , 2)->pluck('user_id');
        $bemeh_3 = WorkExperience::where('bemeh' , 3)->pluck('user_id');

        $user_bemeh_1 = User::whereIn('id' , $bemeh_1)->count();
        $user_bemeh_2 = User::whereIn('id' , $bemeh_2)->count();
        $user_bemeh_3 = User::whereIn('id' ,$bemeh_3)->count();

        $pardakhtok=User::whereIn('status',[1,2])->where('pay',1)->count();
        $pardakht2=User::whereIn('status',[1,2])->where('pay',2)->count();
        $pardakht3=User::whereIn('status',[1,2])->where('pay',3)->count();
        $pardakhtno=User::whereIn('status',[0])->where('pay','>',0)->count();
        $nook=User::whereIn('status',[1,2])->where('pay',0)->count();
        $noPay = Pay::where('status'  ,0)->count();

        return view('reqDegree' , compact('zer30' , 'up37' , 'bet3035' , 'bet3037' , 'user_bemeh_1' , 'user_bemeh_2' , 'user_bemeh_3' , 'pardakhtok' , 'pardakht2' , 'pardakht3' , 'pardakhtno' , 'nook' , 'noPay'));
    }

    public function test3()
    {
        $users = User::where('status' ,'>', '0')->get();
        if ($users) {
            foreach ($users as $user) {
                switch ($user->edu) {
                    case 1:
                        $user->edu_text = 'بی سواد';
                        break;
                    case 2:
                        $user->edu_text = 'سیکل ';
                        break;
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
                $now = Carbon::now();
                $age = $now->diffInYears($user->birtday);

                $city_birth = City::where('id', $user->place_birth)->first();
                $city_birth_2 = City::where('id', $user->aderess_birt_2)->first();
                $user['city_birth'] = $city_birth;
                $user['city_birth_2'] = $city_birth_2;

                $city = City::where('id', $user->city)->first();
                $city_2 = City::where('id', $user->city2)->first();
                $user['city'] = $city;
                $user['city_2'] = $city_2;

                $shamsi = Verta::instance($user->created_at)->format('Y/m/d');
                $user['shamsi'] = $shamsi;
                $user['age'] = $age;

                switch ($user->kedmat) {
                    case 1:
                        $user->sarbazi = 'سربازی رفته';
                        break;
                    case 2:
                        switch ($user->kedmat2) {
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

                switch ($user->gender) {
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

                switch ($user->marital_status) {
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

                switch ($user->religion) {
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

                $farsi_date = verta($user->birtday)->format('Y/m/d');

                $user['farsi_date'] = $farsi_date;

                $madrak = Education::where('user_id', $user->id)->orderByDesc('degree')->first();
                if ($madrak) {
                    switch ($madrak->degree) {
                        case 1: // بدون کوتیشن
                            $madrak->degree_name = 'سیکل';
                            break;
                        case 2:
                            $madrak->degree_name = 'دیپلم';
                            break;
                        case 3:
                            $madrak->degree_name = 'کارشناسی';
                            break;
                        case 4:
                            $madrak->degree_name = 'کارشناسی ارشد';
                            break;
                        case 5:
                            $madrak->degree_name = 'دکتری';
                            break;
                        default:
                            $madrak->degree_name = 'سایر';
                            break;
                    }
                    $user['madrak'] = $madrak;
                }

                switch ($user->status) {

                    case 0:
                        $user->text_status = 'ثبت نام تکمیل نشده';
                        break;
                    
                    case 1:
                        $user->text_status = 'ثبت نام تکمیل و ارسال به کارشناس';
                        break;
                    
                    case 2:
                        // بررسی شده توسط کارشناس
                        if (!empty($user->desc_status)) {
                            // کارشناس ایراد گرفته
                            $user->text_status = 'رد اولیه توسط کارشناس - منتظر تصمیم مدیر';
                        } else {
                            // کارشناس تایید کرده
                            $user->text_status = 'تایید اولیه توسط کارشناس';
                        }
                        break;
                    
                    case 3:
                        $user->text_status = 'غیر مجاز برای شرکت در آزمون توسط مدیر';
                        break;
                    
                    case 4:
                        $user->text_status = 'مجاز برای شرکت در آزمون توسط مدیر';
                        break;
                    
                    default:
                        $user->text_status = 'وضعیت نامشخص';
                        break;
                    }

            }
            return view('list_user', compact('users'));
        }
    }
    public function test4()
    {
        return view('result_azmon');
    }
    public function test5()
    {
        return view('menage_interview');
    }
    public function test6()
    {
        return view('result_interview');
    }
    public function test7()
    {
        return view('list_admission');
    }

    public function listAzmon(){

        $bemeh_1 = WorkExperience::where('bemeh' , 1)->pluck('user_id');
        $bemeh_2 = WorkExperience::where('bemeh' , 2)->pluck('user_id');
        $bemeh_3 = WorkExperience::where('bemeh' , 3)->pluck('user_id');
        $bemeh_4 = WorkExperience::whereNull('bemeh' )->pluck('user_id');

        $user_bemeh_1 = User::whereIn('age_status',[1,3,4])->whereIn('id' , $bemeh_1)->count();
        $user_bemeh_2 = User::whereIn('age_status',[1,3,4])->whereIn('id' , $bemeh_2)->count();
        $user_bemeh_3 = User::whereIn('age_status',[1,3,4])->whereIn('id' ,$bemeh_3)->count();
        
        $user_bemeh_4 = User::whereIn('age_status',[1,3,4])->whereIn('id' ,$bemeh_4)->count();
        
        
        $users_5=User::where('status',0)->pluck('id');
        
        $users=User::whereIn('status',[1,2])->whereIn('age_status',[1,3,4])->pluck('id');
        $users_2=User::whereIn('status',[1,2])->whereIn('age_status',[1,3,4])->count();
        $users_3=User::whereIn('status',[0])->count();
        $users_4=User::whereIn('status',[99])->count();

        $typeDiploma = ExamType::where('level' , 'diploma')->whereIn('user_id',$users)->pluck('user_id');
        $typeDiploma=User::whereIn('id',$typeDiploma)->whereIn('status',[1,2])->whereIn('age_status',[1,3,4])->count();
        $typeBachelor = ExamType::where('level' , 'bachelor')->whereIn('user_id',$users)->pluck('user_id');
        $typeBachelor=User::whereIn('id',$typeBachelor)->whereIn('status',[1,2])->whereIn('age_status',[1,3,4])->count();
        
        
        $typeAssociate = ExamType::where('level' , 'associate')->whereIn('user_id',$users)->pluck('user_id');
        $typeAssociate=User::whereIn('id',$typeAssociate)->whereIn('status',[1,2])->whereIn('age_status',[1,3,4])->count();
        
        
        
        $typeDiplomaNo = ExamType::where('level' , 'diploma')->whereIn('user_id',$users_5)->count();
        $typeBachelorNo = ExamType::where('level' , 'bachelor')->whereIn('user_id',$users_5)->count();
        $typeAssociateNo = ExamType::where('level' , 'associate')->whereIn('user_id',$users_5)->count();

        $user_id = ExamType::pluck('user_id');

        $typeNo = User::whereIn('status',[1,2])->whereNotIn('id' , $user_id)->count();
        $typeNoNo = User::whereIn('status',[0])->whereNotIn('id' , $user_id)->count();

        $diplom_mechanik=ExamType::where('level','diploma')->whereIn('user_id',$users)->where('major','مكانيك')->count();
        $diplom_bargh=ExamType::where('level','diploma')->whereIn('user_id',$users)->where('major','برق')->count();
        $diplom_meta=ExamType::where('level','diploma')->whereIn('user_id',$users)->where('major','متالورژي')->count();
        $diplom_computer=ExamType::whereIn('user_id',$users)->where('level','diploma')->where('major','كامپيوتر')->count();
        $diplom_reyazi=ExamType::whereIn('user_id',$users)->where('level','diploma')->where('major','رياضي فيزيك')->count();
        $diplom_tajrobi=ExamType::whereIn('user_id',$users)->where('level','diploma')->where('major','علوم تجربي ')->count();
        $diplom_ensani=ExamType::whereIn('user_id',$users)->where('level','diploma')->where('major','علوم انساني ')->count();
        $diplom_sayer=ExamType::whereIn('user_id',$users)->where('level','diploma')->where('major','ساير رشته هاي فني')->count();
        $diplom_ranadeh=ExamType::whereIn('user_id',$users)->where('level','diploma')->where('major','راننده پايه يك')->count();

        $associate_mechanik=ExamType::whereIn('user_id',$users)->where('level','associate')->where('major','مكانيك')->count();
        $associate_bargh=ExamType::whereIn('user_id',$users)->where('level','associate')->where('major','برق')->count();
        $associate_meta=ExamType::whereIn('user_id',$users)->where('level','associate')->where('major','متالورژي')->count();
        $associate_computer=ExamType::whereIn('user_id',$users)->where('level','associate')->where('major','كامپيوتر')->count();
        $associate_shemi=ExamType::whereIn('user_id',$users)->where('level','associate')->where('major','شيمي')->count();
        $associate_tajrobi=ExamType::whereIn('user_id',$users)->where('level','associate')->where('major','فوريت هاي پزشكي')->count();

        $bachelor_mechanik=ExamType::whereIn('user_id',$users)->where('level','bachelor')->where('major','مكانيك')->count();
        $bachelor_bargh=ExamType::whereIn('user_id',$users)->where('level','bachelor')->where('major','برق')->count();
        $bachelor_meta=ExamType::whereIn('user_id',$users)->where('level','bachelor')->where('major','متالورژي')->count();
        $bachelor_computer=ExamType::whereIn('user_id',$users)->where('level','bachelor')->where('major','كامپيوتر و فناوري اطلاعات')->count();
        $bachelor_sanaye=ExamType::whereIn('user_id',$users)->where('level','bachelor')->where('major','صنايع')->count();
        $bachelor_omran=ExamType::whereIn('user_id',$users)->where('level','bachelor')->where('major','عمران')->count();
        $bachelor_hse=ExamType::whereIn('user_id',$users)->where('level','bachelor')->where('major','HSE')->count();
        $bachelor_hoghog=ExamType::whereIn('user_id',$users)->where('level','bachelor')->where('major','حقوق')->count();
        $bachelor_mali=ExamType::whereIn('user_id',$users)->where('level','bachelor')->where('major','مالي')->count();
        $bachelor_hasab=ExamType::whereIn('user_id',$users)->where('level','bachelor')->where('major','حسابداري')->count();
        $bachelor_bazargani=ExamType::whereIn('user_id',$users)->where('level','bachelor')->where('major','بازرگاني')->count();
        $bachelor_behdash=ExamType::whereIn('user_id',$users)->where('level','bachelor')->where('major','بهداشت حرفه اي')->count();

        $zer30 = User::whereIn('status' , [1,2])->where('age_status' , 1)->count(); 
        $up37 = User::whereIn('status' , [1,2])->where('age_status' , 2)->count(); 
        $bet3037 = User::whereIn('status' , [1,2])->where('age_status' , 3)->count(); 
        $bet3035 = User::whereIn('status' , [1,2])->where('age_status' , 4)->count(); 
        $userNull = User::whereIn('status' , [1,2])->whereNull('age_status')->count(); 

        $betNot = User::whereIn('status' , [1,2])->whereNotIn('age_status' , [1,3,4])->count(); 

        $pardakhtok=User::whereIn('status',[1,2])->where('pay',1)->count();
        $pardakht2=User::whereIn('status',[1,2])->where('pay',2)->count();
        $pardakht3=User::whereIn('status',[1,2])->where('pay',3)->count();
        $pardakhtno=User::whereIn('status',[0])->where('pay','>',0)->count();
        $nook=User::whereIn('status',[1,2])->where('pay',0)->count();
        $noPay = Pay::where('status'  ,0)->count();

        
        
        return view('listAzmon' , compact(
            'users_4',
            'users_3',
            'users_2',
            'betNot',
            'user_bemeh_1',
            'user_bemeh_4',
            'user_bemeh_2',
            'user_bemeh_3',
            'typeNoNo',
            'typeNo',
            'noPay',
            'pardakhtok',
            'pardakht2',
            'pardakht3',
            'pardakhtno',
            'nook',

            'zer30',
            'up37',
            'bet3037',
            'bet3035',
            'userNull',
            'typeDiplomaNo',
            'typeDiploma',
            'typeBachelorNo',
            'typeBachelor',
            'typeAssociateNo',
            'typeAssociate',

    'diplom_mechanik',
    'diplom_bargh',
    'diplom_meta',
    'diplom_computer',
    'diplom_reyazi',
    'diplom_tajrobi',
    'diplom_ensani',
    'diplom_sayer',
    'diplom_ranadeh',

    'associate_mechanik',
    'associate_bargh',
    'associate_meta',
    'associate_computer',
    'associate_shemi',
    'associate_tajrobi',

    'bachelor_mechanik',
    'bachelor_bargh',
    'bachelor_meta',
    'bachelor_computer',
    'bachelor_sanaye',
    'bachelor_omran',
    'bachelor_hse',
    'bachelor_hoghog',
    'bachelor_mali',
    'bachelor_hasab',
    'bachelor_bazargani',
    'bachelor_behdash'
));
    }

    public function getUser(){
        $users = User::where('status' ,'>', 0)->get();
        $bimeh = 0 ; 
        foreach($users as $user){
            $work = WorkExperience::where('user_id' , $user->id)->first();
            if ($work && $work->date_stsart && $work->date_end) {
                try {
                    $start = Verta::parse($work->date_stsart);
                    $end   = Verta::parse($work->date_end);

                    $diff  = $start->diff($end);

                    $diff_text = $diff->y . ' سال و ' . $diff->m . ' ماه و ' . $diff->d . ' روز';
                    } catch (\Exception $e) {
                        $diff_text = '-';
                    }  
            } else {
                $diff_text = '-';
            }
            $user['diff_text'] = $diff_text;
            $now = Carbon::now();
            $age = $now->diffInYears($user->birtday);
            $user['age'] = $age;
        }

        return view('list_user_final' , compact('users'));
    }

    public function ageUser(){
        $users = User::get();
    }

    public function saveAge(){
        $users = User::get();
        foreach($users as $user){
            $b = Carbon::parse($user->birtday);
    $targetDate = Carbon::create(2025, 12, 12);

    $days = $b->diffInDays($targetDate);

    $sal= round($days / 365.2425, 3);
            // $now = Carbon::now();
            // $age = $now->diffInYears($user->birtday);
            $user->age = $sal;
            $user->save();
        }
    }

    public function ageUserStatus(){
        $users = User::where('age' ,'<=', 30)->get();
        foreach($users as $user){
            $user->age_status = 1;
            $user->save();
        }
    }

    public function ageUserStatus2(){
        $users = User::where('age' ,'>=', 37)->get();
        foreach($users as $user){
            $user->age_status = 2;
            $user->save();
        }
    }

    public function ageUserCompany(){
        $users = User::where('age' ,'>', 30)->where('age' , '<=', 38)->get();
        foreach($users as $user){
            $work = WorkExperience::where('user_id' , $user->id)->where('bemeh' , 3)->first();
            if($work){
                $user->age_status = 3;
                $user->save();
            }

        }
    }

    public function ageUserCompany2(){
        $users = User::where('age' ,'>=', 30)->where('age' , '<', 36)->get();
        foreach($users as $user){
            $works = WorkExperience::where('user_id' , $user->id)->where('bemeh' , 1)->get();
            $jam = 0;
            try{
            foreach($works as $work){
                $start = Verta::parse($work->date_stsart)->toCarbon();
                $end   = Verta::parse($work->date_end)->toCarbon();

                $day = $start->diffInDays($end);
                $jam = $jam+$day;
            }
            $user->day_bemeh = $jam;
            $user->save();
        }catch(Exception $e){
            return $user;
        }
        }
    }

    public function addAge(){
        $users = User::where('age' ,'>=', 30)->where('age' , '<', 36)->get();
        foreach($users as $user){
            $year = ceil($user->day_bemeh / 365);
            if($user->age + $year <= 35){
                $user->age_status = 4;
                $user->save();
            }
        }
    }

    public function fianlPay(){
        $pays = Pay::skip(3000)->take(2000)->get();
        
        foreach($pays as $pay){
            $user = User::where('code_id' , $pay->user_code)->first();
            if($user){
                $user->pays2++;
                $user->save();
            }

        }
    }

    public function statusPay(){
        $pays = Pay::get();
        
        foreach($pays as $pay){
            $user = User::where('code_id' , $pay->user_code)->first();
            if($user){
                $pay->status = 1;
                $pay->save();
            }

        }
    }
     
}
