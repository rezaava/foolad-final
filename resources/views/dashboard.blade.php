 @extends('layout.master')
 @section('title')
     پنل مدیریت
 @endsection
 @section('onvan')
     میز خدمت
 @endsection
 @section('title-small')
     <div class="dashboard-desc">خوش آمدید!</div>
 @endsection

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
     @if (Auth::user()->hasRole('user') || Auth::user()->hasRole('manager') and auth()->user()->permissions()->count() == 0)
         <div class="row justify-content-center">
             <div class="col-lg-6 col-md-6 mb-3">
                @if(Auth::user()->hasRole('user') || Auth::user()->hasRole('manager'))
                 <div class="card">
                     <h3><i class="fa-solid fa-hourglass-start"></i> وضعیت استخدام شما </h3>
                     <div class="card-body m-0">
                         <h6 class="card-title m-0" style="font-size: 1rem ; font-family: pinar;line-height: 2.2rem;">    
                            {{-- {{ $test->step }} --}}

                         </h6>
                                    <p class="card-text mt-3 bg-warning w-100 p-1 text-center text-status">

جهت هرگونه اصلاح اطلاعات روی کارت ورود به جلسه،
<span style="color: red">
فقط
</span>
به تلگرام 09370944677 پیام دهید
                            <br>
(به تماس های تلفنی مستقیم پاسخ داده نمی شود)

                        </p>
                          
                          
                          
                          
                     </div>
                 </div>
                 @endif
             </div>
         </div>

         <div class="row mb-4">

             <div class="col-lg-4 col-md-6 mb-3">
                 <a href="/singup" style="text-decoration: none">
                     <div class="stat-card">
                         <div class="stat-title text-center" style="font-size: 2.2rem"><i class="fa-solid fa-user-plus"></i>
                         </div>
                         <div class="stat-value text-center">ثبت نام</div>
                     </div>
                 </a>
             </div>

             <div class="col-lg-4 col-md-6 mb-3">
                 <a href="/profile" style="text-decoration: none">
                     <div class="stat-card">
                         <div class="stat-title text-center" style="font-size: 2.2rem"><i class="fa-solid fa-id-card"></i>
                         </div>
                         <div class="stat-value text-center"> مشخصات داوطلب</div>
                     </div>
                 </a>
             </div>

             <div class="col-lg-4 col-md-6 mb-3">
                 <a href="/azmon" style="text-decoration: none">
                     <div class="stat-card">
                         <div class="stat-title text-center" style="font-size: 2.2rem"><i class="fa-solid fa-feather"></i>
                         </div>
                         <div class="stat-value text-center">آزمون استخدامی</div>
                     </div>
                 </a>
             </div>

         </div>
     @endif
     <div class="row mb-4">
         {{-- @if($test->accepted == 'مجاز') --}}
             <div class="col-lg-4 col-md-6 mb-3">
                 <a href="/img-test" style="text-decoration: none" target="_blank">
                     <div class="stat-card">
                         <div class="stat-title text-center" style="font-size: 2.2rem"><i class="fa-solid fa-feather"></i>
                         </div>
                         <div class="stat-value text-center">کارت ورود به جلسه آزمون </div>
                     </div>
                 </a>
             </div>
         {{-- @endif --}}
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
     @if (session('message'))
         <script>
             Swal.fire({
                 toast: true,
                 position: 'top-start',
                 icon: 'success',
                 title: '{{ session('message') }}',
                 showConfirmButton: false,
                 timer: 3000,
                 timerProgressBar: true,
                 background: '#e6ffed',
                 color: '#000',
                 didOpen: (toast) => {
                     toast.addEventListener('mouseenter', Swal.stopTimer)
                     toast.addEventListener('mouseleave', Swal.resumeTimer)
                 }
             });
         </script>
     @endif
     @if (session('signUpComplete'))
         <script>
            let code = {{ Auth::user()->code_ex }};
             Swal.fire({
                 title: 'ثبت نام شما با موفقیت انجام شد!',
                 text: "کد رهگیری شما " + code +
                 " می باشد. برای اطلاع از نتیجه بررسی کارشناسی و اخذ کارت ورود به جلسه 6 ام الی 9 ام دی ماه به سایت مراجعه کنید.",
                 icon: 'success',
                 showCancelButton: false,
                 confirmButtonColor: '#3085d6',
                 confirmButtonText: 'متوجه شدم',
             });
         </script>
     @endif
 @endsection
