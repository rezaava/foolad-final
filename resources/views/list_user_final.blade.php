@extends('layout.master')

@section('title')
    لیست داوطلب ها
@endsection
@section('onvan')
    لیست داوطلب ها
@endsection

@section('head')
    <style>
        .card {
            background-color: var(--card-bg);
            border-radius: var(--card-radius);
            border: 1px solid var(--card-border);
            padding: 25px;
            max-width: 900px;
            margin: 0 auto;
            box-shadow: rgba(0, 0, 0, 0.30) 1.95px 1.95px 2.6px;
        }

        h3 {
            color: var(--text-main);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .text-status {
            font-size: 1rem;
            width: 30%;
            border-radius: 1rem;
        }

        @media (max-width: 500px) {

            .card {
                padding: 15px;
            }

            h3 {
                font-size: 1.1rem;
            }
        }
    </style>
@endsection

@section('main')
    <div class="row g-3">
        <div class="col-lg-12 col-md-6 text-center">
            <div class="table-responsive mt-4 text-center p-0 m-0">
                <table class="table table-bordered text-center table-hover" id="table">
                    <thead class="table-dark text-center mt-3">
                        <tr class="text-center">
                            <th>ردیف</th>
                            <th>نام و نام خانوادگی</th>
                            <th>سن</th>
                            <th>مدت بیمه</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $key => $user)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $user->name ? $user->name . ' ' . $user->family : 'وارد نشده' }}</td>
                                <td>{{ $user->age ?? 'وارد نشده' }}</td>
                                <td>{{ $user->diff_text ?? 'وارد نشده' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('script/admin/script2.js') }}"></script>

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
@endsection
