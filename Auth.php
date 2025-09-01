<?php

class Auth {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function register($username, $email, $password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO students (username, email, password) VALUES (:username, :email, :password)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'username' => $username,
            'email' => $email,
            'password' => $hashed_password
        ]);
    }

    public function login($email, $password) {
        $query = "SELECT * FROM students WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['email' => $email]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($student && password_verify($password, $student['password'])) {
            $_SESSION['user_email'] = $student['email'];
            return true;
        }
        return false;
    }

    public function check() {
        return isset($_SESSION['user_email']);
    }

    public function logout() {
        session_unset();
        session_destroy();
    }
}


$db = new PDO('mysql:host=localhost;dbname=login_signup_form', 'root', '');
$auth = new Auth($db);