@extends('layout.master')

@section('title')
مشاهده آزمون ها 
@endsection
@section('onvan')
مشاهده آزمون ها 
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
    .azmon-status-1{
        background-color: #2F92E0;
        border-radius: 0.6rem;
        width: 90%;
        padding: 0.6rem 0;
        color: #fff;
        box-shadow: rgba(0, 0, 0, 0.500) 2.4px 2.4px 3.2px;
    }
    .azmon-status-2{
        background-color: #00b23e;
        border-radius: 0.6rem;
        width: 80%;
        padding: 0.6rem 0;
        color: #fff;
        box-shadow: rgba(0, 0, 0, 0.500) 2.4px 2.4px 3.2px;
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
<div class="row m-0">
    <div class="d-flex justify-content-end mb-2 m-0">
        <a href="/admin/newazmon" class="btn btn-success">ساخت آزمون جدید</a>
    </div>
</div>
<div class="row">
    @foreach ($azmons as $azmon )

        <div class="col-12 col-sm-6 col-md-6 col-lg-4 mt-2">
            <div class="card h-100 mb-3">
                <h3 style="font-size: 1.4rem;"><i class="fa-solid fa-pen-to-square"></i>نوع آزمون : {{$azmon->text_azmon}}</h3>
            
                <div class="card-body">
                    <p style="font-size:1rem "><span class="mx-2" ><i class="fa-solid fa-location-dot"></i></span>عنوان آزمون   : {{ $azmon->onvan_azmon }} </p>
                    <p style="font-size:1rem "><span class="mx-2" ><i class="fa-solid fa-location-dot"></i></span>تعداد سوال ها : {{ $azmon->tedad_soal }} سئوال</p>
                    <p style="font-size:1rem "><span class="mx-2"><i class="fa-solid fa-location-dot"></i></span>نوع سوال ها :   {{$azmon->text_soal}}</p>
                    <p style="font-size:1rem"><span class="mx-2"><i class="fa-solid fa-location-dot"></i></span>مدت آزمون : {{ $azmon->time_azmon }} دقیقه</p>
                    <p style="font-size:1rem"><span class="mx-2"><i class="fa-solid fa-location-dot"></i></span>تاریخ برگزاری : {{$azmon->year}}/{{$azmon->month}}/{{$azmon->day}}</p>
                    <p style="font-size:1rem"><span class="mx-2"><i class="fa-solid fa-location-dot"></i></span>ساعت برگزاری : {{ $azmon->clock }}:{{$azmon->minute}}</p>
                    <p style="font-size:1rem"><span class="mx-2"><i class="fa-solid fa-location-dot"></i></span>توضیحات مدیر : {{$azmon->description}}</p>
                    <p style="font-size:1rem" class="azmon-status-1"><span class="mx-2"><i class="fa-solid fa-location-dot"></i></span>وضعیت آزمون :  {{$azmon->text_status}}</p>
                </div>
                @if($azmon->status == 0 )
                    <div class="text-center d-flex gap-3 justify-content-center align-items-center">
                        <a href="/admin/newazmon/edit/{{ $azmon->id }}" class="btn btn-success">ویرایش</a>
                        <a href="/admin/newazmon/delete/{{ $azmon->id }}" class="btn btn-danger">حذف</a>
                    </div>
                    <a href="/admin/azmon/addsoal/{{ $azmon->id }}" class="btn btn-primary mt-2">اضافه کردن سئوال</a>
                    <a href="/admin/azmon/active/{{ $azmon->id }}" class="btn btn-warning mt-2">فعال کردن آزمون</a>
                @elseif($azmon->status == 1)
                    @if($azmon->azmon_status == 1 )
                        <a href="/admin/azmon/unactive/{{ $azmon->id }}" class="btn btn-danger mt-2">غیر فعال کردن آزمون</a>
                    @elseif($azmon->azmon_status == 2)
                        <span  class="btn btn-success">آزمون در حال برگزاری میباشد </span>
                    @else
                        <a href="" class="btn btn-success">مشاهده نتایج</a>
                    @endif
                @endif
            </div>
        </div>

    @endforeach

</div>
@endsection


@section('script')
@if (session('success'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-start',
            icon: 'success',
            title: '{{ session('success') }}',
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

@if (session('success1'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-start',
            icon: 'success',
            title: '{{ session('success1') }}',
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

@if (session('error'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-start',
            icon: 'error',
            title: '{{ session('error') }}',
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

@if (session('success2'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-start',
            icon: 'success',
            title: '{{ session('success2') }}',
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
@endsection