
$(window).on("scroll", function () {
  if ($(this).scrollTop() > 10) {
    $("header").addClass("active");
  } else {
    $("header").removeClass("active");
  }
});


document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(trigger => {
  const arrow = trigger.querySelector('.mobile-arrow');
  const target = document.querySelector(trigger.getAttribute('href'));

  target.addEventListener('show.bs.collapse', () => {
    gsap.to(arrow, { rotate: 180, duration: 0.3, ease: "power2.out" });
  });

  target.addEventListener('hide.bs.collapse', () => {
    gsap.to(arrow, { rotate: 0, duration: 0.3, ease: "power2.out" });
  });
});


document.querySelectorAll('.mobile-link').forEach(link => {
  link.addEventListener('click', () => {
    const offcanvasEl = document.getElementById('mobileNav');
    const offcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);
    if (offcanvas) offcanvas.hide();
  });
});

$(window).on("scroll", function () {
  if ($(this).scrollTop() > 100) {
    $("header").addClass("active");
  } else {
    $("header").removeClass("active");
  }
});





