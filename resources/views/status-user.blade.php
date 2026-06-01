@extends('layout.master')

@section('title')
 کارت ورود به جلسه  شما
@endsection

@section('onvan')
 کارت ورود به جلسه  شما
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
            font-size: 1.3rem;
        }
        .text-status{
            font-size: 0.7rem;
            white-space: nowrap;
            width: 50%;
            border-radius: 1rem;
        }
        .card-title{
            font-size: 0.9rem !important;
            
        }
    }
</style>
@endsection

@section('main')
<div class="card">
    <h3><i class="fa-solid fa-hourglass-start"></i>    کارت ورود به جلسه  شما </h3>

    <div class="text-center mt-3">
        <a href="/img-test" class="btn btn-success w-100" target="_blank">دریافت کارت ورود به جلسه</a>
    </div>
</div>
@endsection
