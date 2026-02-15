document.addEventListener("DOMContentLoaded", function () {

    // ================= OPTION SELECT =================
    document.querySelectorAll(".quiz-option").forEach(option => {
        option.addEventListener("click", function () {

            let parent = this.closest(".quiz-card");
            parent.querySelectorAll(".quiz-option")
                  .forEach(opt => opt.classList.remove("selected"));

            this.classList.add("selected");

            let input = this.querySelector("input");
            if(input) input.checked = true;
        });
    });

    // ================= TIMER =================
    const timer = document.getElementById("quiz-timer");

    if (timer) {
        let timeLeft = parseInt(timer.dataset.time);

        const interval = setInterval(() => {
            timeLeft--;

            let minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;

            timer.textContent = 
                `${minutes}:${seconds < 10 ? "0" : ""}${seconds}`;

            if (timeLeft <= 0) {
                clearInterval(interval);
                document.getElementById("quiz-form").submit();
            }
        }, 1000);
    }

});
