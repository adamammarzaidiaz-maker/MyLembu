window.addEventListener("DOMContentLoaded", () => {
    const modeToggleBtn = document.getElementById("modeToggleBtn");
    const body = document.body;

    // 1. Semak jika pengguna sudah pilih Dark Mode sebelum ini
    if (localStorage.getItem("portfolioTheme") === "dark") {
        body.classList.add("dark-mode");
        if (modeToggleBtn) {
            modeToggleBtn.textContent = "☀️ Light Mode";
        }
    }

    // 2. Fungsi Tukar Dark Mode / Light Mode apabila butang diklik
    if (modeToggleBtn) {
        modeToggleBtn.addEventListener("click", () => {
            body.classList.toggle("dark-mode");

            if (body.classList.contains("dark-mode")) {
                modeToggleBtn.textContent = "☀️ Light Mode";
                localStorage.setItem("portfolioTheme", "dark");
            } else {
                modeToggleBtn.textContent = "🌙 Dark Mode";
                localStorage.setItem("portfolioTheme", "light");
            }
        });
    }

    // 3. Pengesahan Borang Hubungi (Contact Form)
    const contactForm = document.getElementById("portfolioContactForm");
    if (contactForm) {
        contactForm.addEventListener("submit", function (event) {
            event.preventDefault();

            const name = document.getElementById("senderName").value.trim();
            const email = document.getElementById("senderEmail").value.trim();
            const message = document.getElementById("senderMessage").value.trim();
            const feedback = document.getElementById("formFeedback");

            if (name === "" || email === "" || message === "") {
                feedback.style.color = "#ef4444";
                feedback.textContent = "Please fill in all required fields before submitting.";
                return;
            }

            feedback.style.color = "#10b981";
            feedback.textContent = `Thank you, ${name}! Your message has been recorded for Muhammad Hail Amirullah.`;
            contactForm.reset();
        });
    }
});