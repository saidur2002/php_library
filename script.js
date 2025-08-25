document.addEventListener("DOMContentLoaded", () => {
  document.body.classList.add("fade-in");

  // Smooth fade-out on internal navigation
  document.querySelectorAll("a, button.linklike, .btn, .btn-outline").forEach(el => {
    el.addEventListener("click", (e) => {
      const href = el.getAttribute("href");
      const isFormButton = el.tagName === "BUTTON" && el.closest("form");
      if (href && (href.endsWith(".php") || href.endsWith(".html")) && !href.startsWith("http")) {
        e.preventDefault();
        document.body.classList.remove("fade-in");
        document.body.classList.add("fade-out");
        setTimeout(() => window.location.href = href, 400);
      } else if (isFormButton) {
        document.body.classList.remove("fade-in");
        document.body.classList.add("fade-out");
      }
    });
  });
});

