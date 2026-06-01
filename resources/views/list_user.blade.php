@extends('layout.master')

@section('title')
    لیست داوطلب ها
@endsection
@section('onvan')
    لیست داوطلب ها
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
            width: 30%;
            border-radius: 1rem;
        }

        @media (max-width: 500px) {

            .card {
                padding: 15px;
            }

            h3 {
                font-size: 1.1rem;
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
                            <th>سن</th>
                            <th>شماره تماس</th>
                            <th>تاریخ ثبت نام</th>
                            <th>نام پدر</th>
                            <th>محل سکونت</th>
                            <th>وضعیت نظام وظیفه</th>
                            <th>نوع آزمون</th>
                            <th>شرایط آزمون</th>
                            <!--<th>عملیات</th>-->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $key => $user)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $user->name ? $user->name . ' ' . $user->family : 'وارد نشده' }}</td>
                                <td>{{ $user->code_id ?? 'وارد نشده' }}</td>
                                <td>{{ $user->age ?? 'وارد نشده' }}</td>
                                <td>{{ $user->phone ?? 'وارد نشده' }}</td>
                                <td>{{ $user->shamsi ?? 'وارد نشده' }}</td>
                                <td>{{ $user->name_fa ?? 'وارد نشده' }}</td>
                                <td>{{ $user['city']['title'] ?? 'وارد نشده' }} ,
                                    {{ $user['city_2']['title'] ?? 'وارد نشده' }}</td>
                                <td>{{ $user->sarbazi ?? 'وارد نشده' }}</td>
                                <td>
                                    @if ($user->examTypes()->first()?->level == 'diploma')
                                        دیپلم
                                    @elseif($user->examTypes()->first()?->level == 'associate')
                                        کاردانی (فوق دیپلم)
                                    @elseif($user->examTypes()->first()?->level == 'bachelor')
                                        کارشناسی
                                    @endif
                                    -
                                    {{ $user->examTypes()->first()->major ?? 'وارد نشده' }}
                                </td>

                                <td>{{ $user->text_status ?? 'وارد نشده' }}</td>
                                {{-- <td>
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#infoModal{{ $user->id }}">
                                        مشخصات داوطلب
                                    </button>
                                    <!-- Modal -->
                                    <div class="modal fade" id="infoModal{{ $user->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-scrollable">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5 class="modal-title">مشاهده و تأیید اطلاعات</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">

                                                    <table class="table table-bordered table-striped text-start">

                                                        <!-- ====================== بخش اطلاعات هویتی ====================== -->
                                                        <tr class="table-secondary">
                                                            <th colspan="2" class="text-center">اطلاعات هویتی</th>
                                                        </tr>

                                                        <tr>
                                                            <th>نام</th>
                                                            <td>{{ $user->name }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>نام خانوادگی</th>
                                                            <td>{{ $user->family }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>نام پدر</th>
                                                            <td>{{ $user->name_fa }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>کد ملی</th>
                                                            <td>{{ $user->code_id }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>شماره موبایل</th>
                                                            <td>{{ $user->phone }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>استان محل تولد</th>
                                                            <td>{{ $user->city_birth->title ?? '' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>شهر محل تولد</th>
                                                            <td>{{ $user->city_birth_2->title ?? '' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>تاریخ تولد</th>
                                                            <td>{{ $user->farsi_date }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>میزان تحصیلات</th>
                                                            <td>{{ $user->edu_text }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>دین</th>
                                                            <td>{{ $user->religion_name }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>مذهب</th>
                                                            <td>{{ $user->religion_name2 }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>استان محل سکونت</th>
                                                            <td>{{ $user->city->title ?? '' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>شهر محل سکونت</th>
                                                            <td>{{ $user->city2->title ?? '' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>افراد تحت تکفل</th>
                                                            <td>{{ $user->sponsored_persons }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>جنسیت</th>
                                                            <td>{{ $user->gender_name }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>وضعیت تاهل</th>
                                                            <td>{{ $user->marital_status_name }}</td>
                                                        </tr>

                                                        @if ($user->gender === '1')
                                                            <tr>
                                                                <th>وضعیت نظام وظیفه</th>
                                                                <td>{{ $user->sarbazi }}</td>
                                                            </tr>
                                                        @endif

                                                        <tr>
                                                            <th>آدرس</th>
                                                            <td>{{ $user->address }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>کد داوطلبی</th>
                                                            <td>{{ $user->code_ex }}</td>
                                                        </tr>

                                                        <!-- ====================== سوابق تحصیلی ====================== -->
                                                        <tr class="table-secondary">
                                                            <th colspan="2" class="text-center">سوابق تحصیلی</th>
                                                        </tr>

                                                        @foreach ($user->edus as $edu)
                                                            <tr>
                                                                <th>مدرک</th>
                                                                <td>
                                                                    @php
                                                                        switch ($edu->degree) {
                                                                            case 1: // بدون کوتیشن
                                                                                $edu->degree_name = 'سیکل';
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
                                                                                $edu->degree_name = 'دکتری';
                                                                                break;
                                                                            default:
                                                                                $edu->degree_name = 'سایر';
                                                                                break;
                                                                        }
                                                                    @endphp
                                                                    {{ $edu->degree_name }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>محل تحصیل</th>
                                                                <td>{{ $edu->name_school }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>رشته</th>
                                                                <td>{{ $edu->field_name }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>معدل</th>
                                                                <td>{{ $edu->score }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>سال فارغ‌التحصیلی</th>
                                                                <td>{{ $edu->graduation_date }}</td>
                                                            </tr>
                                                            <tr class="table-light">
                                                                <td colspan="2"></td>
                                                            </tr>
                                                        @endforeach

                                                        <!-- ====================== سوابق کاری ====================== -->
                                                        <tr class="table-secondary">
                                                            <th colspan="2" class="text-center">سوابق کاری</th>
                                                        </tr>

                                                        @foreach ($user->works as $work)
                                                            <tr>
                                                                <th>عنوان شغل</th>
                                                                <td>{{ $work->name_job }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>محل کار</th>
                                                                <td>{{ $work->name_compony }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>وظایف</th>
                                                                <td>{{ $work->responsibility }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>توضیح</th>
                                                                <td>{{ $work->tasks }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>بیمه</th>
                                                                <td>{{ $work->bemeh_name }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>تاریخ شروع</th>
                                                                <td>{{ $work->date_stsart }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>تاریخ پایان</th>
                                                                <td>{{ $work->date_end }}</td>
                                                            </tr>
                                                            <tr class="table-light">
                                                                <td colspan="2"></td>
                                                            </tr>
                                                        @endforeach

                                                        <!-- ====================== نوع آزمون ====================== -->
                                                        <tr class="table-secondary">
                                                            <th colspan="2" class="text-center">نوع آزمون</th>
                                                        </tr>

                                                        @foreach ($user->examTypes as $exam)
                                                            <tr>
                                                                <th>مقطع تحصیلی</th>
                                                                <td>
                                                                    @if ($exam->level == 'diploma')
                                                                        دیپلم
                                                                    @elseif($exam->level == 'associate')
                                                                        کاردانی (فوق دیپلم)
                                                                    @else
                                                                        کارشناسی
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>متقاضی شرکت در آزمون</th>
                                                                <td>{{ $exam->major }}</td>
                                                            </tr>
                                                            <tr class="table-light">
                                                                <td colspan="2"></td>
                                                            </tr>
                                                        @endforeach

                                                        <!-- ====================== مهارت‌ها ====================== -->
                                                        <tr class="table-secondary">
                                                            <th colspan="2" class="text-center">مهارت‌ها</th>
                                                        </tr>

                                                        @foreach ($user->skills as $skill)
                                                            <tr>
                                                                <th>مهارت</th>
                                                                <td>{{ $skill->name_skill_text }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>توضیح</th>
                                                                <td>{{ $skill->description }}</td>
                                                            </tr>
                                                            <tr class="table-light">
                                                                <td colspan="2"></td>
                                                            </tr>
                                                        @endforeach

                                                        <!-- ====================== علاقه‌مندی‌ها ====================== -->
                                                        <tr class="table-secondary">
                                                            <th colspan="2" class="text-center">علاقه‌مندی‌ها</th>
                                                        </tr>

                                                        @foreach ($user->inters as $inte)
                                                            <tr>
                                                                <th>موضوع</th>
                                                                <td>{{ $inte->name_int }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>توضیح</th>
                                                                <td>{{ $inte->description }}</td>
                                                            </tr>
                                                            <tr class="table-light">
                                                                <td colspan="2"></td>
                                                            </tr>
                                                        @endforeach

                                                        <!-- ====================== افتخارات ====================== -->
                                                        <tr class="table-secondary">
                                                            <th colspan="2" class="text-center">افتخارات</th>
                                                        </tr>

                                                        @foreach ($user->achiev as $ach)
                                                            <tr>
                                                                <th>عنوان افتخار</th>
                                                                <td>{{ $ach->name_ach }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>توضیح</th>
                                                                <td>{{ $ach->description }}</td>
                                                            </tr>
                                                            <tr class="table-light">
                                                                <td colspan="2"></td>
                                                            </tr>
                                                        @endforeach

                                                    </table>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </td> --}}

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('script/admin/script2.js') }}"></script>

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
