@extends('layout.master')

@section('title')
شروع آزمون 
@endsection
@section('onvan')
شروع آزمون استخدامی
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
        font-size: 1.5rem;
    }
    .time-text{
        padding: 0.4rem;
        font-size: 0.8rem ; 
        font-family: pinar ; 
        border-radius: 0.4rem ; 
        width: 25%;
        box-shadow: rgba(0, 0, 0, 0.459) 0px 2px 4px;
    }
    

    @media (max-width: 500px) {

        .card {
            padding: 15px;
        }

        h3 {
            font-size: 1rem;
        }
        .time-text{
            font-size: 0.7rem ; 
            font-family: pinar ; 
            border-radius: 0.6rem ; 
            width: 55%
        }
    }
</style>
@endsection

@section('main')
<div class="card">
    <div class="d-flex justify-content-end align-items-center">
        <p class="text-center m-0 mb-3 bg-warning mt-1 d-flex justify-content-center align-items-center time-text">زمان باقی مانده آزمون  <span id="time-azmon" class="mx-2">00:10:00</span> </p>
    </div>
    <div class="d-flex justify-content-between align-items-center">
        <h3><i class="fa-solid fa-edit" style="font-size: 1.8rem"></i>{{ $soal->onvan_soal }}</h3>
        <div class="text-center">
            <p>شماره سئوال : 1</p>
            <p id="time-soal" style="font-family: pinar">00:00</p>
        </div>
    </div>

    <form action="/azmon/start/submit" id="form-soal" method="POST">
        @csrf
        <div class="mx-3" id="options-container">
            <p>1- <span>{{ $soal->javab_darest }} <input type="radio" value="1" name="question"></span></p>
            <p>2- <span>{{ $soal->javab_ghalt_one }} <input type="radio" value="2" name="question"></span></p>
            <p>3- <span>{{ $soal->javab_ghalt_two }} <input type="radio" value="3" name="question"></span></p>
            <p>4-  <span>{{ $soal->javab_ghalt_three }} <input type="radio" value="4" name="question"></span></p>
            <input type="text" name="soal_id" class="d-none" value="{{ $soal->id }}">
            <input type="text" name="azmon_id" class="d-none" value="{{ $azmon_id }}">
            <input type="text" name="type" class="d-none" value="1" id="time">
        </div>

        <div class="text-center">
            <button class="btn btn-success">ثبت جواب</button>
        </div>
    </form>

</div>
@endsection

@section('script')
<script>

    window.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('options-container');

    // گرفتن همه گزینه‌ها به‌صورت کامل
    const options = Array.from(container.querySelectorAll('p'));

    // تابع رندوم‌سازی
    function shuffle(array) {
      for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
      }
      return array;
    }

    const randomized = shuffle(options);

    // پاک کردن و دوباره چیدن گزینه‌ها
    randomized.forEach((opt, index) => {
      // به‌روزرسانی شماره گزینه (1-، 2-، ...)
      const label = opt.querySelector('span');
      if (label) {
        opt.childNodes[0].textContent = `${index + 1}- `;
      }
      container.appendChild(opt);
    });
  });

    let timeAzmon = document.querySelector('#time-soal');
    let form = document.querySelector('#form-soal')
     let time =  {{ $soal->time_soal }};
     let statusTime = document.querySelector('#time')
    
    let timer = setInterval(function(){

        time--
    
        timeAzmon.textContent = `00:${time.toString().padStart(2, '0')}`;
    
        if(time === 0){
            statusTime.value = '2'
            clearInterval(timer)
            timeAzmon.textContent = "زمان تمام شد!";
            form.submit();
        }
    } , 1000)
</script>
@endsection