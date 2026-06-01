@extends('showData.layout.master')

@section('title')
سوابق  داوطلب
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
      <p style="font-size: 1.1rem">مرحله 1 از 9</p>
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

    
      <h3 class="text-center my-5 bg-info py-2" style="font-family: dana">مشخصات فردی </h3>

      <div class="stat-card">
        <div class="row justify-content-center align-items-center">
          <div class="col-6">
            <p class="stat-value">کدملی : <span>{{$user->code_id}}</span></p>
            <p class="stat-value">تاریخ تولد : <span>{{$user->farsi_date}}</span></p>
            <p class="stat-value"> سن فرد : <span>{{$age}}</span></p>
            <p class="stat-value"> استان محل سکونت : <span>{{$city->title}}</span></p>
            <p class="stat-value"> شهر محل سکونت : <span>{{$city_2->title}}</span></p>
            <p class="stat-value">  ادرس محل سکونت : <span style="font-size: 1.1rem">{{$user->address}}</span></p>
            <p class="stat-value">  کدپستی   : <span>{{$user->code_post}}</span></p>
          </div>  
          <div class="col-6">
            <p class="stat-value">استان محل تولد : <span>{{$city_birth->title}}</span></p>
            <p class="stat-value">شهر محل تولد : <span>{{$city_birth_2->title}}</span></p>
            <p class="stat-value">افراد تحت پوشش : <span>{{$user->sponsored_persons}}</span></p>
            <p class="stat-value">  دین : <span>{{$user->text_diyn}}</span></p>
            <p class="stat-value">مذهب   : <span>{{$user->text_diyn2}}</span></p>
            <p class="stat-value">وضعیت ازدواج   : <span>{{$user->text_marital}}</span></p>
          </div>
        </div>
      </div>
      <div class="btn-group">
        <a href="/admin/user/check/{{ $user->id }}/1/yes" class="btn btn-success px-4">تأیید</a>
      </div>

      <form action="/admin/user/check/{{ $user->id }}/1/no" method="GET">
        @csrf
        <textarea name="cheack_status" style="height: 200px;resize: none" class="form-control mt-4 mb-2" id="" placeholder="دلیل رد مدرک توضیح داده شود. مثال: داوطلب معدل خود را بیشتر از مقدار ذکر شده در مدرک ثبت کرده است."></textarea>
        <div class="btn-group">
          <button class="btn btn-danger">رد</button>
        </div>
      </form>

    @endsection
