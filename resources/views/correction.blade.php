<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فرم ثبت‌نام آزمون</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Vazir', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .registration-form {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-top: 50px;
            margin-bottom: 50px;
        }
        .form-header {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 15px;
        }
        .form-label {
            font-weight: 600;
            color: #34495e;
        }
        .required-field::after {
            content: " *";
            color: #e74c3c;
        }
        .error-message {
            font-size: 0.85rem;
            margin-top: 5px;
        }
        .date-inputs {
            display: flex;
            gap: 10px;
        }
        .date-inputs .form-control {
            text-align: center;
        }
        .btn-submit {
            background-color: #3498db;
            border-color: #3498db;
            padding: 10px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            background-color: #2980b9;
            border-color: #2980b9;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="registration-form">
                    <h2 class="form-header">
                        <i class="bi bi-person-fill-add me-2"></i>
                        تکمیل اطلاعات
                    </h2>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('correction.post') }}">
                        @csrf

                        <!-- نام -->
                        <div class="mb-3">
                            <label for="first_name" class="form-label required-field">نام</label>
                            <input type="text" 
                                   class="form-control @error('first_name') is-invalid @enderror" 
                                   id="first_name" 
                                   name="first_name" 
                                   value="{{ old('first_name') }}"
                                   placeholder="نام خود را وارد کنید">
                            @error('first_name')
                                <div class="invalid-feedback d-block error-message">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- نام خانوادگی -->
                        <div class="mb-3">
                            <label for="last_name" class="form-label required-field">نام خانوادگی</label>
                            <input type="text" 
                                   class="form-control @error('last_name') is-invalid @enderror" 
                                   id="last_name" 
                                   name="last_name" 
                                   value="{{ old('last_name') }}"
                                   placeholder="نام خانوادگی خود را وارد کنید">
                            @error('last_name')
                                <div class="invalid-feedback d-block error-message">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- تاریخ تولد -->
                        <div class="mb-3">
                            <label class="form-label required-field">تاریخ تولد</label>
                            <div class="date-inputs">
                                <!-- روز -->
                                <div class="flex-grow-1">
                                    <input type="number" 
                                           class="form-control @error('birth_day') is-invalid @enderror" 
                                           id="birth_day" 
                                           name="birth_day" 
                                           value="{{ old('birth_day') }}"
                                           placeholder="روز"
                                           min="1" max="31">
                                    @error('birth_day')
                                        <div class="invalid-feedback d-block error-message">
                                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- ماه -->
                                <div class="flex-grow-1">
                                    <input type="number" 
                                           class="form-control @error('birth_month') is-invalid @enderror" 
                                           id="birth_month" 
                                           name="birth_month" 
                                           value="{{ old('birth_month') }}"
                                           placeholder="ماه"
                                           min="1" max="12">
                                    @error('birth_month')
                                        <div class="invalid-feedback d-block error-message">
                                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- سال -->
                                <div class="flex-grow-1">
                                    <input type="number" 
                                           class="form-control @error('birth_year') is-invalid @enderror" 
                                           id="birth_year" 
                                           name="birth_year" 
                                           value="{{ old('birth_year') }}"
                                           placeholder="سال"
                                           min="1300" max="1405">
                                    @error('birth_year')
                                        <div class="invalid-feedback d-block error-message">
                                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- کد ملی -->
                        <div class="mb-3">
                            <label for="national_code" class="form-label required-field">کد ملی</label>
                            <input type="text" 
                                   class="form-control @error('national_code') is-invalid @enderror" 
                                   id="national_code" 
                                   name="national_code" 
                                   value="{{ old('national_code') }}"
                                   placeholder="کد ملی ۱۰ رقمی خود را وارد کنید"
                                   maxlength="10">
                            @error('national_code')
                                <div class="invalid-feedback d-block error-message">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- مقطع آزمون -->
                        <div class="mb-3">
                            <label for="education_level" class="form-label required-field">مقطع آزمون</label>
                            <select class="form-select @error('education_level') is-invalid @enderror" 
                                    id="education_level" 
                                    onchange="updateMajors()"
                                    name="education_level">
                                <option value="" selected disabled>لطفا مقطع آزمون را انتخاب کنید</option>
                                <option value="diploma" {{ old('education_level') == 'diploma' ? 'selected' : '' }}>دیپلم</option>
                                <option value="associate" {{ old('education_level') == 'associate' ? 'selected' : '' }}>فوق دیپلم (کاردانی)</option>
                                <option value="bachelor" {{ old('education_level') == 'bachelor' ? 'selected' : '' }}>کارشناسی</option>
                            </select>
                            @error('education_level')
                                <div class="invalid-feedback d-block error-message">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- نوع آزمون -->
                        <div class="mb-4">
                            <label for="exam_type" class="form-label required-field">نوع آزمون</label>
                            <select class="form-select @error('exam_type') is-invalid @enderror" 
                                    id="exam_type" 
                                    
                                    name="exam_type">
                                <option value="" selected disabled>لطفا نوع آزمون را انتخاب کنید</option>
                            </select>
                            @error('exam_type')
                                <div class="invalid-feedback d-block error-message">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- دکمه ثبت -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <button type="submit" class="btn btn-primary btn-submit">
                                <i class="bi bi-check-circle me-2"></i>
                                ثبت نام
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // نمایش خطاهای سرور با SweetAlert
        document.addEventListener('DOMContentLoaded', function() {
            // نمایش خطاهای عمومی
            // @if($errors->any())
            //     let errorMessages = '';
            //     @foreach($errors->all() as $error)
            //         errorMessages += '• {{ $error }}\\n';
            //     @endforeach
                
            //     Swal.fire({
            //         icon: 'error',
            //         title: 'خطا در ثبت اطلاعات',
            //         html: `<div class="text-danger text-start">${errorMessages}</div>`,
            //         confirmButtonText: 'متوجه شدم',
            //         confirmButtonColor: '#d33',
            //         customClass: {
            //             popup: 'text-right'
            //         }
            //     });
            // @endif

            // نمایش پیام موفقیت
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'موفقیت‌آمیز',
                    text: '{{ session('success') }}',
                    confirmButtonText: 'باشه',
                    confirmButtonColor: '#3085d6',
                    customClass: {
                        popup: 'text-right'
                    }
                });
            @endif

            // نمایش خطای خاص
            @if(session('fail'))
                Swal.fire({
                    icon: 'error',
                    title: 'خطا',
                    text: '{{ session('fail') }}',
                    confirmButtonText: 'متوجه شدم',
                    confirmButtonColor: '#d33',
                    customClass: {
                        popup: 'text-right'
                    }
                });
            @endif
        });
    const majorOptions = {
                                    diploma: [
                                        "رياضي فيزيك", "علوم تجربي", "علوم انساني",
                                        "مكانيك", "برق", "متالورژي", "كامپيوتر",
                                        "ساير رشته هاي فني", "راننده پايه يك"
                                    ],
                                    associate: [
                                        "مكانيك", "برق", "متالورژي", "كامپيوتر",
                                        "شيمي", "فوريت هاي پزشكي"
                                    ],
                                    bachelor: [
                                        "مكانيك", "برق", "متالورژي", "كامپيوتر و فناوري اطلاعات",
                                        "صنايع", "عمران", "HSE", "حقوق", "مالي",
                                        "حسابداري", "بازرگاني", "بهداشت حرفه اي"
                                    ]
                                };
    function updateMajors() {
                                    const levelSelect = document.getElementById('education_level');
                                    const majorSelect = document.getElementById('exam_type');
                                    const selectedLevel = levelSelect.value;

                                    // پاک کردن گزینه‌های قبلی
                                    majorSelect.innerHTML = '';

                                    if (selectedLevel) {
                                        // فعال کردن سلکت باکس
                                        majorSelect.disabled = false;

                                        // افزودن گزینه پیشفرض
                                        const defaultOption = document.createElement('option');
                                        defaultOption.value = "";
                                        defaultOption.textContent = "انتخاب کنید";
                                        defaultOption.setAttribute('disabled', 'true');
                                        majorSelect.appendChild(defaultOption);

                                        // افزودن گزینه‌های مربوطه
                                        majorOptions[selectedLevel].forEach(major => {
                                            const option = document.createElement('option');
                                            option.value = major;
                                            option.textContent = major;
                                            majorSelect.appendChild(option);
                                        });
                                    } else {
                                        // غیرفعال کردن اگر مقطع انتخاب نشده
                                        majorSelect.disabled = true;
                                        const defaultOption = document.createElement('option');
                                        defaultOption.value = "";
                                        defaultOption.textContent = "لطفا ابتدا مقطع را انتخاب کنید";
                                        majorSelect.appendChild(defaultOption);
                                    }
                                }
        // اعتبارسنجی سمت کلاینت برای کد ملی
        document.getElementById('national_code').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        
        // اعتبارسنجی سمت کلاینت برای تاریخ
        // document.getElementById('birth_day').addEventListener('input', function(e) {
        //     if(this.value < 1) this.value = 1;
        //     if(this.value > 31) this.value = 31;
        // });
        
        // document.getElementById('birth_month').addEventListener('input', function(e) {
        //     if(this.value < 1) this.value = 1;
        //     if(this.value > 12) this.value = 12;
        // });
        
        // document.getElementById('birth_year').addEventListener('input', function(e) {
        //     if(this.value < 1300) this.value = 1300;
        //     if(this.value > 1405) this.value = 1405;
        // });
    </script>
</body>
</html>