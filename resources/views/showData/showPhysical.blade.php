@extends('showData.layout.master')

@section('title')
 محدودیت های داوطلب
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

    <h3 class="text-center my-5 bg-info py-2" style="font-family: dana">مشخصات عکس های اپلود شده فرد </h3>

    <div class="stat-card">
        <div class="row justify-content-center align-items-center">
          <div class="col-6">
            <img src="{{ asset($user->img_user) }}" class="degree-box" alt="">
            <p class="p-0 m-0 mt-2 text-center" style="font-size: 1.2rem">عکس 3x4 فرد</p>
            <img src="{{ asset($user->img_id) }}" class="degree-box" alt="">
            <p class="p-0 m-0 mt-2 text-center" style="font-size: 1.2rem">عکس شناسنامه فرد</p>
          </div>
          <div class="col-6">
            <img src="{{ asset($user->img_birth) }}" class="degree-box" alt="">
            <p class="p-0 m-0 mt-2 text-center mb-3" style="font-size: 1.2rem">عکس کارت ملی فرد</p>
            <p class="p-0 m-0 mt-2 text-center" style="font-size: 1.2rem">نام و نام خانوادگی : <span>{{$user->name}} {{$user->family}}</span></p>
            <p class="p-0 m-0 mt-2 text-center" style="font-size: 1.2rem">نام   پدر : <span>{{$user->name_fa}}</span></p>
            <p class="p-0 m-0 mt-2 text-center" style="font-size: 1.2rem">کد ملی    : <span>{{$user->code_id}}</span></p>
            <p class="p-0 m-0 mt-2 text-center" style="font-size: 1.2rem">تاریخ تولد  : <span>{{$user->farsi_date}}</span></p>
          </div>
        </div>
      </div>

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
