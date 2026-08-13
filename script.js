document.addEventListener("DOMContentLoaded", () => {
    
    // --- 1. Interactive Water Tracker Logic ---
    let currentWater = 1.75; // Starting value in Liters
    const goalWater = 2.5;    // Target goal in Liters
    
    const addWaterBtn = document.getElementById("addWaterBtn");
    const waterDisplay = document.getElementById("waterDisplay");
    
    if (addWaterBtn && waterDisplay) {
        addWaterBtn.addEventListener("click", () => {
            if (currentWater < goalWater) {
                currentWater = Math.min(goalWater, currentWater + 0.25);
                waterDisplay.innerText = `${currentWater.toFixed(2)} / ${goalWater} L`;
                
                if (currentWater >= goalWater) {
                    alert("🎉 Hydration Hero Unlocked! You hit your daily water goal!");
                }
            } else {
                alert("💧 You have already reached your daily hydration goal!");
            }
        });
    }

    // --- 2. Contact Form Client-Side Validation ---
    const contactForm = document.getElementById("contactForm");
    if (contactForm) {
        contactForm.addEventListener("submit", (e) => {
            let valid = true;

            const name = document.getElementById("fullname").value.trim();
            const email = document.getElementById("email").value.trim();
            const message = document.getElementById("message").value.trim();

            // Clear previous error messages
            document.getElementById("nameError").innerText = "";
            document.getElementById("emailError").innerText = "";
            document.getElementById("messageError").innerText = "";

            // Full Name Validation
            if (name === "") {
                document.getElementById("nameError").innerText = "Full name is required.";
                valid = false;
            }

            // Email Regex Validation
            const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
            if (!emailPattern.test(email)) {
                document.getElementById("emailError").innerText = "Please enter a valid email address.";
                valid = false;
            }

            // Message Validation
            if (message === "") {
                document.getElementById("messageError").innerText = "Please enter your message.";
                valid = false;
            }

            // Prevent form submission if any field is invalid
            if (!valid) {
                e.preventDefault();
            }
        });
    }
});