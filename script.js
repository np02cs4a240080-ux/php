// Function to load the selected task in the iframe
function loadTask(url) {
    const frame = document.getElementById("taskFrame");
    frame.src = url;
}

// Optional: You can highlight the active button
const buttons = document.querySelectorAll("#menu button");
buttons.forEach(btn => {
    btn.addEventListener("click", function() {
        buttons.forEach(b => b.style.background = "#3498db"); // reset
        this.style.background = "#2980b9"; // active
    });
});
