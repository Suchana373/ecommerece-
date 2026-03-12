<?php
class DB
{
    public $conn;
    private $servername;
    private $username;
    private $password;
    private $database;
    public function __construct(string $servername, string $username, string $password, string $database)
    {
        $this->servername = $servername; // localhost $this->servername = localhost
        $this->username = $username;
        $this->password =  $password;
        $this->database = $database;
    }

    public function connect()
    {
        $this->conn = new mysqli($this->servername, $this->username, $this->password, $this->database);
        return $this;
    }
    public function insert($tablename, $data)
    {
        $columns = implode(",", array_keys($data));
        $values  = "'" . implode("','", array_values($data)) . "'";

        $sql = "INSERT INTO $tablename ($columns)  VALUES ($values)";
        return $this->conn->query($sql);
    }
    public function delete($tablename, $condition)
    {

        $sql = "DELETE FROM $tablename WHERE $condition";
        // echo $sql;
        return $this->conn->query($sql);
    }
    public function findall($tablename)
    {
        $sql = "SELECT * FROM $tablename ";
        return $this->conn->query($sql);
    }
    public function update($tablename, $data, $condition)
    {

        $set = [];

        foreach ($data as $column => $value) {
            $set[] = "$column='$value'";
        }

        $setString = implode(', ', $set);

        $sql = "UPDATE $tablename SET $setString 

        WHERE $condition ";

        return $this->conn->query($sql);
    }

    public function find($tablename, $condition)
    {
        $sql = "SELECT * FROM $tablename WHERE $condition limit 1";
        $result =  $this->conn->query($sql);
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    public function updateByQuery($tablename, $query)
    {
        $sql = "UPDATE $tablename $query";
        return $this->conn->query($sql);
    }
}
