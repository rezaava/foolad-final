<!DOCTYPE html>
<html lang="fa" dir="rtl">

@include('layout.head')

<body>

    @include('layout.header')

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-4">
            <div>
                <h2 style="font-family: pinar ;font-size: 1.3rem ; line-height: 2.2rem">@yield('onvan') </h2>
                @yield('title-small')

            </div>
            @if(Auth::user())
            @if(Auth::user()->name)
            <div class="user-info">
                <img src="{{ asset(Auth::user()->img_user) }}" class="user-avatar" alt="User">
                <span class="user-name">{{Auth::user()->name }} {{Auth::user()->family }} </span>
            </div>
            @endif
            @endif
        </div>
        @yield('main')
    </div>


    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="asset('boot/bootstrap.bundle.min.js')"></script>
    <!-- Custom JS -->
    <script src="{{asset('script/admin/script.js')}}"></script>
    @yield('script')

</body>
</html>
