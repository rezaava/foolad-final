@extends('layout.master')

@section('title')
    بررسی مدارک بیمه
@endsection

@section('onvan')
    بررسی مدارک بیمه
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

        form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: var(--word);
        }

        input[type="text"],
        select {
            width: 100%;
            height: 45px;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid var(--border-accent);
            font-size: 0.9rem;
            box-sizing: border-box;
            background-color: #f5f5f5;
            color: #555;
        }

        input[readonly] {
            background-color: #e0e0e0;
            cursor: not-allowed;
        }

        .button-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
            justify-content: center;
        }

        .button-group a {
            flex: 1 1 calc(16.66% - 10px);
            padding: 12px;
            background-color: var(--btn);
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
            text-align: center;
            white-space: nowrap;
        }

        .button-group .btn.show {
            background-color: var(--accent-green) !important;
        }


        /* .btn:hover {
                background-color: var(--hover);
                color: #fff;
            } */

        .tables-container {
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .tables-container h4 {
            margin-bottom: 10px;
            color: var(--text-main);
        }

        .table-wrapper {
            overflow-x: auto;
            margin-top: 1.1rem;
            border-radius: 1rem;
            box-shadow: rgba(0, 0, 0, 0.35) 1.95px 1.95px 2.6px;
        }

        table {
            width: 100%;
            min-width: 500px;
            border-collapse: collapse;
        }

        td {
            font-size: 0.85rem;
        }

        th,
        td {
            text-align: center;
            padding: 10px;
            border-bottom: 1px solid #ccc;
            color: var(--text-main);
        }

        th {
            background-color: var(--accent-green);
            color: #fff;
            font-size: 1rem;
            font-family: pinar
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* مخفی بودن جدول‌ها پیش‌فرض */
        #div-edu,
        #div-work,
        #div-skill,
        #div-achev,
        #div-physical,
        #div-inter {
            display: none;
        }

        form .address-field {
            grid-column: span 2;
            /* در صفحه‌های بزرگ، این فیلد دو ستون جا می‌گیرد */
        }

        .degree-box {
            margin-top: 1rem;
            width: 100%;
            height: auto;
            border-radius: 4px;
            object-fit: cover;
        }

        /* --- ریسپانسیو --- */
        @media (max-width: 700px) {
            .button-group a {
                flex: 1 1 48%;
                font-size: 13px;
                padding: 10px;
            }

            form .address-field {
                grid-column: span 1;
                /* در موبایل فقط یک ستون می‌شود (تمام عرض) */
            }
        }

        @media (max-width: 500px) {
            form {
                grid-template-columns: 1fr;
            }

            .button-group a {
                flex: 1 1 100%;
                font-size: 13px;
                padding: 10px;
            }

            .card {
                padding: 15px;
            }

            h3 {
                font-size: 1.1rem;
            }

            th,
            td {
                font-size: 0.85rem;
                padding: 8px;
            }
        }
    </style>
@endsection

@section('main')
    <div class="card">
        <h3><i class="fa-solid fa-user"></i> بررسی مدارک بیمه</h3>
        <h3><i class="fa-solid fa-user"></i>   تعداد باقی مانده : {{$count}}</h3>
        <form>
            <div>
                <label>نام و نام خانوادگی </label>
                <input type="text" readonly value="{{ $userTest->name }} {{ $user->family }}">
            </div>
            <div>
                <label>کدملی</label>
                <input type="text" readonly {{ $userTest->code }}>
            </div>
            <h5>سن کاربر : {{$userTest->age}}</h5>
            <h5>حداکثر سن براساس بیمه : {{$userTest->max_age}}</h5>
        </form>

        <div class="row justify-content-center align-items-center my-5">
            @foreach ($user->works as $work)
                <div class="col-6">
                    <div class="mb-3">
                        <p class="stat-value"> شغل :<span>{{ $work->name_job }}</span></p>
                        <p class="stat-value"> نام محل کار :<span> {{ $work->name_compony }}</span></p>
                        <p class="stat-value"> تاریخ شروع بیمه :<span> {{ $work->date_stsart }}</span></p>
                        <p class="stat-value"> تاریخ پایان بیمه :<span> {{ $work->date_end }}</span></p>
                    </div>
                    <img src="{{ asset($work->img) }}" class="degree-box" alt="">
                </div>
            @endforeach
        </div>

        <form action="/admin/check/two" method="POST">
            @csrf
            <div class="w-100 d-flex justify-content-between align-items-center my-4">
                <button class="btn btn-danger px-4" name="status" value="0" >رد</button>
                <button class="btn btn-success px-4" name="status" value="1" >تایید</button>
            </div>
        </form>

    </div>



    <script>
        document.getElementById('confirmCheck').addEventListener('change', function() {
            document.getElementById('confirmBtn').disabled = !this.checked;
        });
    </script>
@endsection

@section('script')
    <script src="{{ asset('script/script-table.js') }}"></script>
@endsection
