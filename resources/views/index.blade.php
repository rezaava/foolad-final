@extends('layout.master')

@section('main')
    <main>
        <div class="container-1">
            <!-- Progress Bar -->

            <div class="mb-3">

                <button class="btn1
      @if (session('currentStep') == 1) d-none @endif" id="prev2" disabled><i
                        class="fa fa-arrow-right"></i></button>
                <button class="btn1
      @if (session('currentStep') == 1) d-none @endif" id="next2"><i
                        class="fa fa-arrow-left"></i></button>

            </div>
            <style>
                .progress-container .step:hover {
                    cursor: pointer;
                }

                #infoModal th {
                    background-color: unset !important;
                    width: 25%;
                }
            </style>
            <div class="progtess-container-2">
                <div class="progress-container">

                    <hr class="progress-bar-back" />
                    <hr class="progress-bar-front" />

                    <div class="step bg-success checked">
                        <span class="num mt-1"></span><small class="text-num">شروع ثبت نام </small>
                    </div>
                    <div class="step @if (session('currentStep') == 1) disabled @endif">
                        <span class="num mt-1">۱</span><small class="text-num-2">مشخصات فردی</small>
                    </div>
                    <div class="step @if (session('currentStep') == 1) disabled @endif">
                        <span class="num mt-1">۲</span><small class="text-num">نوع آزمون</small>
                    </div>
                    <div class="step @if (session('currentStep') == 1) disabled @endif">
                        <span class="num mt-1">۳</span><small class="text-num-2">سوابق تحصیلی </small>
                    </div>
                    <div class="step @if (session('currentStep') == 1) disabled @endif">
                        <span class="num mt-1">۴</span><small class="text-num">سوابق کاری</small>
                    </div>
                    <div class="step @if (session('currentStep') == 1) disabled @endif">
                        <span class="num mt-1">۵</span><small class="text-num-2">مهارت‌ها</small>
                    </div>
                    <div class="step @if (session('currentStep') == 1) disabled @endif">
                        <span class="num mt-1">۶</span><small class="text-num">علاقمندی‌ها</small>
                    </div>
                    <div class="step @if (session('currentStep') == 1) disabled @endif">
                        <span class="num mt-1">۷</span><small class="text-num-2">افتخارات</small>
                    </div>
                    <div class="step @if (session('currentStep') == 1) disabled @endif bg-success">
                        <span class="num mt-1"></span><small class="text-num">پرداخت و ثبت نام</small>
                    </div>

                </div>
            </div>

            <!-- Forms -->
            <div class="form-container">

                <!-- Step 1 -->
                <div class="form-step form-step-active">
                    <h2 class="mt-4" style="font-size: 2.2rem">شروع ثبت نام</h2>
                    @php
                        $step = session('currentStep', 1); // اگر سشن نبود، مرحله ۱ پیش‌فرضه
                    @endphp
                    <img src="{{ asset($poster->value) }}" alt=""
                        style="width: 100%;max-width: 600px;border-radius: 0.8rem">
                    <div class="d-flex justify-content-center align-items-center flex-column mt-4">
                        <p>
                            <a href="{{ asset('files/terms.pdf') }}" download>دریافت دفترچه راهنمای ثبت نام در آزمون
                                استخدامی</a>
                        </p>
                        <span style="line-height: 1.6rem" class="mb-4 text-danger"><input type="checkbox" id="checkbox" @if (session('currentStep') != 1) checked @endif
                                class="mx-2 ">
                            اینجانب دفترچه راهنمای ثبت نام در آزمون استخدامی را به دقت مطالعه کرده و با علم به اینکه شرایط
                            لازم را دارا بوده ام ثبت نام نموده ام لذا اگر پس از ثبت نام مشخص شود شرایط لازم را دارا نبوده ام
                            شکایتی در این خصوص نخواهم داشت.
                        </span>
                        <a id="next1" class="btn btn-success w-50 @if (session('currentStep') == 1) d-none @endif ">شروع ثبت نام</a>
                    </div>
                    {{-- @else --}}
                    {{-- <div style="display: flex;justify-content: center ; align-items: center">
          <div class="mt-5 bg-warning text-dark p-1 style-payan" style="font-size: 1rem">
            <p>متقاضی گرامی شما ثبت نام خود را نهایی کردید برای مشاهده اطلاعات به منو پروفایل مراجعه کنید</p>
          </div>
        </div> --}}
                    {{-- @endif --}}
                </div>

                <!-- Step 2 -->
                @if (Auth::user())
                    <div class="form-step">

                        <h2>مشخصات فردی</h2>

                        <form action="/singup" method="POST" enctype="multipart/form-data" id="postForm">
                            @csrf
                            @php
                                $step = session('currentStep', 2); // اگر سشن نبود، مرحله ۱ پیش‌فرضه
                            @endphp

                            <div class="form-floating mb-3 mt-3" style="direction: rtl; text-align: right;">
                                <input name="name" class="form-control" type="text"
                                    value="{{ old('name', Auth::user()->name) }}" placeholder="نام" />
                                <label for="name" class="label-date">نام*</label>
                            </div>
                            @error('name')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <div class="form-floating mb-3 mt-3" style="direction: rtl; text-align: right;">
                                <input name="family" class="form-control" value="{{ old('family', Auth::user()->family) }}"
                                    type="text" placeholder="نام خانوادگی" />
                                <label for="family" class="label-date">نام خانوادگی*</label>
                            </div>
                            @error('family')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror

                            <div class="form-floating mb-3 mt-3" style="direction: rtl; text-align: right;">
                                <input name="code" disabled class="form-control" value="{{ Auth::user()->code_id }}"
                                    type="text" placeholder="کدملی" />
                                <label for="family" class="label-date">کدملی*</label>
                            </div>

                            <div class="form-floating mb-3 mt-3" style="direction: rtl; text-align: right;">
                                <input name="name_fa" class="form-control"
                                    value="{{ old('name_fa', Auth::user()->name_fa) }}" type="text"
                                    placeholder="نام پدر" />
                                <label for="name_fa" class="label-date">نام پدر*</label>
                            </div>
                            @error('name_fa')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            {{-- @if (Auth::user()->birtday) --}}
                            <!-- HTML (محل نمایش سن و خطا) -->
                            <div class="form-floating mb-3 mt-3" style="direction: rtl; text-align: right;">
                                <input type="text" id="datepicker" name="date" class="form-control"
                                    value="{{ old('date', $shamsi) }}" placeholder="تاریخ تولد">
                                <label for="" class="label-date">تاریخ تولد*</label>
                            </div>

                            <small id="age-text" class="bg-info text-muted p-0 m-0"
                                style="border-radius: 0.6rem;font-size: 0.8rem">
                                سن شما {{ $age ?? '' }} می‌باشد.
                            </small>

                            <p id="age-error" class="text-danger mt-1" style="display:none; font-size: 0.9rem;"></p>
                            {{-- @else
              <div class="form-floating mb-3 mt-3" style="direction: rtl; text-align: right;">
                <input type="text" id="datepicker" name="date" class="form-control" value=""placeholder="تاریخ تولد">
                <label for="" class="label-date">تاریخ تولد</label>
              </div>
          @endif --}}
                            @error('date')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }} </small>
                            @enderror
                            <select name="single" class="form-select">
                                <option value="" selected disabled>وضعیت تأهل*</option>
                                <option value="1" @if (Auth::user()->marital_status == '1' || old('single') == '1') selected @endif>مجرد</option>
                                <option value="2" @if (Auth::user()->marital_status == '2' || old('single') == '2') selected @endif>متاهل</option>
                            </select>
                            @error('single')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <div class="form-floating mb-3 mt-3" style="direction: rtl; text-align: right;">
                                <input value="{{ old('people', Auth::user()->sponsored_persons) }}" name="people"
                                    class="form-control" id="people" type="text" placeholder="افراد تحت کفالت" />
                                <label for="people" class="label-date">تعداد افراد تحت تکفل*</label>
                            </div>
                            @error('people')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <select name="gender" id="gender" class="form-select" onchange="toggleMilitary()">
                                <option value="" selected disabled>جنسیت*</option>
                                <option value="1" @if (Auth::user()->gender == '1' || old('gender') == '1') selected @endif>مرد</option>
                                <option value="2" @if (Auth::user()->gender == '2' || old('gender') == '2') selected @endif>زن</option>
                            </select>
                            @error('gender')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror

                            <select name="edu" class="form-select">
                                <option value="" selected disabled>میزان تحصیلات*</option>
                                <option value="1" @if (Auth::user()->edu == '1' || old('edu') == '1') selected @endif>بی سواد</option>
                                {{-- <option value="2" @if (Auth::user()->edu == '2' || old('edu') == '2') selected @endif>سیکل</option> --}}
                                <option value="3" @if (Auth::user()->edu == '3' || old('edu') == '3') selected @endif>دیپلم</option>
                                <option value="4" @if (Auth::user()->edu == '4' || old('edu') == '4') selected @endif>کاردانی</option>
                                <option value="5" @if (Auth::user()->edu == '5' || old('edu') == '5') selected @endif>لیسانس</option>
                                <option value="6" @if (Auth::user()->edu == '6' || old('edu') == '6') selected @endif>فوق لیسانس
                                </option>
                                <option value="7" @if (Auth::user()->edu == '7' || old('edu') == '7') selected @endif>دکتری</option>
                            </select>
                            @error('edu')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror

                            <div class="form-floating mb-3 mt-3" style="direction: rtl; text-align: right;">
                                <input name="phone" class="form-control" disabled readonly
                                    value="{{ old('phone', Auth::user()->phone) }}" type="text"
                                    placeholder="شماره همراه" />
                                <label for="phone" class="label-date">شماره همراه*</label>
                            </div>
                            @error('phone')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            {{-- انتخاب دین --}}
                            <select name="diyn" id="dyin" class="form-select">
                                <option value="" disabled @if (!old('diyn') && !Auth::user()->religion) selected @endif>دین*
                                </option>

                                <option value="1" @if (old('diyn') == '1' || Auth::user()->religion == '1') selected @endif>
                                    اسلام
                                </option>

                                <option value="2" @if (old('diyn') == '2' || Auth::user()->religion == '2') selected @endif>
                                    زرتشت
                                </option>

                                <option value="3" @if (old('diyn') == '3' || Auth::user()->religion == '3') selected @endif>
                                    مسیحیت
                                </option>

                                <option value="4" @if (old('diyn') == '4' || Auth::user()->religion == '4') selected @endif>
                                    سایر
                                </option>
                            </select>

                            @error('diyn')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">
                                    خطا: {{ $message }}
                                </small>
                            @enderror

                            {{-- فیلد مذهب --}}
                            <select name="religion2" id="dyin2" class="form-select mt-2">
                                <option value="" selected disabled>مذهب خود را انتخاب کنید*</option>

                                <option value="1" @if (old('religion2') == '1' || Auth::user()->religion2 == '1') selected @endif>
                                    شیعه
                                </option>

                                <option value="2" @if (old('religion2') == '2' || Auth::user()->religion2 == '2') selected @endif>
                                    سنی
                                </option>

                                <option value="3" @if (old('religion2') == '3' || Auth::user()->religion2 == '3') selected @endif>
                                    کاتولیک
                                </option>

                                <option value="4" @if (old('religion2') == '4' || Auth::user()->religion2 == '4') selected @endif>
                                    پروتستان
                                </option>
                                <option value="5" @if (old('religion2') == '5' || Auth::user()->religion2 == '5') selected @endif>
                                    ارتودوکس
                                </option>
                            </select>

                            {{-- فیلد دین دیگر (وقتی "سایر" انتخاب شود) --}}
                            <input type="text" name="other_religion" id="other-religion" class="form-control mt-2"
                                placeholder="دین و مذهب خود را وارد کنید. مثال: اسلام، شیعه"
                                value="{{ old('other_religion') }}" style="display: none;">

                            <label for="province" class="mx-right">استان محل تولد*</label>
                            <select name="aderess_birt" id="province" class="form-select">
                                <option value="" selected disabled>استان محل تولد</option>
                                @foreach ($citys as $city)
                                    <option value="{{ $city->id }}"
                                        @if (Auth::user()->place_birth == $city->id) selected @endif>{{ $city->title }}</option>
                                @endforeach
                            </select>

                            <label for="city" class="mx-right">شهر محل تولد*</label>
                            <select id="city" name="aderess_birt_2" class="form-select mt-2">
                                <option value="" selected disabled>شهر محل تولد</option>
                            </select>

                            <label for="province1" class="mx-right">استان محل سکونت*</label>
                            <select name="city" id="province1" class="form-select">
                                <option value="" selected disabled>استان محل سکونت</option>
                                @foreach ($citys as $city)
                                    <option @if (Auth::user()->city == $city->id) selected @endif
                                        value="{{ $city->id }}">{{ $city->title }}</option>
                                @endforeach
                            </select>

                            <label for="city22" class="mx-right">شهر محل سکونت*</label>
                            <select id="city22" name="city2" class="form-select mt-2">

                                <option value="" selected disabled>شهر محل سکونت</option>

                            </select>

                            <div class="form-floating mb-3 mt-3" style="direction: rtl; text-align: right;">
                                <input name="aderess" class="form-control"
                                    value="{{ old('aderess', Auth::user()->address) }}" type="text"
                                    placeholder="آدرس محل سکونت" />
                                <label for="aderess" class="label-date">آدرس محل سکونت*</label>
                            </div>
                            @error('aderess')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <div class="form-floating mb-3 mt-3" style="direction: rtl; text-align: right;">
                                <input name="code_post" id="code_post" class="form-control"
                                    value="{{ old('code_post', Auth::user()->code_post) }}" type="text"
                                    placeholder="کدپستی" />
                                <label for="code_post" class="label-date">کدپستی*</label>
                            </div>
                            <small id="errorPost" class="bg-danger text-muted d-none"
                                style="border-radius: 0.6rem;font-size: 0.8rem">خطا: کدپستی نامعتبر هست</small>
                            @error('code_post')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <div class="" id="military-container">
                                <select name="payan_card" id="payan_card" class="form-select">
                                    <option value="" selected disabled>وضعیت خدمت نظام وظیفه*</option>
                                    <option value="1" @if (Auth::user()->kedmat == '1' || old('payan_card') == '1') selected @endif>کارت پایان
                                        خدمت
                                        دارم</option>
                                    <option value="2" @if (Auth::user()->kedmat == '2' || old('payan_card') == '2') selected @endif>کارت معافیت
                                        دارم
                                    </option>
                                    <option value="3" @if (Auth::user()->kedmat == '3' || old('payan_card') == '3') selected @endif>سربازی نرفتم
                                    </option>
                                </select>
                                @error('payan_card')
                                    <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                        {{ $message }}</small>
                                @enderror
                            </div>
                            <select name="payan_card2" id="payan_card2" class="form-select d-none">
                                <option value="1">خرید خدمت</option>
                                <option value="2">پزشکی</option>
                                <option value="3">بنیاد ملی نخبگان</option>
                                <option value="4">موارد خاص</option>
                            </select>

                            <div style="display: flex;justify-content: center;margin-top: 1rem;">
                                <div class="upload-area">
                                    <div id="box1">
                                        <div class="upload-icon"><i class="fa-solid fa-upload"></i></div>
                                        <p>صفحه اول شناسنامه *</p>
                                        <p style="font-size: 0.6rem"> حداکثر حجم فایل 300 کیلو بایت باشد </p>
                                        @error('fileInput')
                                            <small class="bg-danger text-muted"
                                                style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                                {{ $message }}</small>
                                        @enderror
                                        <input type="file" name="fileInput" id="fileInput1"
                                            class="file-input d-none">
                                    </div>

                                    <div id="box2">
                                        <div class="upload-icon"><i class="fa-solid fa-upload"></i></div>
                                        <p>کارت ملی*</p>
                                        <p style="font-size: 0.6rem"> حداکثر حجم فایل 300 کیلو بایت باشد </p>
                                        @error('fileInput2')
                                            <small class="bg-danger text-muted"
                                                style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                                {{ $message }}</small>
                                        @enderror
                                        <input type="file" name="fileInput2" id="fileInput2"
                                            class="file-input d-none">
                                    </div>

                                    <div id="box3">
                                        <div class="upload-icon"><i class="fa-solid fa-upload"></i></div>
                                        <p>کارت پایان خدمت*</p>
                                        <p style="font-size: 0.6rem"> حداکثر حجم فایل 300 کیلو بایت باشد </p>
                                        @error('fileInput3')
                                            <small class="bg-danger text-muted"
                                                style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                                {{ $message }}</small>
                                        @enderror
                                        <input type="file" name="fileInput3" id="fileInput3"
                                            class="file-input d-none">
                                    </div>


                                    <div id="box4">
                                        <div class="upload-icon"><i class="fa-solid fa-upload"></i></div>
                                        <p> عکس 3x4*</p>
                                        <p style="font-size: 0.6rem"> حداکثر حجم فایل 300 کیلو بایت باشد </p>
                                        @error('fileInput4')
                                            <small class="bg-danger text-muted"
                                                style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                                {{ $message }}</small>
                                        @enderror
                                        <input type="file" name="fileInput4" id="fileInput4"
                                            class="file-input d-none">
                                    </div>

                                    {{-- <div id="box5">
                                      <div class="upload-icon"><i class="fa-solid fa-upload"></i></div>
                                      <p>صفحه مشخصات فرزند</p>
                                      <input type="file" name="fileInput5" id="fileInput5" class="file-input d-none" >
                                    </div> --}}







                                </div>
                            </div>
                            <div style="display: flex;justify-content: center;">
                                <div style="display: flex;justify-content: space-between;width: 80%;">
                                    <div class="preview-container" id="preview1">
                                        <p style="font-size: 0.7rem">عکس شناسنامه</p>
                                        <img class="preview-image" alt="Preview">
                                    </div>
                                    <div class="preview-container" id="preview2">
                                        <p style="font-size: 0.7rem">عکس کارت ملی</p>
                                        <img class="preview-image" alt="Preview">
                                    </div>
                                    <div class="preview-container" id="preview3">
                                        <p style="font-size: 0.7rem">عکس کارت پایان خدمت</p>
                                        <img class="preview-image" alt="Preview">
                                    </div>

                                    <div class="preview-container" id="preview4">
                                        <p style="font-size: 0.7rem">عکس 3x4</p>
                                        <img class="preview-image" alt="Preview">
                                    </div>

                                    <div class="preview-container" id="preview5">
                                        <img class="preview-image" alt="Preview">
                                    </div>
                                </div>
                            </div>
                            {{--
                            <div class="row justify-content-center">
                                @if (Auth::user()->img_id)
                                    <div class="col-6 p-2">
                                        <img src="{{ asset(Auth::user()->img_id) }}" alt=""
                                            class="rounded w-100" style="object-fit: cover">
                                    </div>
                                @endif
                                @if (Auth::user()->img_birth)
                                    <div class="col-6 p-2">
                                        <img src="{{ asset(Auth::user()->img_birth) }}" alt=""
                                            class="rounded w-100" style="object-fit: cover">
                                    </div>
                                @endif
                                @if (Auth::user()->img_kedmat)
                                    <div class="col-6 p-2">
                                        <img src="{{ asset(Auth::user()->img_kedmat) }}" alt=""
                                            class="rounded w-100" style="object-fit: cover">
                                    </div>
                                @endif
                                @if (Auth::user()->img_user)
                                    <div class="col-6 p-2">
                                        <img src="{{ asset(Auth::user()->img_user) }}" alt=""
                                            class="rounded w-100" style="object-fit: cover">
                                    </div>
                                @endif
                            </div> --}}
                            <div class="table-responsive mt-4">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>صفحه اول شناسنامه</th>
                                            <th>کارت ملی</th>
                                            <th>کارت پایان خدمت</th>
                                            <th>عکس 3X4</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <img src="{{ asset(Auth::user()->img_birth) }}" alt=""
                                                    class="w-100">
                                            </td>
                                            <td>
                                                <img src="{{ asset(Auth::user()->img_id) }}" alt=""
                                                    class="w-100">
                                            </td>
                                            <td>
                                                <img src="{{ asset(Auth::user()->img_kedmat) }}" alt=""
                                                    class="w-100">
                                            </td>
                                            <td>
                                                <img src="{{ asset(Auth::user()->img_user) }}" alt=""
                                                    class="w-100">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <button class="btn btn-success w-50 mt-2">ثبت اطلاعات</button>
                        </form>
                    </div>

                    <!-- Step 3 -->
                    <div class="form-step">
                        <h2>نوع آزمون</h2>

                        @php
                            $step = session('currentStep', 3);
                        @endphp


                        <form action="/physicalCondition" method="POST" enctype="multipart/form-data">
                            @csrf
                            <label for="educationLevel" class="form-label">مقطع تحصیلی</label>
                            <select id="educationLevel" name="level" class="form-select" onchange="updateMajors()">
                                <option value="" selected disabled>انتخاب کنید</option>
                                <option value="diploma">دیپلم</option>
                                <option value="associate">فوق دیپلم (کاردانی)</option>
                                <option value="bachelor">کارشناسی</option>
                            </select>
                            @error('level')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <!-- رشته تحصیلی -->
                            <div class="mb-3">
                                <label for="major" class="form-label">متقاضی شرکت در آزمون</label>
                                <select id="major" name="major" class="form-select" disabled>
                                    <option value="">لطفا ابتدا مقطع را انتخاب کنید</option>
                                </select>
                                @error('major')
                                    <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                        {{ $message }}</small>
                                @enderror
                            </div>
                            <script>
                                const majorOptions = {
                                    diploma: [
                                        "رياضي فيزيك", "علوم تجربي", "علوم انساني",
                                        "مكانيك", "برق", "متالورژي", "كامپيوتر",
                                        "ساير رشته هاي فني", "راننده پايه يك"
                                    ],
                                    associate: [
                                        "مكانيك", "برق", "متالورژي", "كامپيوتر",
                                        "شيمي", "فوريت هاي پزشكي"
                                    ],
                                    bachelor: [
                                        "مكانيك", "برق", "متالورژي", "كامپيوتر و فناوري اطلاعات",
                                        "صنايع", "عمران", "HSE", "حقوق", "مالي",
                                        "حسابداري", "بازرگاني", "بهداشت حرفه اي"
                                    ]
                                };

                                function updateMajors() {
                                    const levelSelect = document.getElementById('educationLevel');
                                    const majorSelect = document.getElementById('major');
                                    const selectedLevel = levelSelect.value;

                                    // پاک کردن گزینه‌های قبلی
                                    majorSelect.innerHTML = '';

                                    if (selectedLevel) {
                                        // فعال کردن سلکت باکس
                                        majorSelect.disabled = false;

                                        // افزودن گزینه پیشفرض
                                        const defaultOption = document.createElement('option');
                                        defaultOption.value = "";
                                        defaultOption.textContent = "انتخاب کنید";
                                        defaultOption.setAttribute('disabled', 'true');
                                        majorSelect.appendChild(defaultOption);

                                        // افزودن گزینه‌های مربوطه
                                        majorOptions[selectedLevel].forEach(major => {
                                            const option = document.createElement('option');
                                            option.value = major;
                                            option.textContent = major;
                                            majorSelect.appendChild(option);
                                        });
                                    } else {
                                        // غیرفعال کردن اگر مقطع انتخاب نشده
                                        majorSelect.disabled = true;
                                        const defaultOption = document.createElement('option');
                                        defaultOption.value = "";
                                        defaultOption.textContent = "لطفا ابتدا مقطع را انتخاب کنید";
                                        majorSelect.appendChild(defaultOption);
                                    }
                                }
                            </script>
                            @if ($examType)
                                <div class="table-responsive mt-4">
                                    <table class="table table-bordered table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>مقطع تحصیلی</th>
                                                <th>متقاضی شرکت در آزمون</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    @if ($examType->level == 'diploma')
                                                        دیپلم
                                                    @elseif ($examType->level == 'associate')
                                                        کاردانی (فوق دیپلم)
                                                    @else
                                                        کارشناسی
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $examType->major }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                            <button type="submit" class="btn btn-success w-50 mt-2">افزودن به لیست</button>
                        </form>
                    </div>
                    {{-- <select id="physical" name="physical" class="form-select">
                                <option selected>انتخاب وضعیت جسمی*</option>
                                <option value="1">هیچ محدودیتی ندارم</option>
                                <option value="2">دارای محدودیت حرکتی (مثلاً استفاده از ویلچر یا عصا)</option>
                                <option value="3">دارای محدودیت شنوایی</option>
                                <option value="4">دارای محدودیت بینایی</option>
                                <option value="5">دارای محدودیت گفتاری</option>
                                <option value="6">سایر موارد </option>
                            </select>
                            @error('physical')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <textarea id="textArea22" name="text_physical" class="form-control" placeholder=" درباره محدودیت خود توضیحی بدهید*"></textarea>
                            @error('text_physical')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror

                            <div style="display: flex;justify-content: center;margin-top: 1rem;">
                                <div id="box6" class="upload-area" style="justify-content: center">
                                    <div style="display: flex;justify-content: center;flex-direction: column">
                                        <div class="upload-icon"><i class="fa-solid fa-upload"></i></div>
                                        <p>بارگذاری مدرک (اختیاری)</p>
                                    </div>
                                    <input type="file" name="fileInput6" id="fileInput6" class="file-input d-none"
                                        accept="image/*">
                                </div>
                            </div>
                            <div style="display: flex;justify-content: center;">
                                <div style="display: flex;justify-content: center;width: 80%;">
                                    <div class="preview-container" id="preview6">
                                        <img class="preview-image" alt="Preview">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-2 text-center">
                                <span>تذکر: اطلاعاتی که در این صفحه وارد کرده اید را حتما باید به لیست پایین اضافه کنید تا
                                    ثبت شود.</span>
                                </div> --}}

                    {{-- <div class="table-responsive mt-4">
                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>وضعیت جسمی</th>
                                        <th>توضیح</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($physicals as $physical)
                                        <tr>
                                            <td>1</td>
                                            <td>
                                                @switch($physical->name_physical)
                                                    @case(1)
                                                        سالم
                                                    @break

                                                    @case(2)
                                                        محدودیت در حرکت
                                                    @break

                                                    @case(3)
                                                        محدودیت در شنوایی
                                                    @break

                                                    @case(4)
                                                        محدودیت در بینایی
                                                    @break

                                                    @case(5)
                                                        محدودیت در گفتار
                                                    @break

                                                    @case(6)
                                                        سایر موارد
                                                    @break

                                                    @default
                                                        نامشخص
                                                @endswitch
                                            </td>
                                            <td>{{ $physical->text_physical }}</td>
                                            <td>
                                                <button class="btn btn-sm btn-danger">حذف</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div> --}}


                    <!-- Step 4 -->
                    <div class="form-step">
                        <h2>سوابق تحصیلی</h2>

                        <form action="/education" method="POST" enctype="multipart/form-data">
                            @csrf

                            @php
                                $step = session('currentStep', 4); // اگر سشن نبود، مرحله ۱ پیش‌فرضه
                            @endphp

                            <select name="corse" class="form-select">
                                <option selected disabled>مقطع تحصیلی*</option>
                                <option value="1" {{ old('corse') == 1 ? 'selected' : '' }}>فوق دیپلم</option>
                                <option value="2" {{ old('corse') == 2 ? 'selected' : '' }}>دیپلم</option>
                                <option value="3" {{ old('corse') == 3 ? 'selected' : '' }}>کارشناسی</option>
                                <option value="4" {{ old('corse') == 4 ? 'selected' : '' }}>کارشناسی ارشد</option>
                                <option value="5" {{ old('corse') == 5 ? 'selected' : '' }}>دکترا</option>
                            </select>
                            @error('corse')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <input name="university" value="{{ old('university') }}" class="form-control"
                                type="text" placeholder="محل تحصیل*" />
                            @error('university')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <input name="reshteh" value="{{ old('reshteh') }}" class="form-control" type="text"
                                placeholder="رشته*" />
                            @error('reshteh')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <input name="nomreh" value="{{ old('nomreh') }}" class="form-control" type="text"
                                placeholder="معدل*" />
                            @error('nomreh')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            {{-- <input name="date_s_s" class="form-control" type="text" placeholder="تاریخ فارغ التحصیلی*" /> --}}
                            <input type="text" value="{{ old('date_s_s') }}" id="datepicker2" name="date_s_s"
                                class="form-control" value="" placeholder="تاریخ فارغ التحصیلی*">
                            @error('date_s_s')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror

                            {{-- <div class="d-flex justify-content-center align-itmes-center mt-3 mb-3">
                                <input type="hidden" name="exam_status" value="0">
                                <input type="checkbox" name="exam_status" value="1">
                                <p class="p-0 m-0">متقاضی شرکت در آزمون استخدامی با مدرک تحصیلی انتخاب شده هستم</p>
                            </div> --}}
                            <p><span class="text-danger" style="font-size: 1.3rem">تذکر</span>
                                علاوه بر آخرین مقطع تحصیلی که مدرک آن را گرفته اید. ثبت سایر سوابق تحصیلی، تا مقطع دیپلم،
                                الزامی است.
                            </p>

                            <div style="display: flex;justify-content: center;margin-top: 1rem;">
                                <div id="box7" class="upload-area" style="justify-content: center">
                                    <div style="display: flex;justify-content: center;flex-direction: column">
                                        <div class="upload-icon"><i class="fa-solid fa-upload"></i></div>
                                        <p>بارگذاری مدرک تحصیلی*</p>
                                    </div>
                                    <input type="file" name="fileInput7" id="fileInput7" class="file-input d-none"
                                        accept="image/*">
                                </div>
                            </div>
                            <div style="display: flex;justify-content: center;">
                                <div style="display: flex;justify-content: center;width: 80%;">
                                    <div class="preview-container" id="preview7">
                                        <img class="preview-image" alt="Preview">
                                    </div>
                                </div>
                            </div>
                            <div class="mt-2 text-center">
                                <span>تذکر: اطلاعاتی که در این صفحه وارد کرده اید را حتما باید به لیست پایین اضافه کنید تا
                                    ثبت شود.</span>
                                <button class="btn btn-success w-50 mt-2">افزودن به لیست</button>
                            </div>
                        </form>

                        <div class="table-responsive mt-4">
                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>مدرک</th>
                                        <th>محل تحصیل</th>
                                        <th>معدل</th>
                                        <th>تاریخ فارغ التحصیلی</th>
                                        <th>مدرک تحصیلی</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($edus as $edu)
                                        <tr>
                                            <td>1</td>
                                            <td>
                                                @switch($edu->degree)
                                                    @case(1)
                                                        فوق دیپلم
                                                    @break

                                                    @case(2)
                                                        دیپلم
                                                    @break

                                                    @case(3)
                                                        کارشناسی
                                                    @break

                                                    @case(4)
                                                        کارشناسی ارشد
                                                    @break

                                                    @case(5)
                                                        کترا
                                                    @break

                                                    @default
                                                        نامشخص
                                                @endswitch
                                            </td>
                                            <td>{{ $edu->name_school }}</td>
                                            <td>
                                                {{ $edu->score }}
                                            </td>
                                            <td>
                                                {{ $edu->graduation_date }}
                                            </td>
                                            <td>
                                                <img src="{{ asset($edu->img) }}" alt="" width="80">
                                            </td>
                                            <td>
                                                <form action="/edu/{{ $edu->id }}/delete" method="post">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>

                    <!-- Step 5 -->
                    <div class="form-step">
                        <h2>سوابق کاری</h2>

                        <form action="/work" method="POST" enctype="multipart/form-data">
                            @csrf

                            @php
                                $step = session('currentStep', 5); // اگر سشن نبود، مرحله ۱ پیش‌فرضه
                            @endphp

                            <input name="name_job" class="form-control" type="text" placeholder="شغل*" />
                            @error('name_job')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <input name="name_company" class="form-control" type="text" placeholder="نام محل کار*" />
                            @error('name_company')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <input name="masolyat" class="form-control" type="text" placeholder="مسئولیت*" />
                            @error('masolyat')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror

                            {{-- <input name="date_s_w" class="form-control" type="text" placeholder="تاریخ شروع بیمه*" /> --}}
                            
                            <textarea name="text_w" class="form-control" placeholder="شرح وظایف*"></textarea>
                            @error('text_w')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror

                            <select name="bemeh" id="bemeh" class="form-select">
                                <option selected disabled>وضعیت بیمه خود در شغل قبلی را معلوم کنید.* </option>
                                <option value="1">بیمه بودم</option>
                                <option value="2">بیمه نبودم</option>
                                <option value="3">بیمه شرکت های پیمانکاری تابعه شرکت فولاد آلیاژی ایران هستم</option>
                            </select>
                            @error('bemeh')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            
                            <input type="text" id="datepicker3" name="date_s_w" class="form-control" value=""
                                placeholder="تاریخ  شروع بیمه*">
                            @error('date_s_w')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            {{-- <input name="date_e_w" class="form-control" type="text" placeholder="تاریخ پایان بیمه*" /> --}}
                            <input type="text" id="datepicker4" name="date_e_w" class="form-control" value=""
                                placeholder="تاریخ  پایان بیمه*">

                            @error('date_e_w')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            
                            <script>
    document.addEventListener("DOMContentLoaded", function () {
        const select = document.getElementById("bemeh");
        const dateStart = document.getElementById("datepicker3");
        const dateEnd = document.getElementById("datepicker4");

        // تابع برای نمایش یا مخفی کردن تاریخ‌ها
        function toggleDates() {
            if (select.value === "1" || select.value === "3") {
                dateStart.style.display = "block";
                dateEnd.style.display = "block";
            } else {
                dateStart.style.display = "none";
                dateEnd.style.display = "none";
            }
        }

        // اجرای اولیه
        toggleDates();

        // تغییر هنگام انتخاب
        select.addEventListener("change", toggleDates);
    });
</script>
                            
                            <div style="display: flex;justify-content: center;margin-top: 1rem;">
                                <div id="box8" class="upload-area" style="justify-content: center">
                                    <div style="display: flex;justify-content: center;flex-direction: column">
                                        <div class="upload-icon"><i class="fa-solid fa-upload"></i></div>
                                        <p id="work_doc">بارگذاری مدرک (اختیاری)</p>
                                        @error('fileInput8')
                                            <small class="text-danger" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                                {{ $message }}</small>
                                        @enderror
                                    </div>
                                    <input type="file" name="fileInput8" id="fileInput8" class="file-input d-none"
                                        accept="image/*">
                                </div>
                            </div>
                            <div style="display: flex;justify-content: center;">
                                <div style="display: flex;justify-content: center;width: 80%;">
                                    <div class="preview-container" id="preview8">
                                        <img class="preview-image" alt="Preview">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-2 text-center">
                                <span>تذکر: اطلاعاتی که در این صفحه وارد کرده اید را حتما باید به لیست پایین اضافه کنید تا
                                    ثبت شود.</span>
                                <button class="btn btn-success w-50 mt-2" type="submit">افزودن به لیست</button>
                            </div>
                        </form>

                        <div class="table-responsive mt-4">
                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>شغل</th>
                                        <th>نام محل کار</th>
                                        <th>مسئولیت</th>
                                        <th>بیمه</th>
                                        <th>تاریخ شروع</th>
                                        <th>تاریخ پایان</th>
                                        <th>مدرک</th>
                                        <th> عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($works as $work)
                                        <tr>
                                            <td>1</td>
                                            <td>
                                                {{ $work->name_job }}
                                            </td>
                                            <td>{{ $work->name_compony }}</td>
                                            <td>{{ $work->responsibility }}</td>
                                            @if ($work->bemeh === '1')
                                                <td>بیمه بودم</td>
                                            @elseif ($work->bemeh == '2')
                                                <td>بیمه نبودم</td>
                                            @elseif ($work->bemeh == '3')
                                                <td>بیمه شرکت های پیمانکاری تابعه شرکت فولاد آلیاژی ایران بودم</td>
                                            @endif
                                            <td>{{ $work->date_stsart }}</td>
                                            <td>{{ $work->date_end }}</td>
                                            <td>
                                                <img src="{{ asset($work->img) }}" alt="" width="80">
                                            </td>
                                            <td>
                                                <form action="/work/{{ $work->id }}/delete" method="post">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>

                    <!-- Step 6 -->
                    <div class="form-step">
                        <h2>مهارت‌ها</h2>
                        <form action="/skill" method="POST" enctype="multipart/form-data">
                            @csrf

                            @php
                                $step = session('currentStep', 6); // اگر سشن نبود، مرحله ۱ پیش‌فرضه
                            @endphp

                            <select name="skills" class="form-select">
                                <option selected disabled>نوع مهارت*</option>
                                <option value="1">رانندگی</option>
                                <option value="2">مدیریتی</option>
                                <option value="3">روابط عمومی</option>
                                <option value="4">نرم‌افزاری</option>
                                <option value="5">فنی</option>
                                <option value="6">زبان خارجی</option>
                                <option value="7">تخصصی</option>
                                <option value="9">سایر موارد</option>
                                <option value="8">مهارتی ندارم</option>
                            </select>
                            @error('skills')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <textarea name="text_s" class="form-control" placeholder="توضیح مختصر درباره مهارت*"></textarea>
                            @error('text_s')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror

                            <div style="display: flex;justify-content: center;margin-top: 1rem;">
                                <div id="box9" class="upload-area" style="justify-content: center">
                                    <div style="display: flex;justify-content: center;flex-direction: column">
                                        <div class="upload-icon"><i class="fa-solid fa-upload"></i></div>
                                        <p>بارگذاری مدرک (اختیاری)</p>
                                    </div>
                                    <input type="file" name="fileInput9" id="fileInput9" class="file-input d-none"
                                        accept="image/*">
                                </div>
                            </div>

                            <div style="display: flex;justify-content: center;">
                                <div style="display: flex;justify-content: center;width: 80%;">
                                    <div class="preview-container" id="preview9">
                                        <img class="preview-image" alt="Preview">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-2 text-center">
                                <span>تذکر: اطلاعاتی که در این صفحه وارد کرده اید را حتما باید به لیست پایین اضافه کنید تا
                                    ثبت
                                    شود.</span>
                                <button class="btn btn-success w-50 mt-2">افزودن به لیست</button>
                            </div>

                        </form>
                        <div class="table-responsive mt-4">
                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>نوع مهارت</th>
                                        <th>توضیح </th>
                                        <th>مدرک </th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($skills as $skill)
                                        <tr>
                                            <td>1</td>
                                            <td>
                                                @switch($skill->name_skill)
                                                    @case(1)
                                                        رانندگی
                                                    @break

                                                    @case(2)
                                                        مدیریتی
                                                    @break

                                                    @case(3)
                                                        روابط عمومی
                                                    @break

                                                    @case(4)
                                                        نرم افزاری
                                                    @break

                                                    @case(5)
                                                        فنی و حرفه ای
                                                    @break

                                                    @case(6)
                                                        زبان خارجی
                                                    @break

                                                    @case(7)
                                                        تخصصی
                                                    @break

                                                    @case(8)
                                                        مهارتی ندارم
                                                    @break

                                                    @case(9)
                                                        سایر موارد
                                                    @break

                                                    @default
                                                        نامشخص
                                                @endswitch
                                            </td>
                                            <td>{{ $skill->description }}</td>
                                            <td>
                                                <img src="{{ asset($skill->img) }}" alt="" width="80">
                                            </td>
                                            <td>
                                                <form action="/skill/{{ $skill->id }}/delete" method="post">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>

                    <!-- Step 7 -->
                    <div class="form-step">
                        <h2>علاقمندی‌ها</h2>
                        <form action="/intere" method="POST" enctype="multipart/form-data">
                            @csrf

                            @php
                                $step = session('currentStep', 7); // اگر سشن نبود، مرحله ۱ پیش‌فرضه
                            @endphp

                            <select name="interests" class="form-select">
                                <option selected disabled>نوع علاقه*</option>
                                <option value="1">ورزشی</option>
                                <option value="2">هنری</option>
                                <option value="3">فرهنگی</option>
                                <option value="4">اجتماعی</option>
                                <option value="5">سایر علاقه مندی ها</option>
                            </select>
                            @error('interests')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <textarea name="text_int" class="form-control" placeholder=" درباره علاقه خود توضیحی بدهید*"></textarea>
                            @error('text_int')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror

                            <div style="display: flex;justify-content: center;margin-top: 1rem;">
                                <div id="box10" class="upload-area" style="justify-content: center">
                                    <div style="display: flex;justify-content: center;flex-direction: column">
                                        <div class="upload-icon"><i class="fa-solid fa-upload"></i></div>
                                        <p>بارگذاری مدرک (اختیاری)</p>
                                    </div>
                                    <input type="file" name="fileInput10" id="fileInput10" class="file-input d-none"
                                        accept="image/*">
                                </div>
                            </div>

                            <div style="display: flex;justify-content: center;">
                                <div style="display: flex;justify-content: center;width: 80%;">
                                    <div class="preview-container" id="preview10">
                                        <img class="preview-image" alt="Preview">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-2 text-center">
                                <span>تذکر: اطلاعاتی که در این صفحه وارد کرده اید را حتما باید به لیست پایین اضافه کنید تا
                                    ثبت
                                    شود.</span>
                                <button class="btn btn-success w-50 mt-2">افزودن به لیست</button>
                            </div>
                        </form>
                        <div class="table-responsive mt-4">
                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>نوع علاقه</th>
                                        <th>توضیح</th>
                                        <th>مدرک</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($intes as $inte)
                                        <tr>
                                            <td>1</td>
                                            <td>
                                                @switch($inte->name_interest)
                                                    @case(1)
                                                        ورزشی
                                                    @break

                                                    @case(2)
                                                        هنری
                                                    @break

                                                    @case(3)
                                                        فرهنگی
                                                    @break

                                                    @case(4)
                                                        اجتماعی
                                                    @break

                                                    @case(5)
                                                        سایر علاقه مندی ها
                                                    @break

                                                    @default
                                                        نامشخص
                                                @endswitch
                                            </td>
                                            <td>{{ $inte->description }}</td>
                                            <td>
                                                <img src="{{ asset($inte->img) }}" alt="" width="80">
                                            </td>
                                            <td>
                                                <form action="/interest/{{ $inte->id }}/delete" method="post">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Step 8 -->
                    <div class="form-step">
                        <h2>افتخارات</h2>
                        <p style="color: var(--text-form)">
                            اگر افتخاراتی مانند پروژه علمی، انتشارات یا مقالات، جوایز یا عضویت در انجمن‌ها دارید، فرم را پر
                            کنید.
                        </p>
                        <form action="/achievement" method="POST" enctype="multipart/form-data">
                            @csrf

                            @php
                                $step = session('currentStep', 8); // اگر سشن نبود، مرحله ۱ پیش‌فرضه
                            @endphp

                            <select name="achivements" class="form-select">
                                <option selected disabled>نوع افتخار*</option>
                                <option value="1">جوایز و تقدیرنامه‌ها</option>
                                <option value="2">انتشارات و مقالات</option>
                                <option value="3">پروژه علمی</option>
                                <option value="4">عضویت در انجمن‌ها</option>
                                <option value="5">سایر افتخارات</option>
                                {{-- <option value="5">ندارم</option> --}}
                            </select>
                            @error('achivements')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <textarea name="text_ach" class="form-control" placeholder="توضیح کوتاه درباره افتخار*"></textarea>
                            @error('text_ach')
                                <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <div style="display: flex;justify-content: center;margin-top: 1rem;">
                                <div id="box11" class="upload-area" style="justify-content: center">
                                    <div style="display: flex;justify-content: center;flex-direction: column">
                                        <div class="upload-icon"><i class="fa-solid fa-upload"></i></div>
                                        <p>بارگذاری تقدیر نامه یا مقالات</p>
                                    </div>
                                    <input type="file" name="fileInput11" id="fileInput11" class="file-input d-none"
                                        accept="image/*">
                                </div>
                            </div>
                            <div style="display: flex;justify-content: center;">
                                <div style="display: flex;justify-content: center;width: 80%;">
                                    <div class="preview-container" id="preview11">
                                        <img class="preview-image" alt="Preview">
                                    </div>
                                </div>
                            </div>
                            <div class="mt-2 text-center">
                                <span>تذکر: اطلاعاتی که در این صفحه وارد کرده اید را حتما باید به لیست پایین اضافه کنید تا
                                    ثبت
                                    شود.</span>
                                <button class="btn btn-success w-50 mt-2">افزودن به لیست</button>
                            </div>
                        </form>

                        <div class="table-responsive mt-4">
                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>نوع افتخار</th>
                                        <th>توضیحات</th>
                                        <th>مدرک</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($achevs as $achev)
                                        <tr>
                                            <td>1</td>
                                            <td>
                                                @switch($achev->name_achievement)
                                                    @case(1)
                                                        جوایز و تقدیرنامه ها
                                                    @break

                                                    @case(2)
                                                        انتشارات و مقالات
                                                    @break

                                                    @case(3)
                                                        پروژه علمی
                                                    @break

                                                    @case(4)
                                                        عضویت در انجمن ها
                                                    @break

                                                    @case(5)
                                                        ندارم
                                                    @break

                                                    @default
                                                        نامشخص
                                                @endswitch
                                            </td>
                                            <td>{{ $achev->description }}</td>
                                            <td>
                                                <img src="{{ asset($achev->img) }}" alt="" width="80">
                                            </td>
                                            <td>
                                                <form action="/achevment/{{ $achev->id }}/delete" method="post">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>

                    <!-- Step 9 -->
                    <div class="form-step">
                        @if ($step === 8)
                            @php
                                session(['currentStep' => 0]);
                            @endphp
                        @endif
                        <h2>پرداخت و ثبت نام</h2>
                        <p><span class="text-danger" style="font-size: 1.4rem">توجه :</span> در صورتی که بدون دارا بودن
                            شرایط لازم ،
                            وجه ثبت نام را پرداخت کنید، امکان بازگشت مبلغ وجود ندارد</p>
                        <form action="/finalsubmit" id="finalForm" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="d-flex justify-content-center gap-3">
                                <a href="https://yazd.ac.ir/epay/confs" target="_blank" class="btn btn-success">جهت
                                    پرداخت کلید
                                    کنید.</a>
                                <a href="{{ asset('img/payment.jpg') }}" target="_blank" class="btn btn-info">راهنمای
                                    نحوه
                                    پرداخت.</a>
                            </div>
                            <p class="mt-3" style="font-size: 1.4rem">هزینه شرکت در آزمون ۳۵۰,۰۰۰ تومان</p>
                            <div style="display: flex;justify-content: center;margin-top: 1rem;">
                                <div id="box12" class="upload-area" style="justify-content: center">
                                    <div style="display: flex;justify-content: center;flex-direction: column">
                                        <div class="upload-icon"><i class="fa-solid fa-upload"></i></div>
                                        <p style="font-size: 0.8rem"> بارگذاری فیش واریز حق ثبت نام *</p>
                                    </div>
                                    <input type="file" name="fileInput12" id="fileInput12" class="file-input d-none"
                                        accept="image/*">
                                </div>
                            </div>
                            @error('fileInput12')
                                <small class="bg-danger text-muted mt-5" style="border-radius: 0.6rem;font-size: 0.8rem">خطا:
                                    {{ $message }}</small>
                            @enderror
                            <div style="display: flex;justify-content: center;">
                                <div style="display: flex;justify-content: center;width: 80%;">
                                    <div class="preview-container" id="preview12">
                                        <img class="preview-image" alt="Preview">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-2">
                                <!-- Button to open modal -->
                                @if(Auth::user()->name && Auth::user()->family)
                                <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                    data-bs-target="#infoModal">
                                    تایید اطلاعات و ثبت درخواست
                                </button>
                                @else
                                <p>لطفا اول تمام اطلاعات خود را تکمیل کنید  و بعد ثبت نام خود را ارسال کنید.</p>
                                @endif
<<<<<<< HEAD

=======
>>>>>>> a264daa137d68e64c84ac371fc42b29402179dfc
                                <!-- Modal -->
                                <div class="modal fade" id="infoModal" tabindex="-1">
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

                                                    @foreach ($edus as $edu)
                                                        <tr>
                                                            <th>مدرک</th>
                                                            <td>{{ $edu->degree_name }}</td>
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

                                                    @foreach ($works as $work)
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

                                                    @foreach ($skills as $skill)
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

                                                    @foreach ($inters as $inte)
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

                                                    @foreach ($achiev as $ach)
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

                                                <div class="form-check text-start mt-3">
                                                    <input class="form-check-input" type="checkbox" id="confirmCheck">
                                                    <label class="form-check-label" for="confirmCheck">
                                                        کلیه اطلاعات وارد شده صحیح و مورد تایید اینجانب
                                                        {{ $user->name . ' ' . $user->family }} است.
                                                    </label>
                                                </div>

                                            </div>

                                            <div class="modal-footer">
                                                <button type="submit" id="confirmBtn" class="btn btn-success" disabled>
                                                    تأیید و ارسال مدارک به کارشناس
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </form>

                    </div>

                    <div style="display: flex;justify-content: center ; align-items: center">
                        <div class="mt-2 bg-warning text-dark p-1 style-payan">
                            <p class="p-0 m-0" style="padding-top: 1rem"><span class="text-danger"
                                    style="font-size: 1.4rem">توجه:</span>شروع فرآیند شرکت در آزمون منوط به تایید اطلاعات و
                                ثبت در
                                خواست است تا اطلاعات شما برای بررسی به کارشناس آزمون ارسال شود.
                            </p>
                            <p class="p-0 m-0"> توجه داشته باشید که پس از این مرحله،اطلاعات قابل ویرایش نخواهند بود.</p>
                        </div>
                    </div>

            </div>
        </div>
        <button class="btn1
        @if (session('currentStep') == 1) d-none @endif" id="prev" disabled><i
                class="fa fa-arrow-right"></i></button>
        <button class="btn1
        @if (session('currentStep') == 1) d-none @endif" id="next"><i
                class="fa fa-arrow-left"></i></button>
        @endif
        </div>















        <script>
            document.getElementById('confirmCheck').addEventListener('change', function() {
                document.getElementById('confirmBtn').disabled = !this.checked;
            });
        </script>

    </main>
@endsection
@section('script')
    <script>
        $(document).ready(function() {

            // تابع لود شهرها
            function loadCities(provinceId, selectedCity = null) {
                if (provinceId) {
                    $.ajax({
                        url: '/get-cities/' + provinceId,
                        type: 'GET',
                        success: function(response) {
                            let citySelect = $('#city');
                            citySelect.empty();
                            citySelect.append('<option value="">شهر محل تولد</option>');

                            $.each(response, function(index, city) {
                                citySelect.append(
                                    '<option value="' + city.id + '" ' +
                                    (selectedCity == city.id ? 'selected' : '') +
                                    '>' + city.title + '</option>'
                                );
                            });
                        }
                    });
                }
            }

            // تغییر استان → شهرها لود شوند
            $('#province').on('change', function() {
                let provinceId = $(this).val();
                loadCities(provinceId);
            });

            // ⭐⭐ هنگام لود صفحه → شهر انتخاب‌شده کاربر نمایش داده شود
            let oldProvince = "{{ Auth::user()->place_birth }}"; // استان انتخاب‌شده کاربر
            let oldCity = "{{ Auth::user()->aderess_birt_2 }}"; // شهر انتخاب‌شده کاربر

            if (oldProvince) {
                loadCities(oldProvince, oldCity);
            }

        });
    </script>

    <script>
        $(document).ready(function() {

            // تابع لود شهرها
            function loadCities(provinceId, selectedCity = null) {
                if (provinceId) {
                    $.ajax({
                        url: '/get-cities1/' + provinceId,
                        type: 'GET',
                        success: function(response) {
                            let citySelect = $('#city22');
                            citySelect.empty();
                            citySelect.append('<option value="">شهر محل سکونت</option>');

                            $.each(response, function(index, city) {
                                citySelect.append(
                                    '<option value="' + city.id + '" ' +
                                    (selectedCity == city.id ? 'selected' : '') +
                                    '>' + city.title + '</option>'
                                );
                            });
                        }
                    });
                }
            }

            // تغییر استان → شهرها لود شوند
            $('#province1').on('change', function() {
                let provinceId = $(this).val();
                loadCities(provinceId);
            });

            // ⭐⭐ هنگام لود صفحه → شهر انتخاب‌شده کاربر نمایش داده شود
            let oldProvince = "{{ Auth::user()->city }}"; // استان انتخاب‌شده کاربر
            let oldCity = "{{ Auth::user()->city2 }}"; // شهر انتخاب‌شده کاربر

            if (oldProvince) {
                loadCities(oldProvince, oldCity);
            }

        });
    </script>


    <script>
        $('#datepicker').persianDatepicker({
            format: 'YYYY/MM/DD',
            initialValue: false,
            initialValueType: 'persian',
            observer: true,
            autoClose: true,
            onSelect: function() {

                let date = $('#datepicker').val(); // خروجی: ۱۴۰۰/۰۵/۰۵

                // تبدیل به عدد انگلیسی
                date = toEnglishDigits(date);

                let parts = date.split('/'); // حالا می‌شود: ["1400","05","05"]

                if (parts.length === 3) {
                    let birthYear = parseInt(parts[0]); // حالا درست 1400 می‌شود
                    let currentYear = new persianDate().year();

                    let age = currentYear - birthYear;

                    $('#age-text').text('شما ' + age + ' سال دارید.');

                    if (age > 38) {
                        $('#age-error').text(
                                'با توجه به شرایط اعلام شده در دفترچه آزمون شما مجاز به شرکت در آزمون نیستید.')
                            .show();
                    } else {
                        $('#age-error').hide();
                    }
                }
            }
        });

        // تابع تبدیل اعداد فارسی به انگلیسی
        function toEnglishDigits(str) {
            return str.replace(/[۰-۹]/g, d => "0123456789" [d.charCodeAt(0) - 1776]);
        }
    </script>

    <script>
        $('#datepicker2').persianDatepicker({
            format: 'YYYY/MM/DD',
            initialValue: false,
            initialValueType: 'persian', // این خیلی مهمه!
            observer: true,
            autoClose: true
        });
    </script>
    <script>
        $('#datepicker3').persianDatepicker({
            format: 'YYYY/MM/DD',
            initialValue: false,
            initialValueType: 'persian', // این خیلی مهمه!
            observer: true,
            autoClose: true
        });
    </script>
    <script>
        $('#datepicker4').persianDatepicker({
            format: 'YYYY/MM/DD',
            initialValue: false,
            initialValueType: 'persian', // این خیلی مهمه!
            observer: true,
            autoClose: true
        });
    </script>

    <script src="script/script.js"></script>

    <script>
        let stepChek = {{ $step }}; // مقدار مرحله از سشن
        updateProgress(); // نمایش فرم مناسب هنگام لود

        function toggleMilitary() {
            const genderSelect = document.getElementById('gender');
            const militaryContainer = document.getElementById('military-container');
            const militaryImage = document.getElementById('box3');

            if (genderSelect.value === '2') { // زن انتخاب شده
                militaryContainer.style.display = 'none';
                militaryImage.style.display = 'none';
            } else {
                militaryContainer.style.display = 'block';
                militaryImage.style.display = 'block';
            }
        }
    </script>

    {{-- <script>
  // تابع اعتبارسنجی کدپستی ایران
  function isValidIranPostalCode(code) {
    if (typeof code !== "string") return false;
    code = code.trim();
    // بررسی ۱۰ رقمی بودن و جلوگیری از تکرار کامل
    const regex = /^(?!([0-9])\1{9})\d{10}$/;
    return regex.test(code);
  }

  const postInput = document.getElementById("code_post");
  const errorPost = document.getElementById("errorPost");
  const form = document.getElementById("postForm");

  // اعتبارسنجی لحظه‌ای
  postInput.addEventListener("input", function () {
    const ok = isValidIranPostalCode(this.value);
    if (this.value.length < 10) {
    errorPost.classList.remove("d-none");
    this.style.border = "1px solid red";
    } else if (this.value.length === 10) {
      if (ok) {
        errorPost.classList.add("d-none");
        this.style.border = "1px solid green";
      } else {
        errorPost.classList.remove("d-none");
        this.style.border = "1px solid red";
      }
    } else {
      errorPost.classList.remove("d-none");
      this.style.border = "1px solid red";
    }
  });

  // جلوگیری از submit اگر کدپستی معتبر نباشد
  form.addEventListener("submit", function (e) {
    const ok = isValidIranPostalCode(postInput.value);
    if (!ok) {
      e.preventDefault(); // جلوگیری از ارسال فرم
      errorPost.classList.remove("d-none"); // نمایش خطا
      postInput.style.border = "1px solid red";
    }
  });
</script> --}}
    <script src="{{ asset('script/script-dyin.js') }}"></script>

    <script>
        // تابع برای اجازه فقط اعداد
        function allowOnlyNumbers(event) {
            let input = event.target;
            // حذف همه کاراکترهای غیر عددی
            input.value = input.value.replace(/\D/g, '');
        }

        // اعمال روی سه input
        document.getElementById('people').addEventListener('input', allowOnlyNumbers);
        document.getElementById('code_post').addEventListener('input', allowOnlyNumbers);
        // شماره موبایل readonly است، نیازی به محدود کردن کاراکتر ندارد
    </script>
@endsection

@section('title')
    آزمون استخدامی
@endsection

@section('onvan')
    ثبت نام در آزمون استخدامی شرکت فولاد آلیاژی ایران
@endsection
