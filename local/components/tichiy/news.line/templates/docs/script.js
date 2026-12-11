document.addEventListener("DOMContentLoaded", function () {
    (() => {
        lightGallery(document.getElementById("lightgallery"), {
            selector: ".docs__item-image",
            speed: 500,
            plugins: [lgThumbnail],
            exThumbImage: 'data-external-thumb-image',
            download: false,
            counter: false,
            mode: "lg-fade",
        });
    })();
})