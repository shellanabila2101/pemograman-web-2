document.addEventListener("DOMContentLoaded", () => {
  // Konfirmasi sebelum menghapus data
  const confirmLinks = document.querySelectorAll("[data-confirm]");
  confirmLinks.forEach((link) => {
    link.addEventListener("click", (e) => {
      const pesan = link.getAttribute("data-confirm") || "Yakin ingin menghapus data ini?";
      if (!window.confirm(pesan)) {
        e.preventDefault();
      }
    });
  });

  // Smooth scroll untuk anchor link di halaman depan
  const anchorLinks = document.querySelectorAll('a[href^="#"]');
  anchorLinks.forEach((anchor) => {
    anchor.addEventListener("click", (e) => {
      const targetId = anchor.getAttribute("href");
      if (targetId && targetId.length > 1) {
        const targetEl = document.querySelector(targetId);
        if (targetEl) {
          e.preventDefault();
          targetEl.scrollIntoView({ behavior: "smooth", block: "start" });
        }
      }
    });
  });
});
