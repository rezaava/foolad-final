@extends('layout.master')

@section('title')
مدیریت سئوالات
@endsection

@section('onvan')
مدیریت و ثبت سئوالات آزمون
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
        box-shadow: rgba(0, 0, 0, 0.25) 1.95px 1.95px 2.6px;
    }

    h3 {
        color: var(--text-main);
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .label-style{
        font-size: 1.1rem;
    }
    .textArea{
        resize: none;
        height: 140px !important;
    }
    .form-control{
        margin: 0;
        margin-top:0.4rem;
        margin-bottom: 0.5rem; 
    }
    .form-select{
        margin: 0;
        margin-top:0.4rem;
        margin-bottom: 0.5rem; 
    }

    table {
        width: 100% !important;
    }
    .dataTables_wrapper {
        overflow-x: auto;
    }
    .bootstrap-select .dropdown-toggle {
        border: 1px solid #ccc;
        border-radius: 0.5rem;
        padding: .375rem .75rem;
        height: calc(2.5rem + 7px);
        background-color: #fff;
    }

    /* متن داخل select */
    .bootstrap-select .filter-option-inner-inner {
        color: var(--text-main);
        font-size: 1rem;
        text-align: right;
    }

    /* راست چین کردن */
    .dropdown-menu.show{
        max-height: 180px;
        overflow: auto;
    }

    .dropdown-menu.show::-webkit-scrollbar {
        width: 8px;              /* ضخامت اسکرول */
    }
    
    .dropdown-menu.show::-webkit-scrollbar-track {
        background: #f1f1f1;     /* رنگ پس‌زمینه مسیر اسکرول */
        border-radius: 4px;
    }
    
    .dropdown-menu.show::-webkit-scrollbar-thumb {
        background: #888;        /* رنگ نوار اسکرول */
        border-radius: 4px;
    }
    
    .dropdown-menu.show::-webkit-scrollbar-thumb:hover {
        background: #555;        /* رنگ نوار اسکرول هنگام هاور */
    }
    
    /* Firefox */
    .dropdown-menu.show {
        scrollbar-width: thin;
        scrollbar-color: #888 #f1f1f1;
    }

    /* استایل آیتم‌ها در لیست */
    .bootstrap-select .dropdown-menu li a span.text {
        font-size: 0.95rem;
    }

    /* هماهنگی با حالت فوکوس */
    .bootstrap-select .dropdown-toggle:focus,
    .bootstrap-select .dropdown-toggle:active {
        outline: 0 !important;
        box-shadow: 0 0 0 .25rem rgba(13,110,253,.25);
    }
    .form-control[aria-label="Search"] {
        height: 32px!important;       /* ارتفاع کمتر */
        font-size: 14px;    /* سایز فونت کوچکتر */
        padding: 3px 8px;   /* کاهش پدینگ */
    }
    td{
        font-size: 0.75rem;
    }
    .dropdown-item:hover{
        background-color: #0D6EFD;
        color: #fff;
    }

    @media(max-width: 768px) {
        .label-style {
            font-size: 0.95rem;
        }
        .card {
            padding: 15px;
        }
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
    <h3><i class="fa-solid fa-pen-nib"></i>  ثبت سئوالات آزمون</h3>

    <div class="card-body">
        <form action="/admin/soal/add" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-5">
                    <label for="" class="label-style">نوع آزمون</label>
                    <select class="form-control selectpicker" data-live-search="true" name="no_azmon" id="">
                        <option value="" selected>لطفا نوع آزمون را انتخاب کنید</option>
                        <option value="1" @if($editSoal && $editSoal->no_azmon == 1) selected @else '' @endif>آزمون تخصصی</option>
                        <option value="2" @if($editSoal && $editSoal->no_azmon == 2) selected @else '' @endif>اطلاعات عمومی</option>
                        <option value="3" @if($editSoal && $editSoal->no_azmon == 3) selected @else '' @endif>زبان انگلیسی</option>
                        <option value="4" @if($editSoal && $editSoal->no_azmon == 4) selected @else '' @endif>احکام و معارف اسلامی</option>
                        <option value="5" @if($editSoal && $editSoal->no_azmon == 5) selected @else '' @endif>هوش و استعداد</option>
                        <option value="6" @if($editSoal && $editSoal->no_azmon == 6) selected @else '' @endif>ادبیات فارسی</option>
                    </select>
                    @error('no_azmon')
                        <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror
                </div >
                <div class="col-lg-5 col-md-5">
                    <label for="" class="label-style">نوع سئوال</label>
                    <select class="form-select" name="no_soal" id="">
                        <option value="" selected>لطفا نوع سئوال را انتخاب کنید</option>
                        <option value="1" @if($editSoal && $editSoal->no_soal == 1) selected @else '' @endif>تستی</option>
                        <option value="2" @if($editSoal && $editSoal->no_soal == 2) selected @else '' @endif>یک کلمه ای</option>
                    </select>
                    @error('no_soal')
                        <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-5">
                    <label for="" class="label-style">عنوان سئوال </label>
                    @if($editSoal)
                    <textarea class="textArea form-control" name="onvan_soal" id="" >{{$editSoal->onvan_soal}}</textarea>
                    @else
                    <textarea class="textArea form-control" name="onvan_soal" id="" ></textarea>
                    @error('onvan_soal')
                        <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror
                    @endif
                    <label for="" class="label-style">زمان سئوال</label>
                    @if($editSoal)
                    <input class="form-control" name="time_soal" type="text" value="{{ $editSoal->time_soal }}">
                    @else
                    <input class="form-control" name="time_soal" type="text">
                    @error('time_soal')
                        <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror
                    @endif
                    <label for="" class="label-style">سطح سوال  </label>
                     <select class="form-select" name="sath_azmon" id="">
                        <option value="">لطفا سطح سوال  را انتخاب کنید</option>
                        <option value="1" @if($editSoal && $editSoal->sath_azmon == 1) selected @else '' @endif>آسان</option>
                        <option value="2" @if($editSoal && $editSoal->sath_azmon == 2) selected @else '' @endif>متوسط</option>
                        <option value="3" @if($editSoal && $editSoal->sath_azmon == 3) selected @else '' @endif>سخت</option>
                        <option value="4" @if($editSoal && $editSoal->sath_azmon == 4) selected @else '' @endif>خیلی سخت</option>
                    </select>
                    @error('sath_azmon')
                        <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror
                </div>
                <div class="col-lg-5 col-md-5">
                    <label for="" class="label-style">پاسخ صحیح </label>
                    @if($editSoal)
                    <input class="form-control" name="javab_darest" type="text" value="{{ $editSoal->javab_darest }}">
                    @else
                    <input class="form-control" name="javab_darest" type="text">
                    @error('javab_darest')
                        <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror
                    @endif
                    <label for="" class="label-style">پاسخ غلط </label>
                    @if($editSoal)
                    <input class="form-control" name="javab_ghalt_one" type="text" value="{{ $editSoal->javab_ghalt_one }}">
                    @else
                    <input class="form-control" name="javab_ghalt_one" type="text">
                    @error('javab_ghalt_one')
                        <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror
                    @endif
                    <label for="" class="label-style">پاسخ غلط </label>
                    @if($editSoal)
                    <input class="form-control" name="javab_ghalt_two" type="text" value="{{ $editSoal->javab_ghalt_two }}">
                    @else
                    <input class="form-control" name="javab_ghalt_two" type="text">
                    @error('javab_ghalt_two')
                        <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror
                    @endif
                    <label for="" class="label-style">پاسخ غلط </label>
                    @if($editSoal)
                    <input class="form-control" name="javab_ghalt_three" type="text" value="{{ $editSoal->javab_ghalt_three }}">
                    @else
                    <input class="form-control" name="javab_ghalt_three" type="text">
                    @error('javab_ghalt_three')
                        <small class="bg-danger text-muted" style="border-radius: 0.6rem;font-size: 0.8rem">خطا: {{$message}}</small>
                    @enderror
                    @endif

                    @if($editSoal)
                        <input type="hidden" name="id" value="{{ $editSoal->id }}">
                    @endif
                </div>
            </div>

            <div class="row justify-content-center mt-3">
                <div class="col-lg-5 col-md-5 text-center">
                    @if($editSoal)
                    <button class="btn btn-success w-100"> ویرایش سئوال</button>
                    @else
                    <button class="btn btn-success w-100">ثبت سئوال</button>
                    @endif
                </div>
            </div>


        </form>
    </div>

    <h3 class="mt-2"><i class="fa-solid fa-paperclip"></i>  مدیریت سئوالات آزمون</h3>

    <div class="card-body">
        <table class="table table-bordered text-center table-hover table-responsive" id="table">
            <thead class="table-dark text-center mt-3">
                <tr class="text-center">
                  <th>ردیف</th>
                  <th>عنوان سئوال</th>
                  <th>پاسخ صحیح</th>
                  <th>پاسخ غلط یک</th>
                  <th> پاسخ غلط دو</th>
                  <th>پاسخ غلط سه</th>
                  <th>سطح آزمون</th>
                  <th>نوع سئوال</th>
                  <th>نوع آزمون</th>
                </tr>
            </thead>
            <tbody>
                @foreach($soals as $key => $soal)       
                    <tr>
                      <td>{{$key+1}}</td>
                      <td>{{$soal->onvan_soal}}</td>
                      <td>{{$soal->javab_darest}}</td>
                      <td>{{$soal->javab_ghalt_one}}</td>
                      <td>{{$soal->javab_ghalt_two}}</td>
                      <td>{{$soal->javab_ghalt_three}}</td>
                      <td>{{$soal->sath_azmon}}</td>
                      <td>{{$soal->no_soal}}</td>
                      <td style="white-space: nowrap;">
                        <a href="/admin/soal/edit/{{ $soal->id }}" class="btn btn-primary eBtn text-light" id="btn-show" style="font-size: 0.8rem;flex-wrap: nowrap">ویرایش</a>
                        <a href="/admin/soal/delete/{{ $soal->id }}" class="btn btn-danger eBtn text-light" id="btn-show" style="font-size: 0.8rem;flex-wrap: nowrap"> حذف</a>
                      </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="row justify-content-center mt-3">
            <div class="col-lg-8 col-md-5 text-center">
               <form action="" method="">
                    <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                        <a class="btn btn-success mt-2" for="soal1">دریافت فایل اکسل نمونه</a>
                        <label class="btn btn-success mt-2" for="soal">آپلود فایل اکسل سئوالات</label>
                        <input name="excel_file" id="soal" type="file" class="d-none" accept=".xlsx, .xls">
                    </div>
               </form>
            </div>
        </div>
    </div>

</div>
@endsection
@section('script')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
        <script>$('.selectpicker').selectpicker();</script>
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
        {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
        <script>$('.selectpicker').selectpicker();</script> --}}
@endsection