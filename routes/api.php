<?php

require_once '../config/Database.php';
require_once '../controllers/UserController.php';


$database = new Database();
$conn = $database->conn;


$userController = new UserController($conn);


header("Content-Type: application/json");


$request_method = $_SERVER['REQUEST_METHOD'];


$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri_parts = explode('/', $uri);


$resource = $uri_parts[2] ?? null;
$id = isset($uri_parts[3]) ? (int)$uri_parts[3] : null;

switch ($request_method) {
    case 'GET':
        
        if ($id) {
            echo json_encode($userController->read($id));
        } else {
            
        }
        break;

    case 'POST':
        
        $data = json_decode(file_get_contents("php://input"), true);
        echo json_encode($userController->create($data));
        break;

    case 'PUT':
        
        if ($id) {
            $data = json_decode(file_get_contents("php://input"), true);
            echo json_encode($userController->update($id, $data));
        } else {
            echo json_encode(['status' => 'error', 'message' => 'ID required for update']);
        }
        break;

    case 'DELETE':
        
        if ($id) {
            echo json_encode($userController->delete($id));
        } else {
            echo json_encode(['status' => 'error', 'message' => 'ID required for delete']);
        }
        break;

    default:
        
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
        break;
}
