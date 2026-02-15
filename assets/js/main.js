// Global Animations & Effects

document.addEventListener("DOMContentLoaded", function() {

    // Fade animations
    document.querySelectorAll('.fade-up').forEach((el, index) => {
        el.style.animationDelay = (index * 0.1) + "s";
    });

    // Button loading effect
    document.querySelectorAll("form").forEach(form => {
        form.addEventListener("submit", function() {
            const btn = form.querySelector("button[type='submit']");
            if(btn){
                btn.innerHTML = "Processing...";
                btn.disabled = true;
            }
        });
    });

});
