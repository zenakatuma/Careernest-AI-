
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareerNest AI</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>CareerNest AI</h1>
        <p>Discover Your Future Career</p>
    </header>

    <main>
        <section class="welcome">
            <h2>Karibu CareerNest AI</h2>
            <p>
                Mfumo huu utakusaidia kugundua kazi zinazokufaa
                kulingana na elimu, ujuzi na mambo unayopenda.
            </p>
        </section>

        <section class="career-form">
            <h2>Jaza Taarifa Zako</h2>

            <form id="careerForm">

                <label for="education">Umesomea nini?</label>
                <input type="text" id="education"
                    placeholder="Mfano: Information Technology" required>

                <label for="skills">Una ujuzi gani?</label>
                <textarea id="skills"
                    placeholder="Mfano: Computer, Programming, Networking"
                    required></textarea>

                <label for="interests">Unapenda kufanya nini?</label>
                <textarea id="interests"
                    placeholder="Mfano: Technology, Business, Designing"
                    required></textarea>

                <label for="experience">Una uzoefu wa kazi?</label>
                <select id="experience" required>
                    <option value="">Chagua hapa</option>
                    <option value="No experience">Sina uzoefu</option>
                    <option value="Beginner">Uzoefu mdogo</option>
                    <option value="Experienced">Nina uzoefu</option>
                </select>

                <button type="submit">Pata Ushauri wa Kazi</button>

            </form>

            <div id="result"></div>
        </section>
    </main>

    <footer>
        <p>© 2026 CareerNest AI | Your Future Starts Here</p>
    </footer>

    <script src="script.js"></script>

</body>
</html>
