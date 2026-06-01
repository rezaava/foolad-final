let btnEdu = document.querySelector("#edu");
let btnWork = document.querySelector("#work");
let btnSkill = document.querySelector("#skill");
let btnAchev = document.querySelector("#achev");
let btnPhysical = document.querySelector("#physical");
let btnInter = document.querySelector("#inter");

let divEdu = document.querySelector("#div-edu");
let divWork = document.querySelector("#div-work");
let divSkill = document.querySelector("#div-skill");
let divAchev = document.querySelector("#div-achev");
let divPhysical = document.querySelector("#div-physical");
let divInter = document.querySelector("#div-inter");

let edu = true;
btnEdu.addEventListener("click", function () {
    if (edu) {
        btnEdu.classList.add("active");
        divEdu.style.display = "block";
        edu = false;
    } else {
        btnEdu.classList.remove("active");
        divEdu.style.display = "none";
        edu = true;
    }
});

let work = true;
btnWork.addEventListener("click", function () {
    if (work) {
        btnWork.classList.add("active");
        divWork.style.display = "block";
        work = false;
    } else {
        btnWork.classList.remove("active");
        divWork.style.display = "none";
        work = true;
    }
});

let skill = true;
btnSkill.addEventListener("click", function () {
    if (skill) {
        btnSkill.classList.add("active");
        divSkill.style.display = "block";
        skill = false;
    } else {
        btnSkill.classList.remove("active");
        divSkill.style.display = "none";
        skill = true;
    }
});

let achev = true;
btnAchev.addEventListener("click", function () {
    if (achev) {
        btnAchev.classList.add("active");
        divAchev.style.display = "block";
        achev = false;
    } else {
        btnAchev.classList.remove("active");
        divAchev.style.display = "none";
        achev = true;
    }
});

let physical = true;
btnPhysical.addEventListener("click", function () {
    if (physical) {
        btnPhysical.classList.add("active");
        divPhysical.style.display = "block";
        physical = false;
    } else {
        btnPhysical.classList.remove("active");
        divPhysical.style.display = "none";
        physical = true;
    }
});

let inter = true;
btnInter.addEventListener("click", function () {
    if (inter) {
        btnInter.classList.add("active");
        divInter.style.display = "block";
        inter = false;
    } else {
        btnInter.classList.remove("active");
        divInter.style.display = "none";
        inter = true;
    }
});
