document.addEventListener("DOMContentLoaded", function() {
    var revealElements = document.querySelectorAll("[data-corp4-reveal]");

    if ("IntersectionObserver" in window) {
        var observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("visible");
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.1, rootMargin: "0px 0px -50px 0px" }
        );

        revealElements.forEach(function (el) {
            observer.observe(el);
        });
    } else {
        revealElements.forEach(function (el) {
            el.classList.add("visible");
        });
    }

    if (typeof jQuery !== 'undefined' && jQuery.fn.owlCarousel) {
        var $testimonialSlider = jQuery(".corp4-testimonial-slider");
        if ($testimonialSlider.length) {
            $testimonialSlider.owlCarousel({
                loop: true,
                margin: 20,
                nav: false,
                dots: true,
                autoplay: true,
                autoplayTimeout: 6000,
                autoplayHoverPause: true,
                responsive: {
                    0: { items: 1 },
                    768: { items: 2 },
                    1200: { items: 3 }
                }
            });
        }
    }
});
