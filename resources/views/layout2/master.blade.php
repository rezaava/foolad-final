<!DOCTYPE html>
<html lang="en">
<head>
    @include('layout.head')
</head>
<body>
    <header>
        @include('layout.header')

        @yield('main')
    </header>

    <script src="script/script.js"></script>

    <script>
      let stepChek = {{ $step }}; // مقدار مرحله از سشن
      updateProgress(); // نمایش فرم مناسب هنگام لود
    </script>
    <script>
      $('#datepicker').persianDatepicker({
        format: 'YYYY/MM/DD',
        initialValue: true,
        initialValueType: 'persian', // این خیلی مهمه!
        observer: true,
        autoClose: true
      });
    </script>
</body>
</html>