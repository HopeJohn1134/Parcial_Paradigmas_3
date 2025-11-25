<?php

class Usuario
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function registrar($nombre, $usuario, $email, $password)
    {

        // esto debería generar una contraceµa encriptada
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $rol = 'cliente';

        $query = "INSERT INTO jh_usuarios (nombre, usuario, email, password, rol) 
                  VALUES (:nombre, :usuario, :email, :password, :rol)";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':usuario', $usuario);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hash);
            $stmt->bindParam(':rol', $rol);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false; // usuario duplicado o email, investigar como trabajar estas excepciones
        }
    }

    public function login($usuario, $password)
    {
        $query = "SELECT * FROM jh_usuarios WHERE usuario = :usuario";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verificamos si existe y si la contraseña coincide con el hash
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false; // capturar excepcion?
    }
}

?>