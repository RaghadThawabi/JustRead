<?php
session_start();
$connection = null; // Initialize the connection variable

function connect(){
    global $connection;
    try {
        $connection = new mysqli("localhost", "root", "", "justread");
        if ($connection->connect_error) {
            die("Connection failed: " . $connection->connect_error);
        }
    } catch (Exception $e) {
        echo $e->getMessage();
    }
}