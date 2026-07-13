<?php

require_once "User.php";

class Warden extends User
{
    public function assignComplaint()
    {
        echo "Complaint Assigned";
    }
}