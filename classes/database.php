<?php

class Database
{
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "hostel_complaint_system";
    private $port = 3307;

    protected $conn;

    public function connect()
    {
            $this->conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->dbname,
            $this->port
        );

        if($this->conn->connect_error)
        {
            die("Connection Failed");
        }

        return $this->conn;
    }
}

?>