@extends('layout.master')

@section('title')
 تایید نهایی مدارک
@endsection
@section('onvan')
 تایید نهایی مدارک
@endsection

@section('head')
    <style>
        .overlay {
            position: fixed;
            margin: 0;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background-color: rgba(0, 0, 0, 0.605);
            display: none;
            justify-content: center;
            align-items: flex-start; 
            z-index: 9999;
            overflow-y: auto;         
            padding: 2rem 1rem; 
        }

        .form-box {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.4);
            color: #eee;
            padding: 2rem;
            border-radius: 1rem;
            width: 90%;
            max-width: 1000px;
            position: relative;
            transition: all 0.3s ease-in-out;
        }

        .overlay-title {
            color: #ffffff;
            font-size: 2rem;
            font-weight: bold;
            text-align: center;
            margin: 0;
        }

        #btn2 {
            position: absolute;
            right: 1rem;
            top: 1rem;
            margin-bottom: 20rem !important;
            font-size: 1.2rem;
            z-index: 10;
        }
 
        .input-group-box {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
        }

        .input-box {
            display: flex;
            flex-direction: column;
            width: 22%;
            min-width: 180px;
            color: #fff;
        }
        .input-box.address-box {
            grid-column: 1 / -1 !important;
        }

  
        .input-box label {
            font-size: 0.8rem;
            margin-bottom: 0.3rem;
            color: #dcdcdc;
        }

   
        .form-control {
            border-radius: 1rem;
            background-color: var(--main-bg, #f7f7f7);
            color: #232323;
            border: none;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }

        .input-group-box {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
        }

        .input-box textarea {
            resize: none;
            font-size: 15px;
            border-radius: 10px;
            border: 1px solid #ccc;
            padding: 10px;
            background-color: #f8f8f8;
            color: #555;
            width: 600px;
            height: 50px;
        }   
        @media (max-width: 992px) {
            .form-box {
                width: 95%;
                padding: 1.5rem;
            }
        
            .overlay-title {
                font-size: 1.6rem;
            }
        
            .input-box {
                width: 45%;
                min-width: 160px;
            }
        }
        @media (max-width: 768px) {
            .form-box {
                margin-top: 2rem;       
                align-self: flex-start;   
            }
            .input-box.address-box textarea {
                font-size: 0.9rem;
                padding: 0.4rem 0.8rem;
                width: 100%;
                height: 100px;
            }
        
            #btn2 {
                right: 0.8rem;
                top: 0.8rem;
                font-size: 1rem;
            }
        
            .overlay-title {
                font-size: 1.4rem;
                margin-top: 1.5rem;
            }
        
            .input-box {
                width: 90%;
                min-width: unset;
            }
        
            .form-control {
                font-size: 0.9rem;
                padding: 0.4rem 0.8rem;
            }
        }
        @media (max-width: 480px) {
            .form-box {
                padding: 1rem;
                border-radius: 0.6rem;
            }
            .input-box.address-box textarea {
                font-size: 0.85rem;
                padding: 0.4rem 0.7rem;
                width: 100%;
                height: 100px;
            }
        
            .overlay-title {
                font-size: 1.2rem;
                margin-top: 1rem;
            }
        
            #btn2 {
                top: 0.5rem;
                right: 0.5rem;
                font-size: 0.9rem;
            }
        
            .input-box {
                width: 100%;
            }
        
            .input-box label {
                font-size: 0.85rem;
            }
        
            .form-control {
                font-size: 0.85rem;
                padding: 0.4rem 0.7rem;
            }
        

            .d-flex.justify-content-between.align-items-center.gap-2 {
                flex-wrap: wrap;
                justify-content: center !important;
                gap: 0.5rem !important;
            }
        
            .d-flex.justify-content-between.align-items-center.gap-2 a {
                width: 90% !important;
                font-size: 0.85rem;
            }
        }
        

    </style>
@endsection
@section('main')
    <div class="row g-3">
       
        <div class="col-lg-12 col-md-6 text-center">
            <div class="table-responsive mt-4 text-center p-0 m-0">
                <table class="table table-bordered text-center table-hover" id="table">
                    <thead class="table-dark text-center mt-3">
                      <tr class="text-center">
                        <th>ردیف</th>
                        <th>نام و نام خانوادگی</th>
                        <th>کدملی</th>
                        <th>شماره تماس</th>
                        <th>عملیات</th>
                      </tr>
                    </thead>
                    <tbody>
                        @foreach ( $users as $key => $user )
                            <tr>
                              <td>{{$key + 1}}</td>
                              <td>{{$user->name}} {{$user->family}}</td>
                              <td>{{$user->code_id}}</td>
                              <td>{{$user->phone}}</td>
                              <td>
                                {{-- <a class="btn btn-primary eBtn text-light" href="/admin/user/check/{{$user->id}}/1" style="font-size: 0.8rem;flex-wrap: nowrap">تایید مدارک </a> --}}
                                <span class="btn btn-primary eBtn text-light" data-id="{{ $user->id }}" id="btn-show" style="font-size: 0.8rem;flex-wrap: nowrap">تایید نهایی مدارک </span>
                              </td>
                            </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @foreach($users as $user)
            <div class="overlay" id="overlay-{{ $user->id }}">
            
                <div class="form-box">

                    <div class="d-flex align-items-center justify-content-between mb-3 position-relative">
                        <a class="btn btn-danger m-0" id="btn2">
                            <i class="fa-solid fa-xmark"></i>
                        </a>
                        <h2 class="overlay-title text-center flex-grow-1 m-0">نمایش اطلاعات</h2>
                    </div>
                                
                    <form action="" method="POST" style="display: flex ; justify-content: center ; flex-direction: column">
                    
                        <div class="input-group-box">
                        
                            <div class="input-box">
                                <label>نام </label>
                                <input value="{{$user->name}}" name="service" class="form-control" type="text" placeholder="نام " disabled>
                            </div>
                        
                            <div class="input-box">
                                <label>نام خانوادگی </label>
                                <input value="{{$user->family}}" name="code" class="form-control" type="text" placeholder="نام خانوادگی " disabled>
                            </div>
                        
                            <div class="input-box">
                                <label> نام پدر</label>
                                <input value="{{$user->name_fa}}" name="duration" class="form-control" type="text" placeholder="نام پدر " disabled>
                            </div>
                        
                            <div class="input-box">
                                <label> کدملی</label>
                                <input value="{{$user->code_id}}" name="location" class="form-control" type="text" placeholder="کدملی  " disabled>
                            </div>

                            <div class="input-box">
                                <label> نام کارشناس</label>
                                <input value="{{$user->admin->name}} {{$user->admin->family}}" name="location" class="form-control" type="text" placeholder="نام کارشناس  " disabled>
                            </div>
                        
                        </div>

                        <div class="row justify-content-center text-center">
                            <div class="col-8">
                                <label  style="font-size: 1.2rem; margin-top: 1rem;">دلایل رد شدن کاربر</label>

                                @foreach($statuses[$user->id] as $status)

                                    {{-- متن مرحله --}}
                                    <p class="mt-3 bg-success p-2 text-center">{{ $status['step'] }}</p>

                                    {{-- دلیل رد شدن --}}
                                    <textarea class="form-control">{{ $status['reason'] }}</textarea>

                                @endforeach
                            </div>
                        </div>

                    
                        <div class="d-flex justify-content-center align-items-center gap-2">
                            <a href="/admin/user/finalYes/{{ $user->id }}" class="btn btn-success text-light mt-3 w-50">مجاز به شرکت در آزمون</a>
                            <a href="/admin/user/finalNo/{{ $user->id }}" class="btn btn-danger text-light mt-3 w-50">غیر مجاز</a>
                        </div>
                    
                    </form>
                                
                </div>
        
            </div>  
            
        @endforeach

    </div>
@endsection
@section('script')
    <script src="{{asset('script/admin/script2.js')}}"></script>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#table').DataTable({
                language: {
                    search: "فیلتر کن:",
                    lengthMenu: "نمایش _MENU_ رکورد",
                    info: "نمایش _START_ تا _END_ از _TOTAL_ رکورد",
                    paginate: {
                      first: "اول",
                      last: "آخر",
                      next: "بعدی",
                      previous: "قبلی"
                    },
                    zeroRecords: "رکوردی یافت نشد"
                }
            });
        });
    </script>
@endsection