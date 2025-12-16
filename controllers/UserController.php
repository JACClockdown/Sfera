<?php
require_once '../models/User.php';

class UserController {

    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function create($data) {
        $user = new User($this->conn);
        return $user->create($data);
    }

    public function read($id) {
        $user = new User($this->conn, $id);
        return $user->read($id);
    }

    public function update($id, $data) {
        $user = new User($this->conn, $id);
        return $user->update($id, $data);
    }

    public function delete($id) {
        $user = new User($this->conn, $id);
        return $user->delete($id);
    }
}
