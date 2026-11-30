

<?php

header("Content-Type: application/json");

require_once "config.php";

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

if (
    strpos($userInfo, "computer") !== false ||
    strpos($userInfo, "technology") !== false ||
    strpos($userInfo, "programming") !== false ||
    strpos($userInfo, "networking") !== false ||
    strpos($userInfo, "information technology") !== false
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
} else {
    $careers = [
        "Administrative Assistant",
        "Customer Service Officer",
        "Project Assistant"
    ];
}

$conn->begin_transaction();

try {

    $stmt = $conn->prepare(
        "INSERT INTO users (education, skills, interests, experience)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssss",
        $education,
        $skills,
        $interests,
        $experience
    );

    $stmt->execute();

    $user_id = $conn->insert_id;

    $recommendationStmt = $conn->prepare(
        "INSERT INTO career_recommendations (user_id, career_name)
         VALUES (?, ?)"
    );

    foreach ($careers as $career) {
        $recommendationStmt->bind_param("is", $user_id, $career);
        $recommendationStmt->execute();
    }

    $conn->commit();

    echo json_encode([
        "success" => true,
        "message" => "Career recommendations saved successfully.",
        "recommended_careers" => $careers
    ]);

} catch (Exception $e) {

    $conn->rollback();

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to save career recommendations."
    ]);
}

$conn->close();

?>
