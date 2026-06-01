    <!-- Mobile Hamburger Button -->
    <button class="mobile-menu-btn" id="mobileMenuBtn" style="display:none;">
        <i class="fas fa-bars"></i>
    </button>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo" id="sidebarLogo">
                <i class="fas fa-store"></i>
                <span class="sidebar-title"> فروشگاه</span>
            </div>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="#">
                    <i class="fas fa-home"></i>
                    <span class="menu-label">سلام</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('setting') ? 'active' : '' }}" href="#">
                    <i class="fas fa-users"></i>
                    <span class="menu-label">تنظیمات</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="#">
                    <i class="fas fa-flask"></i>
                    <span class="menu-label">تنظیمات</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="#">
                    <i class="fas fa-file-alt"></i>
                    <span class="menu-label">گزارشات</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="#">
                    <i class="fas fa-percent"></i>
                    <span class="menu-label">درصدها</span>
                </a>
            </li>
        </ul>
    </div>
    <!-- Offcanvas Sidebar for Mobile -->
    <div class="sidebar offcanvas-mobile" id="offcanvasSidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fa-solid fa-user-shield"></i><span class="sidebar-title" style="font-size: 1.2rem">استخدام
                    پلاس</span>
            </div>
            <button class="close-offcanvas d-md-none" id="closeOffcanvasBtn"><i class="fas fa-times"></i></button>
        </div>
        <ul class="nav flex-column">
            @if (Auth::user())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="/">
                        <i class="fas fa-home"></i>
                        <span class="menu-label">میز خدمت</span>
                    </a>
                </li>

                @if (Auth::user()->hasRole('user') || Auth::user()->hasRole('manager') and auth()->user()->permissions()->count() == 0)
                    @if (Auth::user()->status != 1)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('singup') ? 'active' : '' }}" href="/singup">
                                <i class="fa-solid fa-user-plus"></i>
                                <span class="menu-label">ثبت نام</span>
                            </a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profile-user') ? 'active' : '' }}" href="/profile">
                            <i class="fa-solid fa-address-card"></i>
                            <span class="menu-label">مشخصات داوطلب</span>
                        </a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('azmon') ? 'active' : '' }}" href="/azmon">
                            <i class="fa-solid fa-feather"></i>
                            <span class="menu-label">آزمون استخدامی</span>
                        </a>
                    </li> --}}
                @endif
                @permission('Volunteers')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('list_user') ? 'active' : '' }}" href="/admin/setting/test/3">
                            <i class="fa-solid fa-list-check"></i>
                            <span class="menu-label">لیست داوطلب ها</span>
                        </a>
                    </li>
                @endpermission
                @permission('DocumetConfirm')
                    {{-- <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user') ? 'active' : '' }}" href="/admin/user">
                            <i class="fas fa-users"></i>
                            <span class="menu-label">تایید مدارک </span>
                        </a>
                    </li> --}}
                
                       <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('error') ? 'active' : '' }}" href="/admin/error">
                            <i class="fas fa-users"></i>
                            <span class="menu-label">
                                بررسی مدارک شناسایی
                                 </span>
                        </a>
                    </li>

                                           <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('check1') ? 'active' : '' }}" href="/admin/check/one">
                            <i class="fas fa-users"></i>
                            <span class="menu-label">
                                بررسی مدارک تحصیلی
                                 </span>
                        </a>
                    </li>

                                           <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('check2') ? 'active' : '' }}" href="/admin/check/two">
                            <i class="fas fa-users"></i>
                            <span class="menu-label">
                                بررسی مدارک بیمه
                                 </span>
                        </a>
                    </li>
                @endpermission
                {{-- @permission('DocumetFinalConfirm')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('') ? 'active' : '' }}" href="/admin/setting/test/1">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            <span class="menu-label">تایید نهایی مدارک</span>
                        </a>
                    </li>
                @endpermission
                @permission('DocumentControlReport')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('final_bemeh') ? 'active' : '' }}" href="/admin/setting/test/2">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            <span class="menu-label">گزارش  آزمون</span>
                        </a>
                    </li>
                @endpermission
                @permission('ApplyingEmploymentConditions')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('filter-user') ? 'active' : '' }}" href="/admin/filter">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span class="menu-label">اعمال شرایط استخدام </span>
                        </a>
                    </li>
                @endpermission
                @permission('EmploymentConditionsReport')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reject-user') ? 'active' : '' }}" href="/admin/reject">
                            <i class="fa-solid fa-square-xmark"></i>
                            <span class="menu-label"> گزارش شرایط استخدام</span>
                        </a>
                    </li>
                @endpermission
                @if (Auth::user()->status == 6 || Auth::user()->hasRole('manager'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('status-user') ? 'active' : '' }}" href="/user/status">
                            <i class="fa-solid fa-id-card-clip"></i>
                            <span class="menu-label"> کارت ورود به جلسه</span>
                        </a>
                    </li>
                @endif






                @permission('QuestionDesign')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('soal') ? 'active' : '' }}" href="/admin/soal">
                            <i class="fa-solid fa-clipboard-question"></i>
                            <span class="menu-label">طراحی سئوالات</span>
                        </a>
                    </li>
                @endpermission
                @permission('ExamManagement')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('panel-azmon') ? 'active' : '' }}" href="/admin/azmon">
                            <i class="fas fa-list-alt"></i>
                            <span class="menu-label"> مدیریت آزمون ها</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('azmon') ? 'active' : '' }}" href="/azmon">
                            <i class="fa-solid fa-feather"></i>
                            <span class="menu-label">آزمون استخدامی</span>
                        </a>
                    </li>
                @endpermission

                @if (Auth::user()->id == 60 ||Auth::user()->id == 987 || Auth::user()->hasRole('manager'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('list_azmon') ? 'active' : '' }}" href="/admin/list/azmon">
                            <i class="fa-solid fa-list"></i>
                            <span class="menu-label">گزارش آمار آزمون </span>
                        </a>
                    </li>
                @endif
                @if (Auth::user()->hasRole('manager'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('worker') ? 'active' : '' }}" href="/admin/worker">
                            <i class="fa-solid fa-address-book"></i>
                            <span class="menu-label">مدیریت کارمندان</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('final_list') ? 'active' : '' }}" href="/admin/list/final/user">
                            <i class="fa-solid fa-address-book"></i>
                            <span class="menu-label"> لیست ثبت نام</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('setting') ? 'active' : '' }}"
                            href="/admin/setting">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            <span class="menu-label">تنظیمات</span>
                        </a>
                    </li>
                @endif





                @permission('ExamResult')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('') ? 'active' : '' }}" href="/admin/setting/test/4">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            <span class="menu-label">نتیجه آزمون</span>
                        </a>
                    </li>
                @endpermission
                @permission('InterviewManagement')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('') ? 'active' : '' }}" href="/admin/setting/test/5">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            <span class="menu-label">مدیریت مصاحبه ها </span>
                        </a>
                    </li>
                @endpermission
                @permission('InterviewResult')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('') ? 'active' : '' }}" href="/admin/setting/test/6">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            <span class="menu-label">نتیجه مصاحبه ها </span>
                        </a>
                    </li>
                @endpermission
                @permission('FinalAdmissionList')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('') ? 'active' : '' }}" href="/admin/setting/test/7">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            <span class="menu-label">لیست پذیرش نهایی </span>
                        </a>
                    </li>
                    @endpermission --}}

                    {{-- <li class="nav-item text-center mt-2">
                    <a class="btn btn-warning" href="/admin/filter/add">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span class="menu-label mx-2">اعمال فیلتر</span>
                    </a>
                </li> --}}

                @endif
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact.show') }}">
                        <i class="fa-solid fa-headphones"></i>
                        <span class="menu-label"> ارتباط با ما </span>
                    </a>
                </li>

            @if (Auth::user())
                <li class="nav-item text-center mt-2 mb-3">
                    <a class="btn btn-danger" href="/logout">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span class="menu-label mx-2">خروج</span>
                    </a>
                </li>
            @else
                <li class="nav-item text-center mt-2 mb-3">
                    <a class="btn btn-success" href="/login">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span class="menu-label mx-2">ورود</span>
                    </a>
                </li>
            @endif
        </ul>
    </div>
