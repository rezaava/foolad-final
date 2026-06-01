<header class="bg-primary text-white mb-4" style="box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;">
    <div class="container-fluid">
      <nav class="d-flex align-items-center justify-content-between py-2" dir="rtl">
        <h1 class="h5 mb-0 fw-bold p-2" style="font-family: dana">ثبت نام استخدامی فولاد</h1>
        @if(Auth::user())
        <h1 style="font-size: 1.5rem">{{Auth::user()->name}}</h1>
        @endif
      </nav>
    </div>
</header>
    

