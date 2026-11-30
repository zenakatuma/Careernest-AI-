
const careerForm = document.getElementById("careerForm");
const result = document.getElementById("result");

careerForm.addEventListener("submit", function(event) {
    event.preventDefault();

    const education = document.getElementById("education").value;
    const skills = document.getElementById("skills").value;
    const interests = document.getElementById("interests").value;
    const experience = document.getElementById("experience").value;

    let recommendation = "";

    const userInfo = (education + " " + skills + " " + interests).toLowerCase();

    if (userInfo.includes("computer") ||
        userInfo.includes("technology") ||
        userInfo.includes("programming") ||
        userInfo.includes("networking") ||
        userInfo.includes("it")) {

        recommendation = "IT Support Specialist, Web Developer, Network Technician";

    } else if (userInfo.includes("business") ||
               userInfo.includes("marketing") ||
               userInfo.includes("sales")) {

        recommendation = "Business Assistant, Marketing Officer, Sales Representative";

    } else if (userInfo.includes("design") ||
               userInfo.includes("drawing") ||
               userInfo.includes("creative")) {

        recommendation = "Graphic Designer, UI/UX Designer, Creative Assistant";

    } else {
        recommendation = "Administrative Assistant, Customer Service Officer, Project Assistant";
    }

    result.innerHTML = `
        <h2>Your Career Recommendations</h2>
        <p><strong>Education:</strong> ${education}</p>
        <p><strong>Skills:</strong> ${skills}</p>
        <p><strong>Interests:</strong> ${interests}</p>
        <p><strong>Experience:</strong> ${experience}</p>
        <h3>Suggested Careers:</h3>
        <p>${recommendation}</p>
        <p>Keep learning and developing your skills!</p>
    `;

    result.style.display = "block";
});
