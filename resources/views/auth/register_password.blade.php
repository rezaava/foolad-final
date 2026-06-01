<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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

            <h4 class="mb-4">ساخت حساب جدید</h4>

            <form action="{{ route('register.password') }}" method="POST">
                @csrf

                <div class="mb-3 text-end">
                    <label class="form-label">رمز ورود:</label>
                    <input type="password" name="password" class="form-control" placeholder="رمز را وارد کنید">
                    @error('password')
                        <small class="bg-danger text-muted p-1 rounded">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3 text-end">
                    <label class="form-label">تکرار رمز ورود:</label>
                    <input type="password" name="password_confirmation" class="form-control"
                        placeholder="رمز را دوباره وارد کنید">
                    @error('password_confirmation')
                        <small class="bg-danger text-muted p-1 rounded">{{ $message }}</small>
                    @enderror
                </div>

                <p class="text-warning" style="font-size: 0.9rem">
                    <strong>توجه:</strong> این رمز برای ورودهای بعدی لازم است. آن را در جایی امن ذخیره کنید.
                </p>

                <button class="btn btn-glass w-100 mt-2">ثبت و ورود</button>
            </form>

        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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
</body>

</html>
