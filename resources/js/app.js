import "./bootstrap";
import "preline";
import "flowbite";
import { initFlowbite } from "flowbite";

import Swiper from "swiper/bundle";

Livewire.hook("commit", ({ component, commit, respond, succeed, fail }) => {
    succeed(({ snapshot, effect }) => {
        queueMicrotask(() => {
            initFlowbite();
        });
    });
});

document.addEventListener("livewire:navigated", () => {
    window.HSStaticMethods.autoInit();
    initFlowbite();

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
        centeredSlides: true,

        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },

        breakpoints: {
            768: {
                slidesPerView: 4,
                spaceBetween: 10,
            },
            1024: {
                slidesPerView: 5,
                spaceBetween: 10,
            },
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
});
