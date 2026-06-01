@extends('layout.master')

@section('title')
آزمون استخدامی
@endsection
@section('onvan')
آزمون استخدامی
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
    .text-status{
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
@foreach($azmonha as $azmon)
<div class="card mt-4">
    <h3><i class="fa-solid fa-pen-to-square"></i>{{$azmon->onvan_azmon}}</h3>

    <div class="card-body">
        <p style="font-size:1rem "><span class="mx-2" ><i class="fa-solid fa-location-dot"></i></span>نوع آزمون : {{$azmon->text_no_azmon}}</p>
        <p style="font-size:1rem "><span class="mx-2" ><i class="fa-solid fa-location-dot"></i></span>نوع سوال : {{$azmon->text_no_soal}}</p>
        <p style="font-size:1rem "><span class="mx-2" ><i class="fa-solid fa-location-dot"></i></span> تعداد سوال : {{$azmon->tedad_soal}} سوال</p>
        <p style="font-size:1rem "><span class="mx-2"><i class="fa-solid fa-location-dot"></i></span>زمان آزمون : {{$azmon->time_azmon}} دقیقه</p>
        <p style="font-size:1rem"><span class="mx-2"><i class="fa-solid fa-location-dot"></i></span>تاریخ برگزاری : {{$azmon->year}}/{{$azmon->month}}/{{$azmon->day}}</p>
        <p style="font-size:1rem"><span class="mx-2"><i class="fa-solid fa-location-dot"></i></span>ساعت برگزاری : {{$azmon->clock}}:{{$azmon->minute}}</p>
        <p style="font-size:1rem"><span class="mx-2"><i class="fa-solid fa-location-dot"></i></span> توضیحات : {{$azmon->description}}</p>
    </div>

    @if($azmon->azmon_status == 1)
    <div class="text-center">
        <a  class="btn btn-warning w-50" disabled>   زمان آزمون فرا نرسیده است.</a>
    </div>
    @elseif($azmon->azmon_status == 2)
    <div class="text-center">
        <a href="/azmon/start/{{ $azmon->id }}" class="btn btn-success w-50">شروع آزمون</a>
    </div>
    @else
    <div class="text-center">
        <span  class="btn btn-danger w-50"> آزمون به پایان رسیده است</span>
    </div>
    @endif
</div>
@endforeach
@endsection

@section('script')
@if (session('message'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-start',
            icon: 'success',
            title: '{{ session('message') }}',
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