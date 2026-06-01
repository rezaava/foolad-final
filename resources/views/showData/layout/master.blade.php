<!DOCTYPE html>
<html lang="fa" dir="rtl">
@include('showData.layout.head')
@yield('head')
<body>


  <div class="container">
    <h3 class="text-center mb-4">@yield('onvan')</h3>

   
    <div class="table-responsive">
         @yield('main')
    </div>

    {{-- <div class="btn-group">
      <button class="btn btn-success px-4">تأیید</button>
      <button class="btn btn-danger px-4">رد</button>
    </div> --}}
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>




