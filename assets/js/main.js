jQuery(function ($) {
  var $headingRevealElements = $("h1, h2").filter(function () {
    return !$(this).is("[data-reveal]");
  });

  $headingRevealElements.addClass("ltc-reveal-heading");

  var $revealElements = $("[data-reveal], .ltc-reveal-heading");

  if ("IntersectionObserver" in window) {
    var observer = new IntersectionObserver(
      function (entries) {
        $.each(entries, function (_, entry) {
          if (entry.isIntersecting) {
            $(entry.target).addClass("visible");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.16 }
    );

    $revealElements.each(function () {
      observer.observe(this);
    });
  } else {
    $revealElements.addClass("visible");
  }

  var $slots = $(".ltc-booking-slot");
  var $ltcSelectedSlot = $("#ltc-selectedSlot");

  $slots.on("click", function () {
    $slots.removeClass("active");
    $(this).addClass("active");

    if ($ltcSelectedSlot.length) {
      $ltcSelectedSlot.val($(this).data("slot"));
    }
  });

  var $testimonialSlider = $(".ltc-testimonial-slider");

  if ($testimonialSlider.length && $.fn.owlCarousel) {
    $testimonialSlider.owlCarousel({
      loop: true,
      margin: 24,
      nav: false,
      dots: true,
      autoplay: true,
      autoplayTimeout: 5000,
      autoplayHoverPause: true,
      responsive: {
        0: {
          items: 1,
        },
        768: {
          items: 2,
        },
        1200: {
          items: 3,
        },
      },
    });
  }
});
