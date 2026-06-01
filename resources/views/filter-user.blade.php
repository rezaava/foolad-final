@extends('layout.master')

@section('onvan')
انتخاب شرایط برای گزینش
@endsection

@section('title')
انتخاب شرایط برای گزینش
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

/* فرم اصلی */
form {
    display: grid;
    grid-template-columns: 1fr;
    gap: 15px;
}

/* گروه inline */
.inline-group {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 10px;
}

.inline-group label {
    display: flex;
    align-items: center;
    gap: 5px;
    font-weight: normal;
    cursor: pointer;
}

/* radio و checkbox کمی بزرگتر */
input[type="radio"], input[type="checkbox"] {
    transform: scale(1.1);
    cursor: pointer;
}

/* فیلدهای متنی */
input[type="text"] {
    width: 100%;
    height: 40px;
    padding: 8px;
    border-radius: 8px;
    border: 1px solid var(--border-accent);
    font-size: 15px;
    box-sizing: border-box;
}

/* دکمه */
button {
    padding: 12px;
    background-color: var(--btn);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s;
}

button:hover {
    background-color: var(--hover);
}
.text-inputs-row {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

.text-inputs-row > div {
    flex: 1 1 calc(50% - 15px); /* دو تا در هر ردیف */
}

/* Responsive */
@media (max-width: 700px) {
    .inline-group {
        flex-direction: column;
        gap: 10px;
    }
    .text-inputs-row > div {
        flex: 1 1 100%;
    }
}
</style>
@endsection

@section('main')
<div class="card">
    <h3><i class="fa-solid fa-sliders-h"></i> شرایط عمومی استخدام</h3>
    <small class="bg-warning text-dark p-1 w-100 text-center mb-3" style="border-radius: 1rem"> توجه: لطفاً گزینه‌هایی که نیاز دارید را علامت بزنید؛ در غیر این صورت، تمام موارد این عنوان به صورت پیش‌فرض اعمال خواهد شد. </small>
    <form action="/admin/add/filter" method="POST">
        @csrf
        <!-- گروه compact -->
        <div class="inline-group">
            <strong>متقاضیان:</strong>
            <label><input type="radio" name="gender1" value="1" > مرد</label>
            <label><input type="radio" name="gender2" value="2"> زن</label>
            <strong>حذف شوند.</strong>
        </div>

        <div class="inline-group">
            <strong>متقاضیان:</strong>
            <label><input type="radio" name="marriage1" value="1"> مجرد</label>
            <label><input type="radio" name="marriage2" value="2"> متاهل</label>
            <strong>حذف شوند.</strong>
        </div>

        <div class="inline-group">
            <strong>افراد با مذهب:</strong>
            <label><input type="checkbox" name="religion1" value="1"> اسلام</label>
            <label><input type="checkbox" name="religion2" value="2"> زرتشت</label>
            <label><input type="checkbox" name="religion3" value="3"> مسیحیت</label>
            <strong>حذف شوند.</strong>
        </div>

        <div class="inline-group">
            <strong> افراد با مدرک تحصیلی :</strong>
            <label><input type="checkbox" name="degree1" value="1"> بی سواد</label>
            <label><input type="checkbox" name="degree1" value="2"> سیکل</label>
            <label><input type="checkbox" name="degree2" value="3"> دیپلم</label>
            <label><input type="checkbox" name="degree2" value="4"> فوق دیپلم</label>
            <label><input type="checkbox" name="degree3" value="5"> کارشناسی</label>
            <label><input type="checkbox" name="degree4" value="6"> کارشناسی ارشد</label>
            <label><input type="checkbox" name="degree5" value="7"> دکترا</label>
            <strong>حذف شوند.</strong>
        </div>

        <div class="inline-group">
            <strong> افراد با وضعیت خدمت:</strong>
            <label><input type="checkbox" name="military1" value="1"> خدمت رفته</label>
            <label><input type="checkbox" name="military2" value="2"> کارت معافیت دارد</label>
            <label><input type="checkbox" name="military3" value="3"> خدمت نرفته</label>
            <strong>حذف شوند.</strong>
        </div>

        <div class="inline-group">
            <strong> افراد با وضعیت جسمانی :</strong>
            <label><input type="checkbox" name="health1" value="1">سالم</label>
            <label><input type="checkbox" name="health2" value="2"> محدودیت حرکت</label>
            <label><input type="checkbox" name="health3" value="3"> محدودیت شنوایی</label>
            <label><input type="checkbox" name="health4" value="4"> محدودیت بینایی</label>
            <label><input type="checkbox" name="health5" value="5"> محدودیت گفتاری</label>
            <strong>حذف شوند.</strong>
        </div>

        <div class="inline-group">
            <strong>    متقاضیان با سن :</strong>
            <label><input type="radio" name="" value="1"> کمتر</label>
            <label><input type="radio" name="" value="2"> بیشتر</label>
            <input type="text" name="" class="form-control m-0" style="width: 20%" placeholder="از سن مورد نظر">
            <strong>حذف شوند.</strong>
        </div>

        <div class="inline-group">
            <strong>معدل های :</strong>
            <label><input type="radio" name="" value="1"> کمتر</label>
            <label><input type="radio" name="" value="2"> بیشتر</label>
            <input type="text" name="" class="form-control m-0" style="width: 20%;" placeholder="از معدل مورد نظر  ">
            <strong>حذف شوند.</strong>
        </div>

        <div class="inline-group">
            <strong> افراد تحت تکفل :</strong>
            <label><input type="radio" name="" value="1"> کمتر</label>
            <label><input type="radio" name="" value="2"> بیشتر</label>
            <input type="text" name="" class="form-control m-0" style="width: 20%" placeholder="از تعداد نفرات مورد نظر    ">
            <strong>حذف شوند.</strong>
        </div>

        <!-- فیلدهای متنی پایین -->
        <div class="text-inputs-row">
            {{-- <div>
                <label for="ageFrom">متقاضیان با سن</label>
                <input type="text" id="ageFrom" name="age_start" placeholder="بیشترین سن مورد قبول را وارد کنید. ">
            </div> --}}


            {{-- <div>
                <label for="ageTo">بیشترین سن</label>
                <input type="text" id="ageTo" name="age_end" placeholder="بیشترین سن">
            </div> --}}

            {{-- <div>
                <label for="gpa">معدل</label>
                <input type="text" id="gpa" name="score" placeholder="بیشترین مقدار معدل  مورد قبول را وارد کنید.">
            </div>

            <div>
                <label for="dependents">افراد تحت کفالت</label>
                <input type="text" id="dependents" name="people" placeholder="بیشتر تعداد  افراد تحت تکفل را وارد کنید. ">
            </div> --}}

            <div>
                <label for="dependents">ساکن کدوم استان</label>
                <input type="text" id="dependents" name="city" placeholder="اگر بیشتر از یک استان هست  اسم استان ها با کاما از هم جدا شود.">
            </div>
        </div>

        <button type="submit"><i class="fa-solid fa-filter"></i> اعمال فیلتر</button>
    </form>
</div>


@endsection

@section('script')
    @if (session('success'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-start',
            icon: 'success',
            title: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: '#e6ffed',
            color: '#000',
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });
    </script>
@endif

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


