"use strict";


if ($('#p-booth_list').length) {
    $('#p-booth_list').owlCarousel({
        loop: true,
        margin: 20,
        autoplay: true,
        slideTransition: 'linear',
        autoplayTimeout: 0,
        autoplaySpeed: 3000,
        autoplayHoverPause: false,
        responsive:{
            0:{
                items:1
            },
            760:{
                items:3
            },
            1170:{
                items:6
            }
        }
    });
}
