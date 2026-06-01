let dyin = document.querySelector("#dyin");
let dyin2 = document.querySelector("#dyin2");
let otherReligionInput = document.querySelector("#other-religion");

// گزینه‌های مذهب
let opt1 = dyin2.querySelector('option[value="1"]'); // شیعه
let opt2 = dyin2.querySelector('option[value="2"]'); // سنی
let opt3 = dyin2.querySelector('option[value="3"]'); // کاتولیک
let opt4 = dyin2.querySelector('option[value="4"]'); // پروتستان
let opt5 = dyin2.querySelector('option[value="5"]'); // سایر

function updateReligionFields() {
    let value = dyin.value;

    // ریست اولیه
    dyin2.classList.remove("d-none");
    otherReligionInput.style.display = "none";

    // نمایش همه گزینه‌ها
    opt1.classList.remove("d-none");
    opt2.classList.remove("d-none");
    opt3.classList.remove("d-none");
    opt4.classList.remove("d-none");
    opt5.classList.remove("d-none");

    // جلوگیری از انتخاب قبلی اشتباه
    dyin2.value = "";

    // -----------------------------
    // اگر اسلام → فقط شیعه و سنی
    // -----------------------------
    if (value == "1") {
        opt1.classList.remove("d-none"); // شیعه
        opt2.classList.remove("d-none"); // سنی
        opt3.classList.add("d-none"); // کاتولیک
        opt4.classList.add("d-none"); // پروتستان
        opt5.classList.add("d-none"); // سایر
    }

    // -----------------------------
    // اگر مسیحیت → فقط دو گزینه مسیحی
    // -----------------------------
    if (value == "3") {
        opt1.classList.add("d-none"); // شیعه
        opt2.classList.add("d-none"); // سنی
        opt3.classList.remove("d-none"); // کاتولیک
        opt4.classList.remove("d-none"); // پروتستان
        opt5.classList.remove("d-none"); // سایر
    }

    // -----------------------------
    // اگر زرتشتی → کلاً مذهب مخفی
    // -----------------------------
    if (value == "2") {
        dyin2.classList.add("d-none");
    }

    // -----------------------------
    // اگر سایر → input و مخفی کردن مذهب
    // -----------------------------
    if (value == "4") {
        otherReligionInput.style.display = "block";
        dyin2.classList.add("d-none");
    }
}

document.addEventListener("DOMContentLoaded", function () {
    dyin.addEventListener("change", updateReligionFields);
    document.addEventListener("DOMContentLoaded", updateReligionFields);

    bemeh = document.querySelector("#bemeh");
    work_doc = document.querySelector("#work_doc");
    bemeh.addEventListener("change", function () {
        if (bemeh.value === "3") {
            work_doc.innerHTML =
                 "بارگذاری مدرک بیمه (اجباری)";
        } else if (bemeh.value === "2") {
            work_doc.innerHTML = "بارگذاری مدرک (اختیاری)";
        } else {
            work_doc.innerHTML = "بارگذاری مدرک بیمه (اجباری)";
        }
    });
});
