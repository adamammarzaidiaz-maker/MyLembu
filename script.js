document.documentElement.classList.add('js-scroll-ready');

document.addEventListener('DOMContentLoaded', function () {
    const revealElements = document.querySelectorAll('.reveal-on-scroll');

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1
    });

    revealElements.forEach(el => revealObserver.observe(el));
});
document.addEventListener('DOMContentLoaded', function () {
    // 1. Validasi Saiz Fail Muat Naik (Maksimum 5MB untuk Gambar Lembu & Resit)
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const maxSize = 5 * 1024 * 1024; // 5MB
                if (this.files[0].size > maxSize) {
                    alert('File size exceeds 5MB limit. Please choose a smaller image or PDF.');
                    this.value = '';
                }
            }
        });
    });

    // 2. Validasi Julat Min & Max pada Penapis Katalog (index.php)
    const filterForm = document.querySelector('form[action="index.php"]');
    if (filterForm) {
        filterForm.addEventListener('submit', function (e) {
            const minW = parseFloat(this.querySelector('[name="min_weight"]')?.value);
            const maxW = parseFloat(this.querySelector('[name="max_weight"]')?.value);
            const minP = parseFloat(this.querySelector('[name="min_price"]')?.value);
            const maxP = parseFloat(this.querySelector('[name="max_price"]')?.value);

            if (!isNaN(minW) && !isNaN(maxW) && minW > maxW) {
                e.preventDefault();
                alert('Minimum weight cannot be greater than maximum weight.');
            }
            if (!isNaN(minP) && !isNaN(maxP) && minP > maxP) {
                e.preventDefault();
                alert('Minimum price cannot be greater than maximum price.');
            }
        });
    }
});

// 3. Fungsi Salin Nombor Akaun Bank (Manual Bank Transfer)
function copyAccountNumber() {
    const accElement = document.getElementById('accNo');
    if (accElement) {
        navigator.clipboard.writeText(accElement.innerText.trim()).then(() => {
            alert('Account number copied: ' + accElement.innerText.trim());
        });
    }
}
// 4. Animasi Apabila Skrol ke Bawah (Scroll Reveal Observer)
document.addEventListener('DOMContentLoaded', function () {
    const revealElements = document.querySelectorAll('.reveal-on-scroll');

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target); // Jalankan sekali dengan lancar
            }
        });
    }, {
        threshold: 0.12 // Muncul apabila 12% elemen masuk dalam skrin
    });

    revealElements.forEach(el => revealObserver.observe(el));
});
// 5. Pengawal Dark Mode & Light Mode (Kekal merentas semua halaman)
document.addEventListener('DOMContentLoaded', function () {
    const themeToggleBtn = document.getElementById('themeToggle');
    const savedTheme = localStorage.getItem('mylembu_theme');

    // Terapkan tema yang disimpan sebelum ini
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-mode');
        if (themeToggleBtn) themeToggleBtn.innerHTML = '☀️ Light';
    }

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', function () {
            document.body.classList.toggle('dark-mode');
            const isDark = document.body.classList.contains('dark-mode');
            
            localStorage.setItem('mylembu_theme', isDark ? 'dark' : 'light');
            themeToggleBtn.innerHTML = isDark ? '☀️ Light' : '🌙 Dark';
        });
    }
});