@extends('layout.master')

@section('title')
    بررسی مدارک تحصیلی
@endsection

@section('onvan')
    بررسی مدارک تحصیلی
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
        <h3><i class="fa-solid fa-user"></i> بررسی مدارک تحصیلی</h3>
        <form>
            <div>
                <label>نام و نام خانوادگی </label>
                <input type="text" readonly value="{{ $user->name }} {{ $user->family }}">
            </div>

            <div>
                <label>کدملی</label>
                <input type="text" readonly value="{{ $user->code }}">
            </div>
        </form>

        <form action="/admin/check/one" method="POST">
    @csrf
    <div class="row justify-content-center align-items-center my-5">
        @foreach ($user?->edus as $index => $edu)
            <div class="col-6">
                <div class="mb-2">
                    <p class="stat-value">نام دانشگاه :<span>{{ $edu->name_school }}</span></p>
                    <p class="stat-value"> نام رشته :<span>{{ $edu->name_school }}</span></p>
                    <p class="stat-value"> نوع مدرک :<span>
                            @switch($edu->degree)
                                @case(1)
                                    سیکل
                                @break

                                @case(2)
                                    دیپلم
                                @break

                                @case(3)
                                    لیسانس
                                @break

                                @case(4)
                                    فوق لیسانس
                                @break

                                @case(5)
                                    دکترا
                                @break

                                @default
                                    ---
                            @endswitch
                        </span></p>
                    <p class="stat-value"> تاریخ فارغ التحصیلی :<span>{{ $edu->graduation_date }}</span></p>
                    
                    <!-- سلکت باکس برای سطح هر مدرک -->
                    <div class="mt-3">
                        <label for="level_{{ $index }}" class="form-label">سطح مدرک:</label>
                        <select name="edus[{{ $edu->id }}][level]" id="level_{{ $index }}" class="form-select">
                            <option value="" disabled {{ empty($edu->level) ? 'selected' : '' }}>سطح مدرک را انتخاب کنید</option>
                            <option value="1" {{ $edu->level == 1 ? 'selected' : '' }}>سطح 1</option>
                            <option value="2" {{ $edu->level == 2 ? 'selected' : '' }}>سطح 2</option>
                            <option value="3" {{ $edu->level == 3 ? 'selected' : '' }}>سطح 3</option>
                            <option value="4" {{ $edu->level == 4 ? 'selected' : '' }}>سطح 4</option>
                        </select>
                    </div>
                </div>
                <img src="{{ asset($edu->img) }}" class="degree-box" alt="">
            </div>
        @endforeach
    </div>

    <input type="hidden" name="id" value="{{ $user->id }}">
    
    <div class="col-12 d-flex justify-content-between mt-4">
        <button type="submit" class="btn btn-danger px-4" name="status" value="0">رد</button>
        <button type="submit" class="btn btn-success px-4" name="status" value="1">تایید</button>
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
