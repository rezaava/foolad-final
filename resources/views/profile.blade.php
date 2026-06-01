@extends('layout.master')

@section('title')
    پروفایل شما
@endsection

@section('onvan')
    مشخصات شما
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

        form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: var(--word);
        }

        input[type="text"],
        select {
            width: 100%;
            height: 45px;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid var(--border-accent);
            font-size: 0.9rem;
            box-sizing: border-box;
            background-color: #f5f5f5;
            color: #555;
        }

        input[readonly] {
            background-color: #e0e0e0;
            cursor: not-allowed;
        }

        .button-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
            justify-content: center;
        }

        .button-group a {
            flex: 1 1 calc(16.66% - 10px);
            padding: 12px;
            background-color: var(--btn);
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
            text-align: center;
            white-space: nowrap;
        }

        .button-group .btn.show {
            background-color: var(--accent-green) !important;
        }


        .btn:hover {
            background-color: var(--hover);
            color: #fff;
        }

        .tables-container {
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .tables-container h4 {
            margin-bottom: 10px;
            color: var(--text-main);
        }

        .table-wrapper {
            overflow-x: auto;
            margin-top: 1.1rem;
            border-radius: 1rem;
            box-shadow: rgba(0, 0, 0, 0.35) 1.95px 1.95px 2.6px;
        }

        table {
            width: 100%;
            min-width: 500px;
            border-collapse: collapse;
        }

        td {
            font-size: 0.85rem;
        }

        th,
        td {
            text-align: center;
            padding: 10px;
            border-bottom: 1px solid #ccc;
            color: var(--text-main);
        }

        th {
            background-color: var(--accent-green);
            color: #fff;
            font-size: 1rem;
            font-family: pinar
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* مخفی بودن جدول‌ها پیش‌فرض */
        #div-edu,
        #div-work,
        #div-skill,
        #div-achev,
        #div-physical,
        #div-inter {
            display: none;
        }

        form .address-field {
            grid-column: span 2;
            /* در صفحه‌های بزرگ، این فیلد دو ستون جا می‌گیرد */
        }

        /* --- ریسپانسیو --- */
        @media (max-width: 700px) {
            .button-group a {
                flex: 1 1 48%;
                font-size: 13px;
                padding: 10px;
            }

            form .address-field {
                grid-column: span 1;
                /* در موبایل فقط یک ستون می‌شود (تمام عرض) */
            }
        }

        @media (max-width: 500px) {
            form {
                grid-template-columns: 1fr;
            }

            .button-group a {
                flex: 1 1 100%;
                font-size: 13px;
                padding: 10px;
            }

            .card {
                padding: 15px;
            }

            h3 {
                font-size: 1.1rem;
            }

            th,
            td {
                font-size: 0.85rem;
                padding: 8px;
            }
        }
    </style>
@endsection

@section('main')
    <div class="card">
        <h3><i class="fa-solid fa-user"></i> اطلاعات شخصی</h3>
        <form>
            <div>
                <label>نام</label>
                <input type="text" readonly value="{{ $user->name }}">
            </div>
            <div>
                <label>نام خانوادگی</label>
                <input type="text" readonly value="{{ $user->family }}">
            </div>
            <div>
                <label>نام پدر</label>
                <input type="text" readonly value="{{ $user->name_fa }}">
            </div>
            <div>
                <label>کد ملی</label>
                <input type="text" readonly value="{{ $user->code_id }}">
            </div>
            <div>
                <label>شماره موبایل</label>
                <input type="text" readonly value="{{ $user->phone }}">
            </div>
            @if ($user->city_birth)
                <div>
                    <label>استان محل تولد</label>
                    <input type="text" readonly value="{{ $user->city_birth->title }}">
                </div>
            @else
                <div>
                    <label>استان محل تولد</label>
                    <input type="text" readonly value="">
                </div>
            @endif
            @if ($user->city_birth_2)
                <div>
                    <label>شهر محل تولد</label>
                    <input type="text" readonly value="{{ $user->city_birth_2->title }}">
                </div>
            @else
                <div>
                    <label>شهر محل تولد</label>
                    <input type="text" readonly value="">
                </div>
            @endif
            <div>
                <label>تاریخ تولد</label>
                <input type="text" readonly value="{{ $user->farsi_date }}">
            </div>
            <div>
                <label>میزان تحصیلات </label>
                <input type="text" readonly value="{{ $user->edu_text }}">
            </div>
            <div>
                <label>دین</label>
                <input type="text" readonly value="{{ $user->religion_name }}">
            </div>
            @if ($user->city)
                <div>
                    <label>استان محل سکونت</label>
                    <input type="text" readonly value="{{ $user->city->title }}">
                </div>
            @else
                <div>
                    <label>استان محل سکونت</label>
                    <input type="text" readonly value="">
                </div>
            @endif
            @if ($user->city2)
                <div>
                    <label>شهر محل سکونت</label>
                    <input type="text" readonly value="{{ $user->city2->title }}">
                </div>
            @else
                <div>
                    <label>شهر محل سکونت</label>
                    <input type="text" readonly value="">
                </div>
            @endif
            <div>
                <label>افراد تحت تکفل</label>
                <input type="text" readonly value="{{ $user->sponsored_persons }}">
            </div>
            <div>
                <label>جنسیت</label>
                <input type="text" readonly value="{{ $user->gender_name }}">
            </div>
            <div>
                <label>وضعیت تاهل</label>
                <input type="text" readonly value="{{ $user->marital_status_name }}">
            </div>
            @if ($user->gender === '1')
                <div>
                    <label>وضعیت خدمت</label>
                    <input type="text" readonly value="{{ $user->sarbazi }}">
                </div>
            @endif
            <div class="address-field">
                <label>آدرس</label>
                <input type="text" class="textArea" readonly value="{{ $user->address }}">
            </div>

            <div>
                <label> کد داوطلبی</label>
                <input type="text" readonly value="{{ $user->code_ex }}">
            </div>

        </form>

        <style>
            .btn-check:checked+.btn, .btn.active, .btn.show, .btn:first-child:active, :not(.btn-check)+.btn:active{
            background-color: var(--accent-green) !important;
        }
        </style>
        <div class="button-group">
            <a id="edu" class="btn">سوابق تحصیلی</a>
            <a id="work" class="btn">سوابق کاری</a>
            <a id="physical" class="btn">نوع آزمون</a>
            <a id="skill" class="btn">مهارت‌ها</a>
            <a id="inter" class="btn">علاقه‌مندی‌ها</a>
            <a id="achev" class="btn">افتخارات</a>
        </div>

        <div class="tables-container">
            {{-- سوابق تحصیلی --}}
            <div id="div-edu">
                <h4>سوابق تحصیلی</h4>
                @foreach ($edus as $edu)
                    <div class="table-wrapper">
                        <table>
                            <tr>
                                <th>محل تحصیل</th>
                                <th>مدرک</th>
                                <th>رشته</th>
                                <th>معدل</th>
                                <th>سال فارغ‌التحصیلی</th>
                            </tr>
                            <tr>
                                <td>{{ $edu->name_school }}</td>
                                <td>{{ $edu->degree_name }}</td>
                                <td>{{ $edu->field_name }}</td>
                                <td>{{ $edu->score }}</td>
                                <td>{{ $edu->graduation_date }}</td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>

            {{-- سوابق کاری --}}
            <div id="div-work">
                <h4>سوابق کاری</h4>
                @foreach ($works as $work)
                    <div class="table-wrapper">
                        <table>
                            <tr>
                                <th>عنوان شغل</th>
                                <th>محل کار</th>
                                <th>وظایف</th>
                                <th>توضیح</th>
                                <th>بیمه</th>
                                <th>تاریخ شروع</th>
                                <th>تاریخ پایان</th>
                            </tr>
                            <tr>
                                <td>{{ $work->name_job }}</td>
                                <td>{{ $work->name_compony }}</td>
                                <td>{{ $work->responsibility }}</td>
                                <td>{{ $work->tasks }}</td>
                                <td>{{ $work->bemeh_name }}</td>
                                <td>{{ $work->date_stsart }}</td>
                                <td>{{ $work->date_end }}</td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>

            {{-- توانمندی‌ها --}}
            <div id="div-physical">
                <h4>نوع آزمون</h4>
                @foreach ($user->examTypes as $exam)
                    <div class="table-wrapper">
                        <table>
                            <tr>
                                <th>مقطع تحصیلی</th>
                                <th>متقاضی شرکت در آزمون</th>
                            </tr>
                            <tr>
                                <td>
                                    @if ( $exam->level == 'diploma' )
                                    دیپلم
                                    @elseif ($exam->level == 'associate')
                                    کاردانی (فوق دیپلم)
                                    @else
                                    کارشناسی
                                    @endif
                                </td>
                                <td>{{ $exam->major }}</td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>

            {{-- مهارت‌ها --}}
            <div id="div-skill">
                <h4>مهارت‌ها</h4>
                @foreach ($skills as $skill)
                    <div class="table-wrapper">
                        <table>
                            <tr>
                                <th>مهارت</th>
                                <th>توضیح</th>
                            </tr>
                            <tr>
                                <td>{{ $skill->name_skill_text }}</td>
                                <td>{{ $skill->description }}</td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>

            {{-- علاقه‌مندی‌ها --}}
            <div id="div-inter">
                <h4>علاقه‌مندی‌ها</h4>
                @foreach ($inters as $inte)
                    <div class="table-wrapper">
                        <table>
                            <tr>
                                <th>موضوع</th>
                                <th>توضیح</th>
                            </tr>
                            <tr>
                                <td>{{ $inte->name_int }}</td>
                                <td>{{ $inte->description }}</td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>

            {{-- افتخارات --}}
            <div id="div-achev">
                <h4>افتخارات</h4>
                @foreach ($achiev as $ach)
                    <div class="table-wrapper">
                        <table>
                            <tr>
                                <th>عنوان افتخار</th>
                                <th>توضیح</th>
                            </tr>
                            <tr>
                                <td>{{ $ach->name_ach }}</td>
                                <td>{{ $ach->description }}</td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>
        </div>
    </div>





    <!-- Button to open modal -->
<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#infoModal">
    مشاهده اطلاعات
</button>

<!-- Modal -->
<div class="modal fade" id="infoModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">مشاهده و تأیید اطلاعات</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <!-- USER INFO TABLE -->
                <h5 class="mb-3">اطلاعات هویتی کاربر</h5>

                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr><th>نام</th><td>{{ $user->name }}</td></tr>
                        <tr><th>نام خانوادگی</th><td>{{ $user->family }}</td></tr>
                        <tr><th>نام پدر</th><td>{{ $user->name_fa }}</td></tr>
                        <tr><th>کد ملی</th><td>{{ $user->code_id }}</td></tr>
                        <tr><th>شماره موبایل</th><td>{{ $user->phone }}</td></tr>
                        <tr><th>استان محل تولد</th><td>{{ $user->city_birth->title ?? '' }}</td></tr>
                        <tr><th>شهر محل تولد</th><td>{{ $user->city_birth_2->title ?? '' }}</td></tr>
                        <tr><th>تاریخ تولد</th><td>{{ $user->farsi_date }}</td></tr>
                        <tr><th>میزان تحصیلات</th><td>{{ $user->edu_text }}</td></tr>
                        <tr><th>دین</th><td>{{ $user->religion_name }}</td></tr>
                        <tr><th>استان محل سکونت</th><td>{{ $user->city->title ?? '' }}</td></tr>
                        <tr><th>شهر محل سکونت</th><td>{{ $user->city2->title ?? '' }}</td></tr>
                        <tr><th>افراد تحت تکفل</th><td>{{ $user->sponsored_persons }}</td></tr>
                        <tr><th>جنسیت</th><td>{{ $user->gender_name }}</td></tr>
                        <tr><th>وضعیت تاهل</th><td>{{ $user->marital_status_name }}</td></tr>

                        @if ($user->gender === '1')
                        <tr><th>وضعیت خدمت</th><td>{{ $user->sarbazi }}</td></tr>
                        @endif

                        <tr><th>آدرس</th><td>{{ $user->address }}</td></tr>
                        <tr><th>کد داوطلبی</th><td>{{ $user->code_ex }}</td></tr>
                    </tbody>
                </table>

                <hr>

                <!-- TABS -->
                <ul class="nav nav-tabs" id="infoTabs" role="tablist">

                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#edu">سوابق تحصیلی</button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#work">سوابق کاری</button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#physical">نوع آزمون</button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#skill">مهارت‌ها</button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#inter">علاقه‌مندی‌ها</button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#ach">افتخارات</button>
                    </li>

                </ul>

                <!-- TAB CONTENT -->
                <div class="tab-content mt-3">

                    <!-- EDUCATION -->
                    <div class="tab-pane fade show active" id="edu">
                        @foreach ($edus as $edu)
                        <table class="table table-bordered table-striped mb-3">
                            <tr>
                                <th>محل تحصیل</th><th>مدرک</th><th>رشته</th><th>معدل</th><th>سال فارغ‌التحصیلی</th>
                            </tr>
                            <tr>
                                <td>{{ $edu->name_school }}</td>
                                <td>{{ $edu->degree_name }}</td>
                                <td>{{ $edu->field_name }}</td>
                                <td>{{ $edu->score }}</td>
                                <td>{{ $edu->graduation_date }}</td>
                            </tr>
                        </table>
                        @endforeach
                    </div>

                    <!-- WORK -->
                    <div class="tab-pane fade" id="work">
                        @foreach ($works as $work)
                        <table class="table table-bordered table-striped mb-3">
                            <tr>
                                <th>عنوان شغل</th><th>محل کار</th><th>وظایف</th><th>توضیح</th>
                                <th>بیمه</th><th>شروع</th><th>پایان</th>
                            </tr>
                            <tr>
                                <td>{{ $work->name_job }}</td>
                                <td>{{ $work->name_compony }}</td>
                                <td>{{ $work->responsibility }}</td>
                                <td>{{ $work->tasks }}</td>
                                <td>{{ $work->bemeh_name }}</td>
                                <td>{{ $work->date_stsart }}</td>
                                <td>{{ $work->date_end }}</td>
                            </tr>
                        </table>
                        @endforeach
                    </div>

                    <!-- EXAM TYPE -->
                    <div class="tab-pane fade" id="physical">
                        @foreach ($user->examTypes as $exam)
                        <table class="table table-bordered table-striped mb-3">
                            <tr><th>مقطع</th><th>رشته آزمون</th></tr>
                            <tr>
                                <td>
                                    @if ($exam->level == 'diploma') دیپلم
                                    @elseif($exam->level=='associate') کاردانی
                                    @else کارشناسی
                                    @endif
                                </td>
                                <td>{{ $exam->major }}</td>
                            </tr>
                        </table>
                        @endforeach
                    </div>

                    <!-- SKILLS -->
                    <div class="tab-pane fade" id="skill">
                        @foreach ($skills as $skill)
                        <table class="table table-bordered table-striped mb-3">
                            <tr><th>مهارت</th><th>توضیح</th></tr>
                            <tr>
                                <td>{{ $skill->name_skill_text }}</td>
                                <td>{{ $skill->description }}</td>
                            </tr>
                        </table>
                        @endforeach
                    </div>

                    <!-- INTERESTS -->
                    <div class="tab-pane fade" id="inter">
                        @foreach ($inters as $inte)
                        <table class="table table-bordered table-striped mb-3">
                            <tr><th>موضوع</th><th>توضیح</th></tr>
                            <tr>
                                <td>{{ $inte->name_int }}</td>
                                <td>{{ $inte->description }}</td>
                            </tr>
                        </table>
                        @endforeach
                    </div>

                    <!-- ACHIEVEMENTS -->
                    <div class="tab-pane fade" id="ach">
                        @foreach ($achiev as $ach)
                        <table class="table table-bordered table-striped mb-3">
                            <tr><th>عنوان افتخار</th><th>توضیح</th></tr>
                            <tr>
                                <td>{{ $ach->name_ach }}</td>
                                <td>{{ $ach->description }}</td>
                            </tr>
                        </table>
                        @endforeach
                    </div>
                </div>

                <hr>

                <!-- CONFIRMATION CHECKBOX -->
                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="confirmCheck">
                    <label class="form-check-label" for="confirmCheck">
                        تمامی اطلاعات فوق صحیح است.
                    </label>
                </div>

            </div>

            <div class="modal-footer">
                <form id="finalSubmitForm" action="#" method="POST">
                    @csrf
                    <button type="submit" id="confirmBtn" class="btn btn-success" disabled>تأیید و ادامه</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('confirmCheck').addEventListener('change', function() {
    document.getElementById('confirmBtn').disabled = !this.checked;
});
</script>

@endsection

@section('script')
    <script src="{{ asset('script/script-table.js') }}"></script>
@endsection
