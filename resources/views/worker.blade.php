@extends('layout.master')

@section('title')
    مدیریت کارمندان
@endsection

@section('onvan')
    مدیریت کارمندان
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
    </style>
@endsection


@section('main')
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h3><i class="fa-solid fa-sliders-h"></i>کارمندان</h3>
            <span class="btn btn-success m-0" id="btn_add"><i class="fa-solid fa-plus"></i> کارمند جدید</span>
        </div>

        <div class="table-responsive mt-4 text-center p-0 m-0">
            <table class="table table-bordered text-center table-hover" id="table">
                <thead class="table-dark text-center mt-3">
                    <tr class="text-center">
                        <th>#</th>
                        <th>نام کارمند</th>
                        <th>مجوز ها</th>
                        <th>توضیحات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $key => $user)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $user->name }} {{ $user->family }}</td>
                            <td>
                                <button class="btn btn-primary btn-permissions" data-user="{{ $user->id }}">
                                    مجوز ها
                                </button>
                            </td>
                            <td> مجوز
                                @foreach ($user->permissions as $permision)
                                    <span>{{ $permision->display_name }}, </span>
                                @endforeach
                                را دارد.
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Modal مجوزها -->
        <div class="modal fade" id="permissionsModal" tabindex="-1" aria-labelledby="permissionsModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">مدیریت مجوزهای کاربر</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">

                        <div id="permissionsContainer" class="row">
                            <!-- لیست مجوزها با AJAX پر می‌شود -->
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">بستن</button>

                        <button id="savePermissionsBtn" class="btn btn-primary" disabled>
                            ذخیره تغییرات
                        </button>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <div class="overlay" id="overlay">

        <div class="form-box" style="width: 600px">

            <div class="d-flex align-items-center justify-content-between">
                <a class="btn btn-danger m-0" id="btn2"><i class="fa-solid fa-xmark"></i></a>
                <h2 class="overlay-title text-center mx-auto m-0">اضافه کردن کارمند جدید</h2>
            </div>

            <div class="mt-4">
                <label>شماره موبایل یا کدملی:</label>
                <div class="d-flex">
                    <input type="text" id="search_input" class="form-control">
                    <button class="btn btn-primary ms-2" id="btn_search">جستجو</button>
                </div>
            </div>

            <div id="search_result" class="mt-4" style="display: none;">
                <div class="alert alert-info">
                    <strong>کاربر پیدا شد:</strong>
                    <span id="found_name"></span>
                </div>

                <h5 class="mt-3">انتخاب مجوزها</h5>
                <div id="perm_list" class="row"></div>

                <button id="btn_save_worker" class="btn btn-success w-100 mt-3" disabled>ذخیره و تبدیل به کارمند</button>
            </div>

            <div id="not_found" class="alert alert-danger mt-4" style="display:none;">
                کاربری با این مشخصات یافت نشد.
            </div>

        </div>

    </div>
@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#table').DataTable({
                language: {
                    search: "فیلتر کن:",
                    lengthMenu: "نمایش _MENU_ رکورد",
                    info: "نمایش _START_ تا _END_ از _TOTAL_ رکورد",
                    paginate: {
                        first: "اول",
                        last: "آخر",
                        next: "بعدی",
                        previous: "قبلی"
                    },
                    zeroRecords: "رکوردی یافت نشد"
                }
            });
        });
    </script>
    <script>
        let btn = document.querySelector('#btn_add');
        let btn2 = document.querySelector('#btn2');
        let overlay = document.querySelector('#overlay');

        btn.addEventListener('click', function() {
            overlay.style.display = 'flex';
        })

        btn2.addEventListener('click', function() {
            overlay.style.display = 'none';
        })

        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                overlay.style.display = 'none'
            }
        })

        let selectedUserId = null;

        // جستجوی کاربر
        $("#btn_search").on("click", function() {

            let q = $("#search_input").val().trim();
            if (q === "") return;

            $("#search_result").hide();
            $("#not_found").hide();

            $.get("/admin/worker/search", {
                query: q
            }, function(res) {

                if (res.status === "not_found") {
                    $("#not_found").show();
                    return;
                }

                selectedUserId = res.user.id;

                $("#found_name").text(res.user.name + " " + res.user.family);

                let html = "";
                res.permissions.forEach(p => {
                    html += `
                <div class="col-md-4">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input perm-chk" value="${p.id}">
                        <label>${p.display_name}</label>
                    </div>
                </div>
            `;
                });

                $("#perm_list").html(html);
                $("#search_result").show();
            });
        });


        // فعال شدن دکمه ذخیره
        $(document).on("change", ".perm-chk", function() {
            $("#btn_save_worker").prop("disabled", false);
        });


        // ذخیره اطلاعات
        $("#btn_save_worker").on("click", function() {

            let selected = $(".perm-chk:checked").map(function() {
                return $(this).val();
            }).get();

            $.post("/admin/worker/store", {
                user_id: selectedUserId,
                permissions: selected,
                _token: "{{ csrf_token() }}"
            }, function(res) {
                if (res.status === "success") {
                    location.reload();
                }
            });
        });
    </script>

    {{-- permissions --}}
    <script>
        let selectedUserId2 = null;
        let originalPermissions = [];

        // وقتی روی دکمه "مجوزها" کلیک شد
        $(document).on('click', '.btn-permissions', function() {
            selectedUserId2 = $(this).data('user');

            $("#savePermissionsBtn").prop("disabled", true);
            $("#permissionsContainer").html('<div class="text-center">در حال بارگذاری...</div>');

            // درخواست AJAX برای لود مجوزهای کاربر
            $.get(`/users/${selectedUserId2}/permissions`, function(response) {

                let html = "";
                originalPermissions = response.userPermissions; // ذخیره مجوزهای اولیه

                response.permissions.forEach(permission => {
                    let checked = response.userPermissions.includes(permission.id) ? 'checked' : '';
                    html += `
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input perm-checkbox" id="perm-${permission.id}" type="checkbox"
                                   value="${permission.id}" ${checked}>
                            <label class="form-check-label" for="perm-${permission.id}">
                                ${permission.display_name}
                            </label>
                        </div>
                    </div>
                `;
                });

                $("#permissionsContainer").html(html);

                // نمایش مودال
                var myModal = new bootstrap.Modal(document.getElementById('permissionsModal'));
                myModal.show();
            });
        });


        // فعال شدن دکمه ذخیره وقتی تغییر انجام شد
        $(document).on('change', '.perm-checkbox', function() {
            const selected = $(".perm-checkbox:checked").map(function() {
                return parseInt($(this).val());
            }).get();

            // اگر تغییری رخ داده بود → فعال شود
            if (JSON.stringify(selected.sort()) !== JSON.stringify(originalPermissions.sort())) {
                $("#savePermissionsBtn").prop("disabled", false);
            } else {
                $("#savePermissionsBtn").prop("disabled", true);
            }
        });


        // ذخیره کردن مجوزها
        $("#savePermissionsBtn").on('click', function() {

            const selected = $(".perm-checkbox:checked").map(function() {
                return parseInt($(this).val());
            }).get();

            $.ajax({
                url: `/users/${selectedUserId2}/permissions`,
                method: "POST",
                data: {
                    permissions: selected,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    $("#savePermissionsBtn").prop("disabled", true);

                    // بستن مودال
                    var modal = bootstrap.Modal.getInstance(document.getElementById(
                        'permissionsModal'));
                    modal.hide();

                    // نمایش پیام موفقیت
                    location.reload();

                    // اگر خواستی لیست پرمیژن‌ها داخل جدول هم آپدیت کنم، بگو.
                }
            });

        });
    </script>
@endsection
