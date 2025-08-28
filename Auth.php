<?php
session_start();

class Auth {
    private $username = 'admin';
    private $password = 'admin123';

    public function login($username, $password) {
        if ($username === $this->username && $password === $this->password) {
            $_SESSION['admin'] = true;
            return $this;
        }
        return false;
    }

    public function isLoggedIn() {
        return isset($_SESSION['admin']) && $_SESSION['admin'] === true;
    }

    public function logout() {
        session_unset();
        session_destroy();
    }
}
?>