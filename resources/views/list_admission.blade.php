@extends('layout.master')

@section('title')
 لیست پذیرش نهایی 
@endsection
@section('onvan')
 لیست پذیرش نهایی 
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

@endsection

@section('script')

@endsection