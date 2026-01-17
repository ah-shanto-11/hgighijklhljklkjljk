<?php
include_once __DIR__ . '/../Models/User.php';
include_once __DIR__ . '/../../config/database.php';

class AuthController {
    private $db;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    public function login() {
        $error = '';
        if ($_POST) {
            $this->user->username = $_POST['username'];
            $this->user->password = $_POST['password'];

            if ($this->user->login()) {
                $_SESSION['user_id'] = $this->user->id;
                $_SESSION['role'] = $this->user->role;
                $_SESSION['username'] = $this->user->username;
                header("Location: index.php?page=dashboard");
                exit;
            } else {
                $error = "Invalid credentials.";
            }
        }
        include __DIR__ . '/../Views/auth/login.php';
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
?>
