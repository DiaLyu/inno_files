document.addEventListener("DOMContentLoaded", function () {
    document.addEventListener('click', function (e) {
        var el = e.target.closest('.element--share');

        if (!!el) {
            if (el.classList.contains('--opened')) {
                el.classList.remove('--opened');
            } else {
                el.classList.add('--opened');
            }
        }
    })
})