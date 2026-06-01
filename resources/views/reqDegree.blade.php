@extends('layout.master')

@section('title')
 گزارش  داوطلب ها
@endsection
@section('onvan')
 گزارش  داوطلب ها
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
    <div class="row mb-2">
        <div class="table-responsive mt-4">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th>وضعیت </th>
                        <th>بیمه بوده ام</th>
                        <th>بیمه نبوده ام</th>
                        <th>پیمانی شرکت  های فولاد</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="text-center">
                        <td>تعداد داوطلب</td>
                        <td>{{$user_bemeh_1}}</td>
                        <td>{{$user_bemeh_2}}</td>
                        <td>{{$user_bemeh_3}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="row mb-2">
        <div class="table-responsive mt-4">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th>وضعیت </th>
                        <th>  زیر 30 سال</th>
                        <th>بالای 37 سال</th>
                        <th>ببین 30 تا 35 سال</th>
                        <th>ببین 30 تا 37 سال</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="text-center">
                        <td>تعداد داوطلب</td>
                        <td>{{$zer30}}</td>
                        <td>{{$up37}}</td>
                        <td>{{$bet3035}}</td>
                        <td>{{$bet3037}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row mb-2">
        <div class="table-responsive mt-4">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th>وضعیت </th>
                        <th>  پرداخت درست</th>
                        <th>پرداخت دو مرتبه</th>
                        <th>پرداخت سه مرتبه</th>
                        <th>پرداخت نکرده</th>
                        <th>پرداخت فیک</th>
                        <th>پرداخت با کدملی اشتباه</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="text-center">
                        <td>تعداد داوطلب</td>
                        <td>{{$pardakhtok}}</td>
                        <td>{{$pardakht2}}</td>
                        <td>{{$pardakht3}}</td>
                        <td>{{$pardakhtno}}</td>
                        <td>{{$nook}}</td>
                        <td>{{$noPay}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('script')

@endsection