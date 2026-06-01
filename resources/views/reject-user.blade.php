@extends('layout.master')

@section('onvan')
داوطلبان رد شده      
@endsection

@section('title')
داوطلبان رد شده      
@endsection

@section('main')
    <div class="row g-3">
        <div class="col-lg-12 col-md-6 text-center">
            <div class="table-responsive mt-4 text-center p-0 m-0">
                <table class="table table-bordered text-center table-hover" id="table">
                    <thead class="table-dark text-center mt-3">
                      <tr class="text-center">
                        <th>ردیف</th>
                        <th>نام و نام خانوادگی</th>
                        <th>کدملی</th>
                        {{-- <th>علت رد شدن</th> --}}
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($users as $key=>$user)
                        <tr>
                          <td>{{$key + 1}}</td>
                          <td>{{$user->name}} {{$user->family}}</td>
                          <td>{{$user->code_id}}</td>
                              {{-- <td></td> --}}
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection