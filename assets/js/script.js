document.addEventListener("DOMContentLoaded", function () {

    /* ===============================
       📌 MENU BURGER MOBILE
    =============================== */
    const burger = document.querySelector(".burger");
    const navMenu = document.querySelector(".navbar ul");

    if (burger && navMenu) {
        burger.addEventListener("click", () => {
            burger.classList.toggle("active");
            navMenu.classList.toggle("active"); // plus cohérent que "show"
        });
    } else {
        console.warn("❌ Burger ou menu introuvable dans le DOM.");
    }

    /* ===============================
       📌 HEADER STICKY / SCROLL
    =============================== */
    const header = document.querySelector(".site-header");

    if (header) {
        // Initial sticky
        header.classList.add("sticky");

        window.addEventListener("scroll", () => {
            if (window.scrollY > 50) {
                header.classList.add("scrolled");
            } else {
                header.classList.remove("scrolled");
            }
        });
    }

    /* ===============================
       🔐 FORCE DU MOT DE PASSE
    =============================== */
    const passwordInput = document.getElementById("mot_de_passe");
    const strengthBar = document.getElementById("strength-bar");
    const strengthText = document.getElementById("strength-text");

    if (passwordInput && strengthBar && strengthText) {
        passwordInput.addEventListener("input", () => {
            const val = passwordInput.value;
            let strength = 0;

            if (val.length >= 8) strength++;
            if (/[A-Z]/.test(val)) strength++;
            if (/\d/.test(val)) strength++;
            if (/[\W_]/.test(val)) strength++;

            switch (strength) {
                case 0:
                    strengthBar.style.width = "0%";
                    strengthBar.style.background = "transparent";
                    strengthText.textContent = "";
                    break;
                case 1:
                    strengthBar.style.width = "25%";
                    strengthBar.style.background = "red";
                    strengthText.textContent = "Très faible";
                    strengthText.style.color = "red";
                    break;
                case 2:
                    strengthBar.style.width = "50%";
                    strengthBar.style.background = "orange";
                    strengthText.textContent = "Moyen";
                    strengthText.style.color = "orange";
                    break;
                case 3:
                    strengthBar.style.width = "75%";
                    strengthBar.style.background = "blue";
                    strengthText.textContent = "Bon";
                    strengthText.style.color = "blue";
                    break;
                case 4:
                    strengthBar.style.width = "100%";
                    strengthBar.style.background = "green";
                    strengthText.textContent = "Excellent";
                    strengthText.style.color = "green";
                    break;
            }
        });
    }
});
