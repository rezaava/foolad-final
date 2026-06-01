@extends('showData.layout.master')

@section('title')
 تحصیلی  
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

    <h3 class="text-center my-5 bg-info py-2" style="font-family: dana">مشخصات تحصیلی و نوع آزمون انتخابی فرد </h3>

      <div class="stat-card">
        <div class="row justify-content-center align-items-center">
          <div class="text-center">
            <p class="stat-value">مقطع انتخاب آزمون  :<span>{{ $type_azmon->text  ?? '' }} </span></p>
            <p class="stat-value"> رشته انتخاب آزمون :<span>{{ $type_azmon->major ?? '' }} </span></p>
            <p class="stat-value"> اخرین مقطع تحصیلی فرد  :<span> {{ $user->edu_text ?? '' }} </span></p>
          </div>
        </div>
      </div>

    @foreach($edus as $edu)
    <div class="stat-card">
      <div class="row justify-content-center align-items-center">
        <div class="col-6">
          <img src="{{ asset($edu->img) }}" class="degree-box" alt="">
        </div>
        <div class="col-6">
          <p class="stat-value">نام موسسه :<span>{{ $edu->name_school }} </span></p>
          <p class="stat-value">مقطع تحصیلی :<span>{{ $edu->degree_name }} </span></p>
          <p class="stat-value"> رشته  :<span> {{ $edu->field_name }} </span></p>
          <p class="stat-value"> معدل  :<span> {{ $edu->score }} </span></p>
          <p class="stat-value"> تاریخ فارغ التحصیلی  :<span> {{ $edu->graduation_date }} </span></p>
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
