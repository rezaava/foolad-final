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
@foreach($tests as $key => $test)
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
                <tr><td class="label">نام و نام خانوادگی: {{$test->name}} {{$test->family}}</td></tr>
                <tr><td class="label">کد ملی: {{$test->code}}</td></tr>
                <tr><td class="label"> شماره : {{$key}}</td></tr>
            </table>
        </td>



    </tr>
</table>
@endforeach
    


</body>
</html>
