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

// function loadTawkTo() {
//     // Add the Tawk.to script
//     var s1 = document.createElement("script"),
//         s0 = document.getElementsByTagName("script")[0];
//     s1.async = true;
//     s1.src = "https://embed.tawk.to/66d57383ea492f34bc0ca917/1i6osmel4";
//     s1.charset = "UTF-8";
//     s1.setAttribute("crossorigin", "*");
//     s0.parentNode.insertBefore(s1, s0);
// }

// document.addEventListener("livewire:navigating", () => {
//     // Remove any existing Tawk.to script
//     var existingScript = document.querySelector(
//         'script[src="https://embed.tawk.to/66d57383ea492f34bc0ca917/1i6osmel4"]'
//     );
//     if (existingScript) {
//         console.log("ss removed");
//         existingScript.remove();
//     }
// });

// Initial load of the Tawk.to script

document.addEventListener("livewire:navigated", () => {
    window.HSStaticMethods.autoInit();
    initFlowbite();
    // loadTawkTo();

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
        loop: true,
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

        // Navigation arrows
        // navigation: {
        //     nextEl: ".swiper-button-next",
        //     prevEl: ".swiper-button-prev",
        // },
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
});
