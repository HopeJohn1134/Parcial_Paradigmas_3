<?php
require_once dirname(__DIR__) . '/models/Usuario.php';

class AuthController {
    private $usuarioModel;

    public function __construct($conexion) {
        $this->usuarioModel = new Usuario($conexion);
    }

    public function login() {
        $error = null;

        // enviar formulario
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = $_POST['usuario'];
            $password = $_POST['password'];

            $user = $this->usuarioModel->login($usuario, $password);

            if ($user) {
                // Guardamos credenciales
                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['usuario_nombre'] = $user['nombre'];
                $_SESSION['usuario_rol'] = $user['rol'];

                if ($user['rol'] === 'admin') {
                    header("Location: index.php?controller=admin");
                } else {
                    header("Location: index.php");
                }
                exit;
            } else {
                $error = "Usuario o contraseña incorrectos.";
            }
        }

        require_once dirname(__DIR__) . '/views/layouts/header.php';
        require_once dirname(__DIR__) . '/views/auth/login.php';
        require_once dirname(__DIR__) . '/views/layouts/footer.php';
    }


    public function registro() {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'];
            $user = $_POST['usuario'];
            $email = $_POST['email'];
            $pass = $_POST['password'];

            if ($this->usuarioModel->registrar($nombre, $user, $email, $pass)) {
                header("Location: index.php?controller=auth&action=login");
                exit;
            } else {
                $error = "El usuario o email ya existe.";
            }
        }

        require_once dirname(__DIR__) . '/views/layouts/header.php';
        require_once dirname(__DIR__) . '/views/auth/registro.php';
        require_once dirname(__DIR__) . '/views/layouts/footer.php';
    }


    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
?>