let btns = document.querySelectorAll('.eBtn');
let btn2 = document.querySelector('#btn2');
let overlay = document.querySelector('#overlay');

btns.forEach(function(btn){
    btn.addEventListener('click' , function(e){
        const userId = btn.getAttribute('data-id');
        const overlay = document.getElementById(`overlay-${userId}`);
        overlay.style.display = 'flex'; 
    })
})


 let closeButtons = document.querySelectorAll('.btn-danger#m-btn2, #btn2'); // یا فقط کلاس خاص بده
closeButtons = document.querySelectorAll('#btn2'); // در کد تو همه id="btn2" هستن، ولی باید اصلاح بشه
    closeButtons.forEach(function(closeBtn) {
        closeBtn.addEventListener('click', function(e) {
            const overlay = e.target.closest('.overlay');
            overlay.style.display = 'none';
        });
    });

    // بستن با کلیک روی زمینه تاریک
    let overlays = document.querySelectorAll('.overlay');
    overlays.forEach(function(overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                overlay.style.display = 'none';
            }
        });
    });
