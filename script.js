// Dark mode toggle
document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.getElementById("darkModeToggle");
    toggle.addEventListener("click", () => {
        document.body.classList.toggle("dark");
    });

    // Dynamic text example
    const dynamicText = document.getElementById("dynamicText");
    if (dynamicText) {
        setTimeout(() => {
            dynamicText.textContent = "✨ This text was updated with JavaScript!";
        }, 2000);
    }
});