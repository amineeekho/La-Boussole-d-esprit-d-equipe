<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$host = "localhost";
$db_name = "esprit_equipe_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'get_students') {
    $search = $_GET['search'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM students WHERE full_name LIKE ?");
    $stmt->execute(["%$search%"]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} 
elseif ($action === 'save_responsibles') {
    $data = json_decode(file_get_contents("php://input"), true);
    $pdo->exec("TRUNCATE TABLE responsibles;");
    $insert = $pdo->prepare("INSERT INTO responsibles (student_id, group_name) VALUES (?, ?)");
    foreach ($data['responsibles'] as $resp) {
        $insert->execute([$resp['student_id'], $resp['group_name']]);
    }
    echo json_encode(["status" => "success"]);
}
elseif ($action === 'get_responsibles') {
    $stmt = $pdo->query("SELECT r.id, r.group_name, s.full_name, s.id as student_id FROM responsibles r JOIN students s ON r.student_id = s.id");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
elseif ($action === 'get_responsible_groups') {
    $stmt = $pdo->query("SELECT DISTINCT group_name FROM responsibles");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
elseif ($action === 'save_selection') {
    $data = json_decode(file_get_contents("php://input"), true);
    $pdo->exec("TRUNCATE TABLE selected_seven");
    $insert = $pdo->prepare("INSERT INTO selected_seven (student_id) VALUES (?)");
    foreach ($data['ids'] as $id) {
        $insert->execute([$id]);
    }
    echo json_encode(["status" => "success"]);
}
elseif ($action === 'get_selected_seven') {
    $stmt = $pdo->query("SELECT s.* FROM selected_seven ss JOIN students s ON ss.student_id = s.id");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
elseif ($action === 'save_evaluation') {
    $data = json_decode(file_get_contents("php://input"), true);
    $stmt = $pdo->prepare("INSERT INTO evaluations (group_name, student_id, q1, q2, q3, q4, q5, total) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['group_name'],
        $data['student_id'],
        $data['q1'], $data['q2'], $data['q3'], $data['q4'], $data['q5'],
        $data['total']
    ]);
    echo json_encode(["status" => "success"]);
}
elseif ($action === 'get_evaluations') {
    $stmt = $pdo->query("SELECT group_name, student_id FROM evaluations");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
elseif ($action === 'get_results') {
    $stmt = $pdo->query("SELECT s.full_name, s.group_name, AVG(e.total) as final_score, COUNT(e.id) as ev_count 
                         FROM selected_seven ss 
                         JOIN students s ON ss.student_id = s.id 
                         LEFT JOIN evaluations e ON s.id = e.student_id 
                         GROUP BY s.id 
                         ORDER BY final_score DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
elseif ($action === 'reset_all') {
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE evaluations;");
    $pdo->exec("TRUNCATE TABLE responsibles;");
    $pdo->exec("TRUNCATE TABLE selected_seven;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    echo json_encode(["status" => "success"]);
}
?>