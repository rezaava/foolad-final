<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap 5 -->
    <link href="{{ asset('boot/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <title>Login</title>

    <style>
        @font-face {
            font-family: pinar;
            src: url("{{ asset('fonts/Pinar-DS2-SemiBold.woff2') }}");
        }

        @font-face {
            font-family: dana;
            src: url("{{ asset('fonts/Dana-Black.woff') }}");
        }

        body {
            background: linear-gradient(135deg, #066aff 0%, #aacaf9 100%);
            font-family: dana;
            direction: rtl;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 2rem;
            padding: 2rem;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: rgba(0, 0, 0, 0.252) 1.95px 1.95px 2.6px;
            width: 100%;
            max-width: 400px;
            color: #fff;
        }

        .form-control {
            border-radius: 1rem;
            background-color: rgba(255, 255, 255, 0.3);
            border: none;
            color: #fff;

        }

        .form-control::placeholder {
            color: #3f3f3f8f;
        }

        .form-label {
            color: #455451e8;
            font-weight: bold;

        }

        .btn-glass {
            background-color: #002261;
            border: none;
            border-radius: 1rem;
            color: white;
            font-weight: 600;
            font-size: 1.3rem;
            transition: 0.3s;
        }

        .btn-glass:hover {
            background-color: #01173e;
        }
    </style>
</head>

<body>

    <div class="d-flex flex-column" style="position: relative">
        <img class="w-50 mx-auto" style="position: absolute;top: -113px;right: 100px;z-index: 2"
            src="{{ asset($logo->value) }}" alt="">

        <div class="glass-card text-center">

            <h3 class="mb-4" style="color: #232323 ; word-spacing: -0.3rem;font-size: 1.6rem"> ورود به سامانه استخدام
                <span style="font-size: 1.8rem;color: #FAAF19">پلاس</span> </h3>

            <form action="{{ route('login.check') }}" method="POST" id="myForm">
                @csrf

                <div class="mb-3 text-end">
                    <label class="form-label">کد ملی:</label>
                    <input type="text" name="national_id" class="form-control" placeholder="کد ملی" id="national_id">
                </div>
                <small class="text-danger mb-2 d-none" id="errorCode" style="font-size: 14px;"></small>

                @error('national_id')
                    <small class="text-danger mb-2" style="font-size: 14px;">{{ $message }}</small>
                @enderror

                <div class="mb-3 text-end">
                    <label class="form-label">شماره موبایل:</label>
                    <input type="text" name="phone" class="form-control" placeholder="شماره موبایل">
                </div>

                <button type="submit" class="btn btn-glass w-100 mt-3">ادامه</button>
            </form>
            <p class="mt-3">
                <a href="{{ asset('files/terms.pdf') }}" download>دریافت دفترچه راهنمای ثبت نام در آزمون
                    استخدامی</a>
            </p>

                        <p class="mt-3">
                <a href="{{ asset('/ekhtesasi.pdf') }}" download>   دانلود منابع آزمون کارشناسی   </a>
            </p>
            
            <p class="mt-3 text-danger" style="text-align:justify">            
                جهت هرگونه اصلاح اطلاعات روی کارت ورود به جلسه،
                <span style="color: red">
                فقط
                </span>
                به تلگرام 09370944677 پیام دهید
                <br>
                (به تماس های تلفنی مستقیم پاسخ داده نمی شود)     
                
                <br>
            </p>
                 <img class="w-100 mx-auto" style=""
            src="{{asset('jadval.jpg')}}" alt="">      
        </div>
    </div>

    <script src="{{ asset('boot/bootstrap.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('error'))
        <script>
            Swal.fire({
                icon: "error",
                title: "خطا توجه  !",
                text: " {{ session('error') }}",
                timer: 3000,
                timerProgressBar: true,
                confirmButtonText: "باشه",

            });
        </script>
    @endif

    <script>
        // تابع تبدیل اعداد فارسی و عربی به انگلیسی
        function toEnglishNumber(str) {
            const persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٤', '٥', '٦'];
            const arabic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩', '۴', '۵', '۶'];
            const numbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '4', '5', '6'];

            let s = str;
            for (let i = 0; i < persian.length; i++) {
                s = s.replace(new RegExp(persian[i], 'g'), numbers[i]);
                s = s.replace(new RegExp(arabic[i], 'g'), numbers[i]);
            }
            return s;
        }

        // تابع اعتبارسنجی کد ملی
        function isValidIranNationalId(code) {
            if (typeof code !== "string") return false;
            code = code.replace(/\s+/g, ""); // حذف فاصله‌ها
            code = toEnglishNumber(code); // تبدیل اعداد به انگلیسی
            if (!/^\d{10}$/.test(code)) return false; // بررسی ۱۰ رقم بودن
            if (/^([0-9])\1{9}$/.test(code)) return false; // بررسی تکراری بودن

            const digits = code.split("").map(Number);
            const check = digits[9];
            let sum = 0;
            for (let i = 0; i < 9; i++) {
                sum += digits[i] * (10 - i);
            }
            const remainder = sum % 11;
            const control = remainder < 2 ? remainder : 11 - remainder;

            return check === control;
        }

        const nationalIdInput = document.getElementById("national_id");
        const errorCode = document.getElementById("errorCode");
        const form = document.getElementById("myForm");

        // اعتبارسنجی لحظه‌ای هنگام تایپ
        nationalIdInput.addEventListener("input", function() {
            const val = toEnglishNumber(this.value);
            const ok = isValidIranNationalId(val);

            if (val.length < 10) {
                errorCode.classList.remove("d-none");
                this.style.border = "1px solid red";
            } else if (val.length === 10) {
                if (ok) {
                    errorCode.classList.add("d-none");
                    this.style.border = "1px solid green";
                } else {
                    errorCode.classList.remove("d-none");
                    this.style.border = "1px solid red";
                }
            } else {
                errorCode.classList.remove("d-none");
                this.style.border = "1px solid red";
            }
        });

        // جلوگیری از submit اگر کد ملی نامعتبر باشد
        form.addEventListener("submit", function(e) {
            const val = toEnglishNumber(nationalIdInput.value);
            const ok = isValidIranNationalId(val);

            if (!ok) {
                e.preventDefault();
                errorCode.classList.remove("d-none");
                nationalIdInput.style.border = "1px solid red";
            }
        });
    </script>

</body>

</html>
