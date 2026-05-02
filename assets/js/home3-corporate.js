document.addEventListener("DOMContentLoaded", function() {
    var revealElements = document.querySelectorAll("[data-corp3-reveal]");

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
        var $testimonialSlider = jQuery(".corp3-testimonial-slider");
        if ($testimonialSlider.length) {
            $testimonialSlider.owlCarousel({
                loop: true,
                margin: 30,
                nav: false,
                dots: true,
                autoplay: true,
                autoplayTimeout: 7000,
                autoplayHoverPause: true,
                responsive: {
                    0: { items: 1 },
                    992: { items: 2 }
                }
            });
        }
    }
});
