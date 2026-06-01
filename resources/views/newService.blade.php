@extends('layout.master')
@section('title')
    افزودن خدمات
@endsection

@section('head')
    <style>
        .label-style {
            font-size: 3.2rem;
            color: #fff;
        }

        .morab {
            width: 400px;
            height: 400px;
            border: 4px dashed #133e5f;
            border-radius: 1rem;
            font-size: 3.2rem;
        }

        .form-control {
            border-radius: 1rem;
            background-color: var(--main-bg);
            border: none;
            color: #fff;
            width: 400px;
        }

        .form-control::placeholder {
            color: #3f3f3f8f;
        }

        /* ✅ ریسپانسیو برای موبایل و تبلت */
        @media (max-width: 768px) {
            .form-control {
                width: 200px !important;
            }

            .morab {
                width: 200px !important;
                height: auto;
                aspect-ratio: 1 / 1;
            }

            .label-style {
                font-size: 2rem;
            }

            .dashboard-desc {
                font-size: 0.9rem;
                text-align: center;
            }

            .flex-column.d-flex.justify-content-start.align-items-start.mt-3 label {
                width: 90%;
                text-align: right;
                margin-right: 0;
            }
        }
    </style>
@endsection

@section('onvan')
    خدمات جدید
@endsection

@section('title-small')
    <div class="dashboard-desc">آخرین افزودن خدمات برای<span style="color:var(--accent-green)"> ۵ روز پیش </span>است.</div>
@endsection

@section('main')
    <div class="row mb-4">
        <div class="d-flex justify-content-center align-items-center">
            <div class="col-lg-8 col-md-4 mb-4">
                <div class="stat-card">

                    <form action="" method="POST" class="flex-column d-flex justify-content-center align-items-center">
                        <div class="d-flex justify-content-center align-items-center">
                            <div class="morab flex-column d-flex justify-content-center align-items-center">
                                <label for="file" class="label-style d-flex justify-content-center align-items-center">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                </label>
                                <small class="m-0" style="color: #fff; font-size: 0.8rem">png , jpg</small>
                                <input name="file" id="file" class="d-none" type="file">
                            </div>
                        </div>

                        <div class="flex-column d-flex justify-content-start align-items-start mt-3">
                            <label for="" style="margin-right: 10px">اسم خدمت</label>
                            <input name="service" class="form-control mt-1" type="text">
                        </div>

                        <div class="d-flex justify-content-end mt-2" style="width: 100%">
                            <button style="font-family: pinar;background-color: var(--accent-green);" class="btn btn-success mt-3 ">ثبت ویرایش</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
