<?php

require_once "User.php";

class Student extends User
{
    public function raiseComplaint()
    {
        echo "Student can raise complaint";
    }
}