<?php

require_once "User.php";

class Staff extends User
{
    public function resolveComplaint()
    {
        echo "Complaint Resolved";
    }
}