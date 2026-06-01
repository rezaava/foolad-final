 @extends('layout.master')
 @section('title')
      آمار گزارش آزمون
 @endsection
 @section('onvan')
     گزارش آماری آزمون 
 @endsection
 {{-- @section('title-small')
     <div class="dashboard-desc">خوش آمدید!</div>
 @endsection --}}

 @section('head')
     <style>
         .card {
             background-color: var(--card-bg);
             border-radius: var(--card-radius);
             border: 1px solid var(--card-border);
             padding: 25px;
             max-width: 900px;
             margin: 0 auto;
             box-shadow: rgba(0, 0, 0, 0.30) 1.95px 1.95px 2.6px;
         }

         h3 {
             color: var(--text-main);
             margin-bottom: 25px;
             display: flex;
             align-items: center;
             gap: 10px;
         }

         .text-status {
             font-size: 1rem;
             width: 40%;
             border-radius: 1rem;
         }

         @media (max-width: 500px) {

             .card {
                 padding: 15px;
             }

             h3 {
                 font-size: 1.3rem;
             }

             .text-status {
                 font-size: 0.7rem;
                 white-space: nowrap;
                 width: 50%;
                 border-radius: 1rem;
             }

             .card-title {
                 font-size: 0.9rem !important;
             }
         }
     </style>
 @endsection

 @section('main')
         <div class="row justify-content-center">
             <div class="col-lg-10 col-md-6 mb-3">
                 <div class="card">
                     <h3 class="mx-auto">آمار انتخاب رشته های آزمون</h3>
                     <div class="card-body m-0">
<<<<<<< HEAD
                        <div class="d-flex justify-content-between align-items-center">
                             <p style="font-size: 1.2rem">افراد استخدامی ثبت نام شده : <span>{{$users_2}}</span></p>
                             <p style="font-size: 1.2rem">افراد استخدامی ثبت نام نشده  : <span>{{$users_3}}</span></p>
                             <p style="font-size: 1.2rem">کارمند ها: <span>{{$users_4}}</span></p>
                         </div>
                         <div class="d-flex justify-content-between align-items-center">
                            <h2>وضعیت ثبت نام شده</h2>
                             <p style="font-size: 1.2rem">دیپلم : <span>{{$typeDiploma}}</span></p>
                             <p style="font-size: 1.2rem">فوق دیپلم : <span>{{$typeAssociate}}</span></p>
                             <p style="font-size: 1.2rem"> لیسانس : <span>{{$typeBachelor}}</span></p>
                             <p style="font-size: 1.2rem"> انتخاب نکرده : <span>{{$typeNo}}</span></p>
                              <p style="font-size: 1.2rem">
                                  کل
                                  : <span>{{$typeDiploma+$typeAssociate+$typeBachelor+$typeNo}}</span></p>
                         
                         </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <h2>وضعیت ثبت نام نشده</h2>
                             <p style="font-size: 1.2rem">دیپلم : <span>{{$typeDiplomaNo}}</span></p>
                             <p style="font-size: 1.2rem">فوق دیپلم : <span>{{$typeAssociateNo}}</span></p>
                             <p style="font-size: 1.2rem"> لیسانس : <span>{{$typeBachelorNo}}</span></p>
                             <p style="font-size: 1.2rem"> انتخاب نکرده : <span>{{$typeNoNo}}</span></p>
                             <p style="font-size: 1.2rem">
                                  کل
                                  : <span>{{$typeDiplomaNo+$typeAssociateNo+$typeBachelorNo+$typeNoNo}}</span></p>
=======
                         <div class="d-flex justify-content-between align-items-center">
                             <p style="font-size: 1.2rem">دیپلم : <span>{{$typeDiploma}}</span></p>
                             <p style="font-size: 1.2rem">فوق دیپلم : <span>{{$typeBachelor}}</span></p>
                             <p style="font-size: 1.2rem"> لیسانس : <span>{{$typeAssociate}}</span></p>
                         </div>
                        <div class="d-flex justify-content-between align-items-center">

                             <p style="font-size: 1.2rem"> زیر 30 سال : <span>{{$zer30}}</span></p>
                             <p style="font-size: 1.2rem"> 30 تا 37 پیمانکاری : <span>{{ $bet3037 }}</span></p>
                             <p style="font-size: 1.2rem"> 30تا 35 مجاز : <span>{{$bet3035}}</span></p>
                         </div>

                         <div class="d-flex justify-content-between align-items-center">
                             <p style="font-size: 1.2rem"> بالای 37 سال : <span>{{$up37}}</span></p>
                             <p style="font-size: 1.2rem">   هیچ کدوم : <span>{{$userNull}}</span></p>
                         </div>

                        <div class="d-flex justify-content-between align-items-center">

                             <p style="font-size: 1.2rem"> پرداخت درست : <span>{{$pardakhtok}}</span></p>
                             <p style="font-size: 1.2rem">پرداخت دو مرتبه: <span>{{ $pardakht2 }}</span></p>
                             <p style="font-size: 1.2rem">  پرداخت سه مرتبه  : <span>{{$pardakht3}}</span></p>
                             
                         </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <p style="font-size: 1.2rem">  پرداخت نکرده  : <span>{{$pardakhtno}}</span></p>
                             <p style="font-size: 1.2rem">    پرداخت فیک : <span>{{$nook}}</span></p>
                             <p style="font-size: 1.2rem">    پرداخت با کدملی اشتباه : <span>{{$noPay}}</span></p>
>>>>>>> a264daa137d68e64c84ac371fc42b29402179dfc
                         </div>
                     </div>
                 </div>
             </div>
         </div>

        <div class="row mb-2">
<<<<<<< HEAD
        <div class="table-responsive mt-4">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th>وضعیت </th>
                        <th>بیمه بوده ام</th>
                        <th>بیمه نبوده ام</th>
                        <th>پیمانی شرکت  های فولاد</th>
                        <th>نامشخص</th>
                        <th>کل</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="text-center">
                        <td>تعداد داوطلب</td>
                        <td>{{$user_bemeh_1}}</td>
                        <td>{{$user_bemeh_2}}</td>
                        <td>{{$user_bemeh_3}}</td>
                        <td>{{$user_bemeh_4}}</td>
                        <td>{{$user_bemeh_3+$user_bemeh_2+$user_bemeh_1}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="row mb-2">
        <div class="table-responsive mt-4">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th>وضعیت </th>
                        <th>  زیر 30 سال</th>
                        <th>بالای 37 سال</th>
                        <th>ببین 30 تا 35 سال</th>
                        <th>ببین 30 تا 37 سال</th>
                        <th>غیر مجاز</th>
                        <th>
                            مجاز کل
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="text-center">
                        <td>تعداد داوطلب</td>
                        <td>{{$zer30}}</td>
                        <td>{{$up37}}</td>
                        <td>{{$bet3035}}</td>
                        <td>{{$bet3037}}</td>
                        <td>{{$betNot}}</td>
                        <td>
                            {{$zer30+$bet3035+$bet3037}}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

        <div class="row mb-2">
=======
>>>>>>> a264daa137d68e64c84ac371fc42b29402179dfc
            <div class="table-responsive mt-4">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th>نوع مدرک</th>
                            <th>مکانیک</th>
                            <th>برق</th>
                            <th>متالوژی</th>
                            <th>کامپیوتر</th>
                            <th>ریاضی و فیزیک</th>
                            <th>علوم تجربی</th>
                            <th>علوم انسانی</th>
                            <th>سایر رشته های فنی</th>
                            <th>راننده پایه یک</th>
<<<<<<< HEAD
                            <th>کل</th>
=======
>>>>>>> a264daa137d68e64c84ac371fc42b29402179dfc
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="text-center">
                            <td>دیپلم</td>
                            <td>{{$diplom_mechanik}}</td>
                            <td>{{$diplom_bargh}}</td>
                            <td>{{$diplom_meta}}</td>
                            <td>{{$diplom_computer}}</td>
                            <td>{{$diplom_reyazi}}</td>
                            <td>{{$diplom_tajrobi}}</td>
                            <td>{{$diplom_ensani}}</td>
                            <td>{{$diplom_sayer}}</td>
                            <td>{{$diplom_ranadeh}}</td>
<<<<<<< HEAD
                            <td>{{$diplom_ranadeh+$diplom_sayer+$diplom_ensani+$diplom_tajrobi+$diplom_reyazi+$diplom_computer+$diplom_meta+$diplom_mechanik+$diplom_bargh}}</td>
=======
>>>>>>> a264daa137d68e64c84ac371fc42b29402179dfc
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row mb-4">
            <div class="table-responsive mt-4">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th>نوع مدرک</th>
                            <th>مکانیک</th>
                            <th>برق</th>
                            <th>متالوژی</th>
                            <th>کامپیوتر</th>
                            <th>شیمی</th>
                            <th>فوریت های پزشکی</th>
<<<<<<< HEAD
                            <th>کل</th>
=======
>>>>>>> a264daa137d68e64c84ac371fc42b29402179dfc
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="text-center">
                            <td>فوق دیپلم</td>
                            <td>{{$associate_mechanik}}</td>
                            <td>{{$associate_bargh}}</td>
                            <td>{{$associate_meta}}</td>
                            <td>{{$associate_computer}}</td>
                            <td>{{$associate_shemi}}</td>
                            <td>{{$associate_tajrobi}}</td>
<<<<<<< HEAD
                            <td>{{$associate_tajrobi+$associate_shemi+$associate_computer+$associate_meta+$associate_bargh+$associate_mechanik}}</td>
=======
>>>>>>> a264daa137d68e64c84ac371fc42b29402179dfc
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row mb-4">
            <div class="table-responsive mt-4">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th>نوع مدرک</th>
                            <th>مکانیک</th>
                            <th>برق</th>
                            <th>متالوژی</th>
                            <th>کامپیوتر و فناوری اطلاعات</th>
                            <th>صنایع</th>
                            <th>عمران</th>
                            <th>HSE</th>
                            <th>حقوق</th>
                            <th>مالی</th>
                            <th>حسابداری</th>
                            <th>بازرگانی</th>
                            <th>بهداشت حرفه ای</th>
<<<<<<< HEAD
                            <th>کل</th>
=======
>>>>>>> a264daa137d68e64c84ac371fc42b29402179dfc
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="text-center">
                            <td>لیسانس</td>
                            <td>{{$bachelor_mechanik}}</td>
                            <td>{{$bachelor_bargh}}</td>
                            <td>{{$bachelor_meta}}</td>
                            <td>{{$bachelor_computer}}</td>
                            <td>{{$bachelor_sanaye}}</td>
                            <td>{{$bachelor_omran}}</td>
                            <td>{{$bachelor_hse}}</td>
                            <td>{{$bachelor_hoghog}}</td>
                            <td>{{$bachelor_mali}}</td>
                            <td>{{$bachelor_hasab}}</td>
                            <td>{{$bachelor_bazargani}}</td>
                            <td>{{$bachelor_behdash}}</td>
<<<<<<< HEAD
                            <td>
                                {{$bachelor_behdash+$bachelor_bazargani+$bachelor_hasab+$bachelor_mali+$bachelor_hoghog+$bachelor_hse+$bachelor_omran+$bachelor_sanaye+$bachelor_computer+$bachelor_meta+$bachelor_bargh+$bachelor_mechanik}}
                                
                            </td>
=======
>>>>>>> a264daa137d68e64c84ac371fc42b29402179dfc
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

     {{-- <div class="row mb-4">
            <div class="col-lg-8 mb-3">
                <div class="chart-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="color:var(--accent-green);font-weight:600">نمودار فروش هفتگی</span>
                        <span class="text-secondary" style="font-size:0.95rem">۱۴۰۳</span>
                    </div>
                    <div class="chart-placeholder">
                        (جایگاه نمودار فروش - قابل اتصال به Chart.js)
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-3">
                <div class="notification-area">
                    <div class="notif-title">اعلانات اخیر</div>
                    <div class="notif-item">
                        <span class="notif-icon"><i class="fas fa-user-plus"></i></span>
                        <span class="notif-text">کاربر جدید ثبت نام کرد</span>
                    </div>
                    <div class="notif-item">
                        <span class="notif-icon"><i class="fas fa-shopping-cart"></i></span>
                        <span class="notif-text">سفارش جدید ثبت شد</span>
                    </div>
                    <div class="notif-item">
                        <span class="notif-icon"><i class="fas fa-box"></i></span>
                        <span class="notif-text">محصول جدید به فروشگاه اضافه شد</span>
                    </div>
                    <div class="notif-item">
                        <span class="notif-icon"><i class="fas fa-credit-card"></i></span>
                        <span class="notif-text">پرداخت موفق انجام شد</span>
                    </div>
                    <div class="notif-item">
                        <span class="notif-icon"><i class="fas fa-comment"></i></span>
                        <span class="notif-text">نظر جدید ثبت شد</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-3">
            <div class="col-lg-4 col-md-6">
                <div class="card p-3">
                    <div class="d-flex align-items-center mb-2">
                        <div class="activity-icon"><i class="fas fa-box"></i></div>
                        <div class="ms-3">
                            <div class="fw-bold">محصول جدید: هدفون بی‌سیم</div>
                            <div class="text-secondary" style="font-size:0.95rem">۵ دقیقه پیش</div>
                        </div>
                    </div>
                    <div class="text-success">موجودی: ۲۵ عدد</div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card p-3">
                    <div class="d-flex align-items-center mb-2">
                        <div class="activity-icon"><i class="fas fa-user-plus"></i></div>
                        <div class="ms-3">
                            <div class="fw-bold">ثبت نام کاربر جدید: علی محمدی</div>
                            <div class="text-secondary" style="font-size:0.95rem">۱۰ دقیقه پیش</div>
                        </div>
                    </div>
                    <div class="text-success">سطح: مشتری ویژه</div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card p-3">
                    <div class="d-flex align-items-center mb-2">
                        <div class="activity-icon"><i class="fas fa-shopping-cart"></i></div>
                        <div class="ms-3">
                            <div class="fw-bold">سفارش جدید: #۱۲۳۴۵</div>
                            <div class="text-secondary" style="font-size:0.95rem">۲۰ دقیقه پیش</div>
                        </div>
                    </div>
                    <div class="text-success">مبلغ: ۱,۲۵۰,۰۰۰ تومان</div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card p-3">
                    <div class="d-flex align-items-center mb-2">
                        <div class="activity-icon"><i class="fas fa-credit-card"></i></div>
                        <div class="ms-3">
                            <div class="fw-bold">پرداخت موفق: #۹۸۷۶۵</div>
                            <div class="text-secondary" style="font-size:0.95rem">۴۰ دقیقه پیش</div>
                        </div>
                    </div>
                    <div class="text-success">درگاه: زرین‌پال</div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card p-3">
                    <div class="d-flex align-items-center mb-2">
                        <div class="activity-icon"><i class="fas fa-comment"></i></div>
                        <div class="ms-3">
                            <div class="fw-bold">نظر جدید: عالی بود!</div>
                            <div class="text-secondary" style="font-size:0.95rem">۱ ساعت پیش</div>
                        </div>
                    </div>
                    <div class="text-success">کاربر: سارا احمدی</div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card p-3">
                    <div class="d-flex align-items-center mb-2">
                        <div class="activity-icon"><i class="fas fa-truck"></i></div>
                        <div class="ms-3">
                            <div class="fw-bold">ارسال سفارش: #۱۲۳۴۵</div>
                            <div class="text-secondary" style="font-size:0.95rem">۲ ساعت پیش</div>
                        </div>
                    </div>
                    <div class="text-success">وضعیت: ارسال شد</div>
                </div>
            </div>
        </div> --}}
 @endsection

 @section('script')

 @endsection
