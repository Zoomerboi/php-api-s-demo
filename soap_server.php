<?php
require 'config.php';

class UserMsg
{
    public function addUser($name, $email)
    {
        global $pdo;

        if (!$pdo) {
            return "Error: Database connection not found.";
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
            $stmt->execute([$name, $email]);
            return "User added via SOAP Service";
        } catch (Exception $e) {
            return "Database Error: " . $e->getMessage();
        }
    }
}
$options = ['uri' => 'http://localhost/soap_server.php'];
$server = new SoapServer(null, $options);
$server->setClass('UserMsg');
$server->handle();
