jQuery(function ($) {
  var $revealElements = $("[data-reveal]");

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

  var $slots = $(".booking-slot");
  var $selectedSlot = $("#selectedSlot");

  $slots.on("click", function () {
    $slots.removeClass("active");
    $(this).addClass("active");

    if ($selectedSlot.length) {
      $selectedSlot.val($(this).data("slot"));
    }
  });
});
