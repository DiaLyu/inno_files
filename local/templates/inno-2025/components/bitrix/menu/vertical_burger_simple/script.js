document.addEventListener("DOMContentLoaded", function () {
    const div = document.querySelector( '.header--catalog');

    document.addEventListener("click", function (e) {
        var el = e.target.closest('.header--catalog-but')

        const withinBoundaries = e.composedPath().includes(div);
        if (!withinBoundaries ) {
            document.querySelector('.header--catalog').classList.remove('active')
        }

        if(!!el){
            let parent = el.closest('.header--catalog')

            if(parent.classList.contains('active')){
                parent.classList.remove('active')
            }else{
                parent.classList.add('active')
            }
        }
    })
})