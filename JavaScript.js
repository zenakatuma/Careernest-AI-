
const careerForm = document.getElementById("careerForm");
const result = document.getElementById("result");

careerForm.addEventListener("submit", async function(event) {
    event.preventDefault();

    const formData = new FormData();

    formData.append(
        "education",
        document.getElementById("education").value
    );

    formData.append(
        "skills",
        document.getElementById("skills").value
    );

    formData.append(
        "interests",
        document.getElementById("interests").value
    );

    formData.append(
        "experience",
        document.getElementById("experience").value
    );

    result.innerHTML = "Analyzing your information...";

    try {
        const response = await fetch("recommend.php", {
            method: "POST",
            body: formData
        });

        const data = await response.json();

        if (!data.success) {
            result.textContent = data.message;
            return;
        }

        result.innerHTML = `
            <h2>Your Career Recommendations</h2>
            <ul>
                ${data.recommended_careers.map(career =>
                    `<li>${career}</li>`
                ).join("")}
            </ul>
            <p>${data.message}</p>
        `;

    } catch (error) {
        result.textContent =
            "Unable to connect to the server. Please try again.";
    }
});
