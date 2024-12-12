import "./bootstrap";
import "preline";

import Swiper from "swiper/bundle";

jQuery(document).ready(function ($) {
    $("body").floatingSocialShare({
        buttons: ["facebook", "twitter", "linkedin", "whatsapp"],
        text: "share with:",
    });
});

function openChat() {
    document.getElementById("_proprofs_trk_main_header_").click();
}

document.addEventListener("livewire:navigated", () => {
    window.HSStaticMethods.autoInit();

    const heroSlider = new Swiper(".hero-slider", {
        loop: true,
        effect: "fade",
        allowTouchMove: false,

        autoplay: {
            delay: 7000,
            disableOnInteraction: true,
        },

        // If we need pagination
        pagination: {
            clickable: true,
            el: ".swiper-pagination",
        },

        // Navigation arrows
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });

    const expertTeamSwiper = new Swiper(".expert-team-slider", {
        loop: true,
        slidesPerView: 2,
        spaceBetween: 10,

        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },

        breakpoints: {
            768: {
                slidesPerView: 4,
                spaceBetween: 20,
            },
            1024: {
                slidesPerView: 5,
                spaceBetween: 40,
            },
        },

        // If we need pagination
        pagination: {
            clickable: true,
            el: ".swiper-pagination",
        },
    });

    const featuredPostwiper = new Swiper(".featured-posts-slider", {
        // loop: true,
        slidesPerView: 1,
        spaceBetween: 10,
        allowTouchMove: false,

        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },

        breakpoints: {
            768: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 40,
            },
        },

        // If we need pagination
        pagination: {
            clickable: true,
            el: ".swiper-pagination",
        },
    });

    const testimonialSwiper = new Swiper(".testimonial-slider", {
        loop: true,

        autoplay: {
            delay: 7000,
            disableOnInteraction: true,
        },

        // If we need pagination
        pagination: {
            clickable: true,
            el: ".swiper-pagination",
        },

        // Navigation arrows
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });

    const videotestimonialSwiper = new Swiper(".video-testimonial-slider", {
        loop: true,
        // allowTouchMove: false,
        autoplay: {
            delay: 7000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },

        // If we need pagination
        pagination: {
            clickable: true,
            el: ".swiper-pagination",
        },

        // Navigation arrows
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });

    jQuery(document).ready(function ($) {
        $("body").floatingSocialShare({
            buttons: ["facebook", "twitter", "linkedin", "whatsapp"],
            text: "share with:",
        });
    });
});
