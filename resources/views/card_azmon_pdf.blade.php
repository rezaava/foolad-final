<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>
        @font-face {
            font-family: iran;
            src: url({{ public_path('fonts/IRANSansXFaNum-Medium.ttf') }});
        }

        body {
            font-family: iran;
            font-size: 13px;
            padding: 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        .main {
            border: 2px solid #2c6fb7;
            padding: 0;
        }

        .header {
            border-bottom: 2px solid #2c6fb7;
        }

        .header td {
            vertical-align: middle;
            padding: 8px 6px;
        }

        .title {
            text-align: center;
            font-size: 16px;
            font-weight: 900;
            line-height: 1.4;
        }

        .logo {
            text-align: left;
            padding-bottom: 30px;
        }

        .photo {
            border: 2px solid #f0a44b;
            height: 150px;
            text-align: center;
            vertical-align: middle;
        }

        .box {
            border: 2px solid #da9342;
            height: 35px;
        }

        .label {
            padding: 6px 0;
            white-space: nowrap;
        }

        .info td {
            padding: 4px 0;
        }
    </style>
</head>

<body>

<table class="main">
    <!-- header -->
    <tr class="header">
        <td colspan="2">
            <table>
                <tr>
                    <td class="title">
                        کارت ورود به جلسه آزمون استخدامی<br>
                        شرکت فولاد آلیاژی ایران
                    </td>
                    <td class="logo" width="90">
                        <img src="{{ public_path('img/logo2.png') }}" style="width: 90px;">
                    </td>
                </tr>
            </table>
        </td>
    </tr>


    <!-- content -->
    <tr>

        <td width="65%" valign="top">
            <table class="info">
                <tr><td class="label">نام و نام خانوادگی: {{$user->name}} {{$user->family}}</td></tr>
                <tr><td class="label">کد ملی: {{$user->code}}</td></tr>
                <tr><td class="label">مقطع آزمون:
                @if($user->degree == 'diploma')    
                دیپلم
                @elseif($user->degree == 'bachelor')
                لیسانس
                @else
                فوق دیپلم
                @endif
                </td></tr>
                <tr><td class="label">رشته امتحانی: {{$user->exam}}</td></tr>
                <tr><td class="label">حوزه امتحانی: دانشگاه یزد</td></tr>
                <tr><td class="label">محل آزمون: {{$user->examLocation}}</td></tr>
                <tr><td class="label">تاریخ آزمون: 1404/10/12</td></tr>
                <tr><td class="label">شروع فرآیند برگزاری آزمون: 
                    @if($user->degree == 'diploma')    
                8 صبح
                @elseif($user->degree == 'bachelor')
                13 عصر
                @else
                8 صبح 
                @endif
                </td></tr>
            </table>
        </td>
        <!-- LEFT (photo + codes) -->
        <td width="35%" valign="top">
    <table width="100%" border="0" cellspacing="0" cellpadding="5">
        
        <tr>
            <td class="photo" colspan="2">  <img src="{{ public_path( Auth::user()->img_user ) }}" style="width: 120px;" alt="محل الصاق عکس"></td>
        </tr>

        <tr>
            <td class="label">کد داوطلبی:</td>
            <td class="label">شماره صندلی:</td>
        </tr>

        <tr>
            <td class="box" style="text-align: center;font-size: 16px;">{{$user->candidateCode}}</td>
            <td class="box" style="text-align: center;font-size: 16px;">{{$user->seatNo}}</td>
        </tr>

    </table>
</td>


        <!-- RIGHT (info) -->

    </tr>
</table>

    <table width="100%" style="margin-top: 25px;">
        <tr>
            <td style="padding: 10px;border-top: 1px dashed #232323;">
                <p style="font-weight: bold; color: red; margin: 0 0 8px 0;">
                    نکات مهم :
                </p>
                <ul style="margin: 0; padding-right: 18px;">
                    <li>در صورت وجود هرگونه مغایرت میان اطلاعات کارت ورود به جلسه و کارت شناسایی، بلافاصله با واحد پشتیبانی تماس بگیرید.</li>
                    <li>حضور داوطلب حداقل یک ساعت قبل از شروع آزمون در محل حوزه امتحان الزامی است.</li>
                    <li>همراه داشتن کارت ورود به جلسه و کارت شناسایی معتبر (اصل) ضروری است.</li>
                    <li>ورود هرگونه تلفن همراه، وسایل ارتباط الکترونیکی و ماشین حساب به جلسه آزمون ممنوع است.</li>
                    <li>داوطلب تا پایان زمان آزمون اجازه بلند شدن از روی صندلی و خروج از حوزه امتحانی را ندارد.</li>
                    <li>آزمون صبح رأس ساعت 9:00 و آزمون بعد از ظهر رأس ساعت 14:00 شروع خواهد شد.</li>
                    <li> حوزه امتحانی از تحویل هرگونه اشیای قیمتی، کیف دستی، ساک، کتاب یا جزوه معذور است.</li>
                    <li>به همراه داشتن مداد، تراش و پاک‌کن ضروری است. رد و بدل کردن آن در آزمون تخلف محسوب می شود.</li>
                </ul>
            </td>
        </tr>
    </table>


</body>
</html>
