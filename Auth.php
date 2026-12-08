<?php

class Auth
{
    public function login($username, $password)
    {
        if ($username == "admin" && $password == "12345") {
            $_SESSION['username'] = $username;
            $_SESSION['role'] = "admin";
            return true;
        } 
        else if ($username == "user" && $password == "12345") {
            $_SESSION['username'] = $username;
            $_SESSION['role'] = "user";
            return true;
        }

        return false;
    }

    public function logout()
    {
        session_destroy();
    }

    public function cekLogin()
    {
        if (!isset($_SESSION['username'])) {
            header("Location: login.php");
            exit;
        }
    }
}