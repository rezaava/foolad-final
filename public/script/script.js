let btnNext2 = document.querySelector('#next2')
let btnNext = document.querySelector('#next')
let btnPrev2 = document.querySelector('#prev2')
let btnNext22 = document.querySelector('#next1')
let btnPrev = document.querySelector('#prev')
let progressEl = document.querySelector('.progress-bar-front')
let stepEl = document.querySelectorAll('.step')
let formStep = document.querySelectorAll('.form-step')
let checkbox = document.querySelector('#checkbox');

stepEl.forEach(function(step , index){
    step.addEventListener('click', function(){
        if (!step.classList.contains('disabled')) {
            stepChek = index +1;
            updateProgress();
        }
    });
});

  checkbox.addEventListener('change' , function(){
    if (checkbox.checked) {
      btnNext22.classList.remove('d-none'); // کلاس رو حذف کن
    } else {
      btnNext22.classList.add('d-none'); // دوباره اضافه کن
    }

  })

btnNext.addEventListener('click' , function(){
    stepChek++;
    if(stepChek > stepEl.length){
        stepChek = stepEl.length
    }else{
        updateProgress();
    }
})

btnNext2.addEventListener('click' , function(){
    stepChek++;
    if(stepChek > stepEl.length){
        stepChek = stepEl.length
    }else{
        updateProgress();
    }
})

btnPrev2.addEventListener('click' , function(){
    stepChek--;
    if(stepChek < 1){
        stepChek = 1
    }else{
        updateProgress();
    }
})

btnNext22.addEventListener('click' , function(){
    stepChek++;
    if(stepChek > stepEl.length){
        stepChek = stepEl.length
    }else{
        updateProgress();
    }
})

btnPrev.addEventListener('click' , function(){
    stepChek--;
    if(stepChek < 1){
        stepChek = 1
    }else{
        updateProgress();
    }
})

function updateProgress(){

    stepEl.forEach(function(step , index){
        if( index < stepChek){
            //console.log(index+1);
            step.classList.add('checked')
        }else{
            step.classList.remove('checked')
        }
    })

    formStep.forEach(function(form , index){
        if( index+1 == stepChek){
            form.classList.add('form-step-active')
        }else{
            form.classList.remove('form-step-active')
        }
    })

    let checkNum = document.querySelectorAll('.checked')
    progressEl.style.width = ((checkNum.length-1)/(stepEl.length-1))*100 + '%'

    if(stepChek === 1){
        btnPrev.disabled = true
        btnPrev2.disabled = true
    }else if (stepChek === 9){
        btnPrev.disabled = false
        btnPrev2.disabled = false
        btnNext.disabled = true
        btnNext2.disabled = true
    }else{
        btnPrev.disabled = false
        btnPrev2.disabled = false
        btnNext.disabled = false
        btnNext2.disabled = false
    }
}

let payan_card = document.querySelector('#payan_card')
let payan_card2 = document.querySelector('#payan_card2')

payan_card.addEventListener('change' , function(){
    if(payan_card.value == 2){
        payan_card2.classList.remove('d-none')
    }else{
        payan_card2.classList.add('d-none')
    }
})




// آرایه‌ها برای آپلود و پیش‌نمایش
// لیست آپلودها (هر کدام یک باکس + یک input + یک preview خاص خودش)
const uploadItems = [
    { box: "#box1", input: "#fileInput1", preview: "#preview1" },
    { box: "#box2", input: "#fileInput2", preview: "#preview2" },
    { box: "#box3", input: "#fileInput3", preview: "#preview3" },
    { box: "#box4", input: "#fileInput4", preview: "#preview4" },
    { box: "#box5", input: "#fileInput5", preview: "#preview5" },
    { box: "#box6", input: "#fileInput6", preview: "#preview6" },
    { box: "#box7", input: "#fileInput7", preview: "#preview7" },
    { box: "#box8", input: "#fileInput8", preview: "#preview8" },
    { box: "#box9", input: "#fileInput9", preview: "#preview9" },
    { box: "#box10", input: "#fileInput10", preview: "#preview10" },
    { box: "#box11", input: "#fileInput11", preview: "#preview11" },
    { box: "#box12", input: "#fileInput12", preview: "#preview12" }
];

// تابع پیش‌نمایش مخصوص هر باکس
function showPreview(file, previewSelector) {
    if (file.size > 400 * 1024) {
        alert("حجم فایل باید کمتر از 300 کیلو بایت باشد");
        return;
    }

    const reader = new FileReader();
    reader.onload = (e) => {
        const previewElement = document.querySelector(previewSelector);
        const img = previewElement.querySelector("img");
        if (img) {
            img.src = e.target.result;
        }
        previewElement.style.display = "block";
    };

    reader.readAsDataURL(file);
}

// اجرای تنظیمات برای هر باکس
uploadItems.forEach(item => {
    const box = document.querySelector(item.box);
    const input = document.querySelector(item.input);

    if (!box || !input) {
        console.warn(`Element not found: ${item.box} or ${item.input}`);
        return;
    }

    // کلیک روی باکس → باز شدن input
    box.addEventListener("click", (e) => {
        // جلوگیری از کلیک‌های تکراری روی عناصر فرزند
        if (e.target !== input) {
            input.click();
        }
    });

    // وقتی فایل انتخاب شد
    input.addEventListener("change", (e) => {
        if (e.target.files.length > 0) {
            showPreview(e.target.files[0], item.preview);
        }
    });

    // drag over
    box.addEventListener("dragover", (e) => {
        e.preventDefault();
        box.classList.add("dragover");
    });

    box.addEventListener("dragleave", () => {
        box.classList.remove("dragover");
    });

    // drop
    box.addEventListener("drop", (e) => {
        e.preventDefault();
        box.classList.remove("dragover");

        if (e.dataTransfer.files.length > 0) {
            const file = e.dataTransfer.files[0];
            // ایجاد یک FileList مصنوعی برای input
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            input.files = dataTransfer.files;

            showPreview(file, item.preview);
        }
    });
});

// let textArea22 = document.querySelector('#textArea22')
// let physical = document.querySelector('#physical')

// if (physical) {
//     physical.addEventListener('change' , function(){
//         if(physical.value == 1){
//             textArea22.classList.add('d-none')
//         }else{
//             textArea22.classList.remove('d-none')
//         }
//     })
// }
