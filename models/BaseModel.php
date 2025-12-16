<?php
abstract class BaseModel {
    protected $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    abstract public function create($data);
    abstract public function read($id);
    abstract public function update($id, $data);
    abstract public function delete($id);
}
