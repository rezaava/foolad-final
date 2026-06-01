@extends('layout.master')

@section('title')
    ارتباط با ما
@endsection

@section('onvan')
    ارتباط با ما
@endsection

@section('head')
    <style>
        .card {
            background-color: var(--card-bg);
            border-radius: var(--card-radius);
            border: 1px solid var(--card-border);
            padding: 20px;
            max-width: 900px;
            margin: 0 auto;
            box-shadow: rgba(0, 0, 0, 0.40) 1.95px 1.95px 2.6px;
        }

        h3 {
            color: var(--text-main);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .overlay {
            position: fixed;
            margin: 0;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background-color: rgba(0, 0, 0, 0.605);
            display: none;
            justify-content: center;
            align-items: flex-start;
            z-index: 9999;
            overflow-y: auto;
            padding: 2rem 1rem;
        }

        .overlay-title {
            color: #ffffff;
            font-size: 2rem;
            font-weight: bold;
            text-align: center;
            margin: 0;
        }

        .form-box {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.4);
            color: #eee;
            padding: 2rem;
            border-radius: 1rem;
            width: 90%;
            max-width: 1000px;
            transition: all 0.3s ease-in-out;
        }

        .navbar-custom {

            background: #269;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);

        }

        .navbar-nav .nav-link {
            color: #fff !important;
            font-size: 13px;
            text-align: right;

        }

        .navbar-nav .nav-link:hover {
            color: #000 !important;
        }

        .btn-outline-light {
            border-radius: 12px;
            font-weight: 600;
            font-size: 13px;
            padding: 6px 14px;
        }

        .nav-btn {
            margin-right: 8px;
        }

        .title {
            text-align: center;
        }

        .button-title {
            background-color: #226699;
            color: white;
            padding: 10px 40px;
            border: none;
            border-radius: 40px;
            font-size: 13px;
            font-weight: 600;
            text-align: right;
            display: inline-block;
        }

        .nav-pills .nav-link {
            border-radius: 30px;
            padding: 5px 20px;
            font-weight: 400;
        }

        .nav-pills .nav-link.active {
            background-color: #1d5fa0;
            color: #fff;
        }

        .nav-pills .nav-link {
            background-color: #dbe0e0;
            color: #000;
            position: relative;
            z-index: 1;
        }

        .nav-pills .nav-link.active {
            z-index: 2;
        }

        .nav-pills .nav-item+.nav-item .nav-link {
            margin-right: -18px;
        }

        .card {
            border: none;
            background: transparent;
            text-align: center;
        }

        .card img {
            width: 100%;
            height: 150px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        .card-text {
            font-size: 14px;
            line-height: 1.6;
            color: #222;
        }

        .card-text.text-primary {
            color: #0056b3 !important;
            font-size: 13px;
        }


        .package-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            padding: 25px 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .package-title {
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 15px;
            color: #333;
        }


        .contact-form label {
            text-align: right;
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: bold;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 22px;
            font-size: 14px;
        }



        .contact-form textarea {
            resize: vertical;
            min-height: 100px;
        }

        .contact-form button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            background: #dbe0e0;
            font-size: 16px;
            cursor: pointer;
            transition: background-color .25s, transform .15s;
            font-weight: bold;
        }

        .contact-form button:hover {
            background: #0f59b5;
        }

        .required {
            color: red;
        }

        .footer {
            color: #ccc;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .footer:hover {
            color: #e90;
            transform: translateX(-5px);
            text-decoration: none;
        }


        /* اندازه برای دسکتاپ*/
        @media (max-width: 2560px) {
            .navbar {

                height: 50px;



            }

            .navbar-logo img {

                height: 45px;

            }
        }

        /* اندازه برای موبایل */
        @media (max-width: 992px) {
            .navbar {

                height: 50px;

                transform: translateY(-8px);

            }

            .navbar-logo img {

                height: 32px;

            }

            .carousel {

                transform: translateY(-8px);

            }

            .navbar-toggler-icon {

                transform: translateX(-25px);

                transform: translateY(5px);

            }

            .text-card {

                font-size: 15px !important;

            }


            .footer {

                justify-content: center !important;
                align-items: center !important;

            }

            .footer-social p {
                text-align: center !important;
            }
        }


        /* وقتی منو باز میشه، رنگ بک‌گراند لینک‌ها تغییر کنه */
        .navbar-collapse.show {
            background-color: #1b4e7c !important;
            /* رنگ دلخواه */
            border-radius: 0 0 10px 10px;
            padding: 10px 0;
            transition: background-color 0.3s ease;
        }

        /* رنگ لینک‌ها داخل منوی بازشده */
        .navbar-collapse.show .nav-link {
            color: #fff !important;
        }

        /* وقتی موس روی لینک‌ها میره */
        .navbar-collapse.show .nav-link:hover {
            background-color: #154c79;
            color: #ffd700 !important;
        }
    </style>
@endsection


@section('main')
    <div class="container-fluid  py-4 mt-5" style="background-color: #dbe0e0;">

        <!-- تب‌ها -->
        <ul class="container nav nav-pills mb-3" id="pills-tab" role="tablist">

            <li class="nav-item">
                <a class="nav-link active pill" id="pills-home-tab" href="#pills-home" role="tab">تماس با
                    ما</a>
            </li>

        </ul>

        <!-- محتوای تب‌ها -->
        <div class="container tab-content" id="pills-tabContent">

            <!-- تب دستاوردها -->
            <div class="contain tab-pane fade show active" id="pills-home" role="tabpanel">
                <div class="row">

                    <!-- کارت پکیج -->
                    <div class="col-md-5 mb-4">
                        <div class="package-card text-center">
                            <img src="{{ asset('img/logo.png') }}" alt="پارسانگار" class="img-fluid mb-3"
                                style="max-width: 200px;">
                            <h4 class="package-title">هرگونه سوال، پیشنهاد یا انتقادی دارید، خوشحال میشویم با ما
                                در میان بگذارید. تیم ما
                                همواره آماده شنیدن
                                نظرات شماست!</h4>
                            <p><i class="fa fa-telephone ml-2"></i><span
                                    style="text-decoration: none;color: #333;"> 09370944677 </span></p>
                        </div>
                    </div>

                    <!-- کارت پکیج دوم -->
                    <div class="col-md-7 mb-4">
                        <div class="package-card text-center">
                            <form method="post" action="{{ route('contact.send') }}" class="contact-form">
                                @csrf
                                <div class="mb-3">
                                    <label for="name" class="form-label">نام<span
                                            class="required-star">*</span></label>
                                    <input type="text" name="first_name" id="name" class="form-control"
                                        placeholder="نام خود را وارد کنید" required>
                                    @error('first_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="form-label">نام<span
                                            class="required-star">*</span></label>
                                    <input type="text" name="last_name" id="name" class="form-control"
                                        placeholder="نام خانوادگی خود را وارد کنید" required>
                                    @error('last_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">شماره موبایل <span
                                            class="required-star">*</span></label>
                                    <input type="text" name="phone" id="phone" class="form-control"
                                        placeholder="شماره موبایل خود را وارد کنید" required>
                                    @error('phone')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">متن پیام <span
                                            class="required-star">*</span></label>
                                    <textarea name="message" id="message" class="form-control" placeholder="نظرات، پیشنهادات، سوال و هرگونه پیامی دارید اینجا بنویسید."
                                        rows="4"></textarea>
                                    @error('message')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary">ارسال</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('fail'))
        <script>
            Swal.fire({
                position: "middle",
                icon: "error",
                text: "{{ Session::get('fail') }}",
                showConfirmButton: false,
                width: 400,
                timer: 2000,
            });
        </script>
    @endif
    @if (session('success'))
        <script>
            Swal.fire({
                position: "middle",
                icon: "success",
                text: "{{ Session::get('success') }}",
                showConfirmButton: false,
                width: 400,
                timer: 2000,
            });
        </script>
    @endif
@endsection
