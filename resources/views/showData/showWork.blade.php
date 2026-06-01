@extends('showData.layout.master')

@section('title')
سوابق کاری داوطلب
@endsection

@section('onvan')
اطلاعات سوابق شغلی
@endsection

@section('head')
<style>
    @font-face {
      font-family: dana;
      src: url({{asset('fonts/Dana-Black.woff')}});
    }
  body {
    font-family: dana;
    direction: rtl;
    text-align: right;
  }
  table {
    direction: rtl;
    text-align: right;
  }
  .degree-box{
    margin-top: 1rem;
    width: 100%;
    height: auto;
    border-radius: 4px;
    object-fit: cover;
}
</style>
@endsection

    @section('main')
    <div class="text-center">
      <p style="font-size: 1.1rem">مرحله{{ $step }} از 9</p>
    </div>
           <div class="card" style="border-radius: 0.5rem">
      <div class="card-body text-center">
        <p class="p-0 m-0">بررسی مدارک <span>{{ $user->name_gender }} </span>
          <span class="text-primary">{{ $user->name }} {{ $user->family }} </span> فرزند :  
          <span class="text-primary">{{$user->name_fa}}</span> به کدملی : 
          <span class="text-primary">{{ $user->code_id }} </span>  متولد شهرستان :  
          <span class="text-primary"> {{ $city_birth->title }} </span> شماره تماس : 
          <span class="text-primary">{{$user->phone}}</span></p>
      </div>
    </div>

    <h3 class="text-center my-5 bg-info py-2" style="font-family: dana">مشخصات  سوابق کاری فرد </h3>

      {{-- <div class="stat-card">
        <div class="row justify-content-center align-items-center">
          <div class="text-center">
            <p class="stat-value">مقطع انتخاب آزمون  :<span>{{ $type_azmon->text }} </span></p>
            <p class="stat-value"> رشته انتخاب آزمون :<span>{{ $type_azmon->major }} </span></p>
            <p class="stat-value"> اخرین مقطع تحصیلی فرد  :<span> {{ $user->edu_text }} </span></p>
          </div>
        </div>
      </div> --}}

    @foreach($works as $work)
    <div class="stat-card">
      <div class="row justify-content-center align-items-center">
        <div class="col-6">
          <img src="{{ asset($work->img) }}" class="degree-box" alt="">
        </div>
        <div class="col-6">
          <p class="stat-value">  شغل :<span>{{ $work->name_job }} </span></p>
          <p class="stat-value"> نام محل کار :<span>{{ $work->name_compony }} </span></p>
          <p class="stat-value"> مسئولیت  :<span> {{ $work->responsibility }} </span></p>
          <p class="stat-value"> توضیحات  :<span> {{ $work->tasks }} </span></p>
          <p class="stat-value"> وضعیت بیمه  :<span> {{ $work->text_bemeh }} </span></p>
          <p class="stat-value"> تاریخ  شروع بیمه  :<span> {{ $work->date_stsart }} </span></p>
          <p class="stat-value"> تاریخ  پایان بیمه  :<span> {{ $work->date_end }} </span></p>
          <p class="stat-value"> مدت بیمه: {{ $work->diff_text }}</p>
          <p class="stat-value">  سن: {{ $age }}</p>
          
        </div>
      </div>
    </div>
    @endforeach

      <div class="btn-group">
        <a href="/admin/user/check/{{ $user->id }}/{{ $step }}/yes" class="btn btn-success px-4">تأیید</a>
      </div>

      <form action="/admin/user/check/{{ $user->id }}/{{ $step }}/no" method="GET">
        
        <textarea name="cheack_status" style="height: 200px;resize: none" class="form-control mt-4 mb-2" id="" placeholder="دلیل رد مدرک توضیح داده شود. مثال: داوطلب معدل خود را بیشتر از مقدار ذکر شده در مدرک ثبت کرده است."></textarea>
        <div class="btn-group">
          <button class="btn btn-danger">رد</button>
        </div>
      </form>

    @endsection
