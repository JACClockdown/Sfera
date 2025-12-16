<?php
header("Content-Type: application/json");

require_once '../config/Database.php';
require_once '../controllers/UserController.php';

$database = new Database();
$conn = $database->conn;

$controller = new UserController($conn);

// Aquí manejamos las rutas de la API, por ejemplo:
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    echo json_encode($controller->create($data));
}
elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    echo json_encode($controller->read($_GET['id']));
}
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT' && isset($_GET['id'])) {
    $data = json_decode(file_get_contents("php://input"), true);
    echo json_encode($controller->update($_GET['id'], $data));
}
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($_GET['id'])) {
    echo json_encode($controller->delete($_GET['id']));
}
else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
