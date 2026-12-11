document.addEventListener("DOMContentLoaded", () => {
    const gallery = document.getElementById("lightgallery");
    if (!gallery) return;

    lightGallery(gallery, {
        selector: ".docs__item-image",
        speed: 500,
        plugins: [lgThumbnail],
        exThumbImage: 'data-external-thumb-image',

        download: false,
        counter: false,
        mode: "lg-fade",

        backdropDuration: 400
    });
});