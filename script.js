// Animation au scroll
document.addEventListener("scroll", () => {
    let elements = document.querySelectorAll(".animate__animated");
    elements.forEach(el => {
      let pos = el.getBoundingClientRect().top;
      if (pos < window.innerHeight - 100) {
        el.classList.add("animate__fadeInUp");
      }
    });
  });
  