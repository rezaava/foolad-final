@extends('layout.master')

@section('title')
اضافه کردن سئوال  
@endsection

@section('onvan')
اضافه کردن سئوال به آزمون

@endsection

@section('head')
<style>
    .card {
        background-color: var(--card-bg);
        border-radius: var(--card-radius);
        border: 1px solid var(--card-border);
        padding: 25px;
        max-width: 1200px;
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
    .tedad-soal{
        width: 80%;
        padding: 1rem;
        border-radius: 0.8rem;
        box-shadow: rgba(50, 50, 93, 0.25) 0px 2px 5px -1px, rgba(0, 0, 0, 0.3) 0px 1px 3px -1px;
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

<div class="card">
    <h3 class="mt-5"><i class="fa-solid fa-filter"></i> انتخاب سئوال برای آزمون</h3>

    <form action="/admin/azmon/soal/add" method="POST">
        @csrf

        <input type="hidden" name="azmon_id" value="{{ $azmon->id }}">

        <div class="table-responsive mt-4 text-center p-0 m-0">
            <table class="table table-bordered text-center table-hover" id="table">
                <thead class="table-dark text-center mt-3">
                    <tr class="text-center">
                        <th>انتخاب سئوال</th>
                        <th>عنوان سئوال</th>
                        <th>سطح سئوال</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($soals as $soal)
                        <tr>
                            <td>
                                <input type="checkbox" name="soal_id[]" value="{{ $soal->id }}" @if(in_array($soal->id, $soal_azmon)) checked @endif>
                            </td>
                            <td>{{ $soal->onvan_soal }}</td>
                            <td>{{ $soal->text_sath }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            
            <div class="bg-light mx-auto mt-3 mb-4 tedad-soal">
                <div style="gap: 6rem;display: flex; align-items: center ; justify-content: center">
                    <p class="m-0" id="easy">سوال آسان:</p>
                    <p class="m-0" id="medium">سوال متوسط:</p>
                    <p class="m-0" id="hard">سوال سخت:</p>
                    <p class="m-0" id="varyHard">سوال خیلی سخت:</p>
                </div>
            </div>

            <div class="d-flex justify-content-center mt-3">
                <button class="btn btn-success w-50">ثبت سوال‌ها</button>
            </div>
        </div>

    </form>

</div>

@endsection

@section('script')
<script>
    function showCount(){
        let easy = 0;
        let medium = 0;
        let hard = 0;
        let veryHard = 0;

        let boxes = document.querySelectorAll('input[name="soal_id[]"]');

        for(let i =0 ; i<boxes.length ; i++){
            if(boxes[i].checked){

                let level = boxes[i].parentNode.parentNode.children[2].textContent;
                
                if (level == "آسان") easy++;
                if (level == "متوسط") medium++;
                if (level == "سخت") hard++;
                if (level == "خیلی سخت") veryHard++;
            }
        }
        document.querySelector("#easy").textContent = "سوال آسان: " + easy;
        document.querySelector("#medium").textContent = "سوال متوسط: " + medium;
        document.querySelector("#hard").textContent = "سوال سخت: " + hard;
        document.querySelector("#varyHard").textContent = "سوال خیلی سخت: " + veryHard;
    }
    document.querySelectorAll('input[name="soal_id[]"]').forEach(function(check){
        check.addEventListener('change' , showCount)
    })
</script>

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

@if (session('error'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-start',
            icon: 'error',
            title: '{{ session('error') }}',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: '#ffe6e6',
            color: '#000',
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });
    </script>
@endif

@endsection