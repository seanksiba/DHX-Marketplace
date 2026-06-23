document.addEventListener("DOMContentLoaded", () => {
    const openMenuBtn = document.getElementById("openMenuBtn");
    const closeMenuBtn = document.getElementById("closeMenuBtn");
    const mobileDrawer = document.getElementById("mobileDrawer");

    if (openMenuBtn && mobileDrawer) {
        openMenuBtn.addEventListener("click", () => {
            mobileDrawer.classList.add("active");
            mobileDrawer.setAttribute("aria-hidden", "false");
            document.body.style.overflow = "hidden";
        });
    }

    if (closeMenuBtn && mobileDrawer) {
        closeMenuBtn.addEventListener("click", () => {
            mobileDrawer.classList.remove("active");
            mobileDrawer.setAttribute("aria-hidden", "true");
            document.body.style.overflow = "";
        });
    }

    const scrollToTopBtn = document.getElementById("scrollToTopBtn");
    if (scrollToTopBtn) {
        scrollToTopBtn.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
        scrollToTopBtn.addEventListener("keydown", (e) => {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: "smooth" });
            }
        });
    }
});
