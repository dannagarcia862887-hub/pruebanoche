<?php
// Escudo de seguridad: Si la clase ya fue cargada, no la vuelvas a declarar.
if (!class_exists('Department')) {

    class Department {
        private $conn; 
        public $id, $name, $descripcion, $email, $hire_date; // NUEVO: email e hire_date añadidos

        public function __construct($db) { 
            $this->conn = $db; 
        }

        public function read() {
            return $this->conn->query("SELECT * FROM departments ORDER BY id DESC");
        }

        public function readOne() {
            $stmt = $this->conn->prepare("SELECT * FROM departments WHERE id = ?");
            $stmt->execute([$this->id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function create() {
            $sql = "INSERT INTO departments SET full_name=:fn, position=:ps, email=:em, hire_date=:hd, status=1";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':fn' => $this->full_name,
                ':ps' => $this->position,
                ':em' => $this->email, // NUEVO
                ':hd' => $this->hire_date // NUEVO
            ]);
        }

        public function update() {
            $sql = "UPDATE departments SET full_name=:fn, position=:ps, email=:em, hire_date=:hd WHERE id=:id"; // NUEVO
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':fn' => $this->full_name,
                ':ps' => $this->position,
                ':em' => $this->email, // NUEVO
                ':hd' => $this->hire_date, // NUEVO
                ':id' => $this->id
            ]);
        }

        public function toggleStatus() {
            $stmt = $this->conn->prepare("UPDATE departments SET status = NOT status WHERE id = ?");
            return $stmt->execute([$this->id]);
        }

        public function delete() {
            $stmt = $this->conn->prepare("DELETE FROM departments WHERE id = ?");
            return $stmt->execute([$this->id]);
        }
    }
}