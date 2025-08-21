// Wait for the DOM to load
document.addEventListener("DOMContentLoaded", function() {

    // Smooth scroll for anchor links
    const links = document.querySelectorAll("nav a[href^='#']");
    links.forEach(link => {
        link.addEventListener("click", function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute("href"));
            if(target){
                target.scrollIntoView({ behavior: "smooth" });
            }
        });
    });

    // Highlight active menu item on scroll
    const sections = document.querySelectorAll("section");
    const navLinks = document.querySelectorAll("nav a");

    window.addEventListener("scroll", () => {
        let current = "";
        sections.forEach(section => {
            const sectionTop = section.offsetTop - 60;
            if(scrollY >= sectionTop) {
                current = section.getAttribute("id");
            }
        });

        navLinks.forEach(link => {
            link.classList.remove("active");
            if(link.getAttribute("href") === "#" + current) {
                link.classList.add("active");
            }
        });
    });

    // Form validation for registration
    const registerForm = document.querySelector("form[action='backend/register.php']");
    if(registerForm) {
        registerForm.addEventListener("submit", function(e){
            const password = this.password.value;
            if(password.length < 6){
                alert("Password must be at least 6 characters!");
                e.preventDefault();
            }
        });
    }

    // Form validation for login
    const loginForm = document.querySelector("form[action='backend/login.php']");
    if(loginForm) {
        loginForm.addEventListener("submit", function(e){
            const email = this.email.value;
            if(!email.includes("@")){
                alert("Please enter a valid email address!");
                e.preventDefault();
            }
        });
    }

});
