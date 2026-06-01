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
 <div class="card mt-4">
    <h5> باقی مانده : {{$count}}</h5>
    <!--<h3>id<i class="fa-solid fa-pen-to-square"></i>{{$user->id}}</h3>-->

    <div class="card-body">
      
        <img src="{{asset($user->img_id)}}" width="300px">
        <img src="{{asset($user->img_birth)}}" width="300px">
        <h5>سن کاربر: {{$userTest->age}}</h5>
        <h5> وضعیت پایان خدمت :
                        @switch($user->kedmat)
                            @case(1)
                                خدمت کرده
                            @break
                            @case(2)
                                معافیت ---
                                @switch($edu->degree)
                                    @case(1)
                                        خرید سربازی
                                    @break
    
                                    @case(2)
                                        پزشکی
                                    @break
    
                                    @case(3)
                                        نخبگان
                                    @break
    
                                    @case(4)
                                        موارد خاص
                                    @break
                                    @default
                                        ---
                                @endswitch
                            @break
                            @case(3)
                                سربازی نرفته
                            @break
                            @default
                                ---
                        @endswitch
        </h5>
        <img src="{{asset($user->img_kedmat)}}" width="300px">
        <form method="post" action="/admin/error/{{$user->id}}" >
            @CSRF
            <label>نام</label>
            <input name="name" value="{{$userTest->name}}">
            <label>فامیل</label>
            <input name="family" value="{{$userTest->family}}">
            <label>تولد</label>
            <input name="birth" value="{{$farsi_date}}">
            <button class="btn btn-info" type="submit">ذخیره </button>
        </form>
        <!--<a class="btn btn-danger" href='/admin/error'>بعدی</a>-->
    </div>
    <div class="w-100 mt-5 d-flex justify-content-between">
        <form action="/admin/error/accept" method="post">
            @csrf
                <button class="btn btn-success w-100 px-3" name="id" value="{{$user->id}}" >تایید</button>
        </form>
        <form action="/admin/error/reject" method="post">
            @csrf
                <button class="btn btn-danger w-100 px-3" name="id" value="{{$user->id}}" >رد</button>
        </form>
    </div>
 
</div>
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