
<?php

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);
    exit;
}

$education = trim($_POST["education"] ?? "");
$skills = trim($_POST["skills"] ?? "");
$interests = trim($_POST["interests"] ?? "");
$experience = trim($_POST["experience"] ?? "");

if (
    $education === "" ||
    $skills === "" ||
    $interests === "" ||
    $experience === ""
) {
    echo json_encode([
        "success" => false,
        "message" => "Please fill in all fields."
    ]);
    exit;
}

$userInfo = strtolower(
    $education . " " . $skills . " " . $interests
);

$careers = [];

if (
    strpos($userInfo, "computer") !== false ||
    strpos($userInfo, "technology") !== false ||
    strpos($userInfo, "programming") !== false ||
    strpos($userInfo, "networking") !== false ||
    strpos($userInfo, "it") !== false
) {
    $careers = [
        "IT Support Specialist",
        "Web Developer",
        "Network Technician"
    ];
} elseif (
    strpos($userInfo, "business") !== false ||
    strpos($userInfo, "marketing") !== false ||
    strpos($userInfo, "sales") !== false
) {
    $careers = [
        "Business Assistant",
        "Marketing Officer",
        "Sales Representative"
    ];
} elseif (
    strpos($userInfo, "design") !== false ||
    strpos($userInfo, "creative") !== false
) {
    $careers = [
        "Graphic Designer",
        "UI/UX Designer",
        "Creative Assistant"
    ];
} else {
    $careers = [
        "Administrative Assistant",
        "Customer Service Officer",
        "Project Assistant"
    ];
}

echo json_encode([
    "success" => true,
    "message" => "Career recommendations generated successfully.",
    "user_information" => [
        "education" => $education,
        "skills" => $skills,
        "interests" => $interests,
        "experience" => $experience
    ],
    "recommended_careers" => $careers
]);

?>
