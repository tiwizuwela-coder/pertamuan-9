<?php

class Authorization
{
    public function bolehMengelolaAlat()
    {
        return $_SESSION['role'] == "admin";
    }

    public function bolehMenyewa()
    {
        return $_SESSION['role'] == "admin" || $_SESSION['role'] == "user";
    }
}