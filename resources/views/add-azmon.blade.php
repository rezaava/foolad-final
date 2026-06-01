@extends('layout.master')

@section('title')
اضافه کردن آزمون 
@endsection
@section('onvan')
اضافه کردن آزمون استخدامی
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

    .form-control {
        margin-top: 0.5rem;
    }

    .form-select {
        margin-top: 0.5rem;
    }

    .checkbox-style {
        display: flex;
        align-items: center;
    }

    p {
        padding: 0;
        margin: 0;
    }

    .style-input {
        width: 20%;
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
<div class="card">
    <h3><i class="fa-solid fa-pencil"></i>ساخت آزمون جدید</h3>

    <div class="d-flex justify-content-center">
        <div style="width:70%; max-width:600px;">
            <form action="/admin/newazmon/add" method="POST" class="mt-3">
                @csrf
                @if($editAzmon)
                <input type="text" class="d-none" name="azmon_id" value="{{ $editAzmon->id }}">
                @endif
                <div>
                    <label class="h6">عنوان آزمون</label>
                    @if($editAzmon)
                        <input class="form-control" name="onvan_azmon" value="{{ $editAzmon->onvan_azmon }}">
                    @else
                        <input class="form-control" name="onvan_azmon" >
                    @endif
                    @error('onvan_azmon')
                        <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror
                </div>

                <div>
                    <label class="mt-3 h5">توضیحات</label>
                    @if($editAzmon)
                    <textarea class="form-control" name="description">{{$editAzmon->description}}</textarea>
                    @else
                    <textarea class="form-control" name="description"></textarea>
                    @endif
                    @error('description')
                        <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror
                </div>

                <div class="mt-3"> 
                    <label class="h6"> تعداد سئوال</label>
                    @if($editAzmon)
                    <input class="form-control" name="tedad_soal" value="{{ $editAzmon->tedad_soal }}">
                    @else
                    <input class="form-control" name="tedad_soal">
                    @endif
                    @error('tedad_soal')
                        <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror
                </div>

                <div class="d-flex justify-content-start align-items-center mt-3">
                    <div style="width: 45%">
                        <label>نوع آزمون</label>
                        <select class="form-select" name="no_azmon">
                            <option selected>لطفا نوع آزمون را انتخاب کنید</option>
                            <option value="1" @if($editAzmon && $editAzmon->no_azmon == 1) selected @else '' @endif>آزمون تخصصی</option>
                            <option value="2" @if($editAzmon && $editAzmon->no_azmon == 2) selected @else '' @endif>اطلاعات عمومی</option>
                            <option value="3" @if($editAzmon && $editAzmon->no_azmon == 3) selected @else '' @endif>زبان انگلیسی</option>
                            <option value="4" @if($editAzmon && $editAzmon->no_azmon == 4) selected @else '' @endif>احکام و معارف اسلامی</option>
                            <option value="5" @if($editAzmon && $editAzmon->no_azmon == 5) selected @else '' @endif>هوش و استعداد</option>
                            <option value="6" @if($editAzmon && $editAzmon->no_azmon == 6) selected @else '' @endif>ادبیات فارسی</option>
                        </select>
                        @error('no_azmon')
                        <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                        @enderror
                    </div>
                    <div style="width: 45%">
                        <label>نوع سئوال ها</label>
                        <select class="form-select" name="no_soal">
                            <option selected>لطفا نوع سئوال را انتخاب کنید</option>
                            <option value="1" @if($editAzmon && $editAzmon->no_soal == 1) selected @else '' @endif>تستی</option>
                            <option value="2" @if($editAzmon && $editAzmon->no_soal == 2) selected @else '' @endif>تک کلمه ای</option>
                            <option value="3" @if($editAzmon && $editAzmon->no_soal == 3) selected @else '' @endif>تستی و تک کلمه ای</option>
                        </select>
                        @error('no_soal')
                        <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                        @enderror
                    </div>
                </div>

                <div class="w-50 mt-3">
                    <label class="h6">سطح سئوال ها</label>
                    <div class="d-flex justify-content-between align-items-center mt-3 mb-4">
                        <div class="checkbox-style">
                            <p>آسان</p>
                            @if($editAzmon)
                            <input type="checkbox" value="1" name="sath_azmon_1" @if($editAzmon && $editAzmon->sath_soal == 1) checked @else '' @endif>
                            @else
                            <input type="checkbox" value="1" name="sath_azmon_1">
                            @endif
                            @error('sath_azmon_1')
                            <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                            @enderror
                        </div>
                        <div class="checkbox-style" >
                            <p>متوسط</p>
                            @if($editAzmon)
                            <input type="checkbox" value="2" name="sath_azmon_2" @if($editAzmon && $editAzmon->sath_soal_2 == 2) checked @else '' @endif>
                            @else
                            <input type="checkbox" value="2" name="sath_azmon_2">
                            @endif
                            @error('sath_azmon_2')
                            <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                            @enderror
                        </div>
                        <div class="checkbox-style">
                            <p>سخت</p>
                            @if($editAzmon)
                            <input type="checkbox" value="3" name="sath_azmon_3" @if($editAzmon && $editAzmon->sath_soal_3 == 3) checked @else '' @endif>
                            @else
                            <input type="checkbox" value="3" name="sath_azmon_3">
                            @endif
                            @error('sath_azmon_3')
                            <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                            @enderror
                        </div>
                        <div class="checkbox-style">
                            <p>خیلی سخت</p>
                            @if($editAzmon)
                            <input type="checkbox" value="4" name="sath_azmon_4" @if($editAzmon && $editAzmon->sath_soal_4 == 4) checked @else '' @endif>
                            @else
                            <input type="checkbox" value="4" name="sath_azmon_4" >
                            @endif
                            @error('sath_azmon_4')
                            <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                <label>زمان برگزاری آزمون:</label>
                <div class="d-flex gap-2">
                    @if($editAzmon)
                    <input name="min" class="form-control style-input" type="text" placeholder="دقیقه" value="{{ $editAzmon->minute }}">
                    @else
                    <input name="min" class="form-control style-input" type="text" placeholder="دقیقه">
                    @endif

                    @error('min')
                    <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror

                    @if($editAzmon)
                    <input name="hor" class="form-control style-input" type="text" placeholder="ساعت" value="{{ $editAzmon->clock }}">
                    @else
                    <input name="hor" class="form-control style-input" type="text" placeholder="ساعت">
                    @endif

                    @error('hor')
                    <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror

                    @if($editAzmon)
                    <select name="day" class="form-select" style="width: 20%">
                        <option value="{{$editAzmon->day}}">{{$editAzmon->day}}</option>
                    </select>
                    @else
                    <select name="day" class="form-select" style="width: 20%">
                        <option selected>روز</option>
                        @for($i = 1; $i <= 31; $i++)
                            <option>{{ $i }}</option>
                        @endfor
                    </select>
                    @endif

                    @error('day')
                    <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror

                    <select name="mon" class="form-select" style="width: 20%">
                        <option selected>ماه</option>
                        <option value="1" @if($editAzmon && $editAzmon->month == 1) selected @else '' @endif>فروردین</option>
                        <option value="2" @if($editAzmon && $editAzmon->month == 2) selected @else '' @endif>اردیبهشت</option>
                        <option value="3" @if($editAzmon && $editAzmon->month == 3) selected @else '' @endif>خرداد</option>
                        <option value="4" @if($editAzmon && $editAzmon->month == 4) selected @else '' @endif>تیر</option>
                        <option value="5" @if($editAzmon && $editAzmon->month == 5) selected @else '' @endif>مرداد</option>
                        <option value="6" @if($editAzmon && $editAzmon->month == 6) selected @else '' @endif>شهریور</option>
                        <option value="7" @if($editAzmon && $editAzmon->month == 7) selected @else '' @endif>مهر</option>
                        <option value="8" @if($editAzmon && $editAzmon->month == 8) selected @else '' @endif>آبان</option>
                        <option value="9" @if($editAzmon && $editAzmon->month == 9) selected @else '' @endif>آذر</option>
                        <option value="10" @if($editAzmon && $editAzmon->month == 10) selected @else '' @endif>دی</option>
                        <option value="11" @if($editAzmon && $editAzmon->month == 11) selected @else '' @endif>بهمن</option>
                        <option value="12" @if($editAzmon && $editAzmon->month == 12) selected @else '' @endif>اسفند</option>
                    </select>

                    @error('mon')
                    <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror

                    @if($editAzmon)
                    <input name="year" class="form-control style-input" type="text" placeholder="سال" value="{{ $editAzmon->year }}">
                    @else
                    <input name="year" class="form-control style-input" type="text" placeholder="سال">
                    @endif

                    @error('year')
                    <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror
                </div>

                <div class="d-flex justify-content-start align-items-center mt-3 mb-4">
                    <div style="width: 45%">
                        <label>زمان پاسخ به سئوال ها (ثانیه)</label>
                        @if($editAzmon)
                        <input name="time_soal" class="form-control" type="text" placeholder="به ثانیه" value="{{ $editAzmon->time_soal }}">
                        @else
                        <input name="time_soal" class="form-control" type="text" placeholder="به ثانیه">
                        @endif

                        @error('time_soal')
                    <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror
                    </div>
                    <div style="width: 45%">
                        <label>زمان تاخیر مجاز (دقیقه)</label>
                        @if($editAzmon)
                        <input name="time_delay" class="form-control" type="text" placeholder="به دقیقه" value="{{ $editAzmon->time_delay }}">
                        @else
                        <input name="time_delay" class="form-control" type="text" placeholder="به دقیقه">
                        @endif

                        @error('time_delay')
                            <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                        @enderror
                    </div>
                    <div style="width: 45%"> 
                        <label>زمان آزمون</label>
                        @if($editAzmon)
                        <input class="form-control" name="time_azmon" type="text" placeholder="زمان آزمون" value="{{ $editAzmon->time_azmon }}">
                        @else
                        <input class="form-control" name="time_azmon" type="text" placeholder="زمان آزمون">
                        @endif

                        @error('time_azmon')
                            <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                        @enderror
                    </div>
                </div>

                <div>
                    <label>شیوه نمره دهی</label>
                    <select class="form-select">
                        <option value=""></option>
                    </select>
                </div>
                @if($editAzmon)
                <div class="text-center mt-4">
                    <button class="btn btn-primary text-light w-50">ویرایش آزمون </button>
                </div>
                @else
                <div class="text-center mt-4">
                    <button class="btn btn-primary text-light w-50">ساخت آزمون </button>
                </div>
                @endif
            </form>
        </div>
    </div>

@endsection