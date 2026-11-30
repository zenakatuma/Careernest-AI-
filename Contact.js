
const contactForm = document.getElementById("contactForm");
const contactResult = document.getElementById("contactResult");

contactForm.addEventListener("submit", function(event) {
    event.preventDefault();

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const subject = document.getElementById("subject").value.trim();
    const message = document.getElementById("message").value.trim();

    if (!name || !email || !subject || !message) {
        contactResult.textContent =
            "Please fill in all fields.";
        return;
    }

    contactResult.textContent =
        "Thank you, " + name +
        "! Your message has been checked successfully. " +
        "Message sending is not connected yet.";

    contactForm.reset();
});
