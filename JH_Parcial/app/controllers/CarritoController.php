<?php
class CarritoController
{

    public function __construct($conexion)
    {
        if (!isset($_SESSION['jh_carrito'])) {
            $_SESSION['jh_carrito'] = [];
        }
        // es una lista vacia, $_SESSION devería encontrarlo si existe
    }

    public function add()
    {// añadir producto
        $data = json_decode(file_get_contents('php://input'), true);
        // leer datos del json
        if ($data) {
            $id = $data['id'];
            $nombre = $data['nombre'];
            $precio = $data['precio'];


            if (isset($_SESSION['jh_carrito'][$id])) {// si ya existía aumentar la cantidad
                $_SESSION['jh_carrito'][$id]['cantidad']++;
            } else {
                $_SESSION['jh_carrito'][$id] = [ // si no se añade un articulo nuevo
                    'id' => $id,
                    'nombre' => $nombre,
                    'precio' => $precio,
                    'cantidad' => 1
                ];
            }

            $totalItems = array_sum(array_column($_SESSION['jh_carrito'], 'cantidad'));


            echo json_encode(['success' => true, 'totalItems' => $totalItems]);
            exit; //no se porqué pero sino se envía el html automaticamente
        }
    }

    public function delete()
    {// para el listado eliminar
        if (isset($_GET['id'])) {
            unset($_SESSION['jh_carrito'][$_GET['id']]);
        }
        header("Location: index.php?controller=carrito");
    }

    public function clear()
    { // vacia carrito
        $_SESSION['jh_carrito'] = []; // $_SESSION toma el objeto que tenga ese nombre
        header("Location: index.php?controller=carrito");
    }

    public function index()
    {
        $carrito = isset($_SESSION['jh_carrito']) ? $_SESSION['jh_carrito'] : [];

        $totalPagar = 0;
        foreach ($carrito as $item) {
            $precio = floatval($item['precio']);
            $cantidad = intval($item['cantidad']);

            $totalPagar += ($precio * $cantidad);
        }

        require_once dirname(__DIR__) . '/views/layouts/header.php';
        require_once dirname(__DIR__) . '/views/carrito/index.php';
        require_once dirname(__DIR__) . '/views/layouts/footer.php';
    }



    public function finalizar()
    {
        // Verificar sesión
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }

        // Verificar carrito vacío
        if (empty($_SESSION['jh_carrito'])) {
            header("Location: index.php?controller=menu");
            exit;
        }

        // Calcular total
        $carrito = $_SESSION['jh_carrito'];
        $total = 0;
        foreach ($carrito as $item) {
            $total += ($item['precio'] * $item['cantidad']);
        }

        // Guardar en BD
        require_once dirname(__DIR__) . '/models/Pedido.php';
        $pedidoModel = new Pedido(jh_conectar_bd());

        if ($pedidoModel->registrar($_SESSION['usuario_id'], $total, $carrito)) {
            $_SESSION['jh_carrito'] = [];
            echo "<script>alert('¡Pedido realizado con éxito!'); window.location.href='index.php';</script>";
        } else {
            echo "Error al registrar el pedido.";
        }
    }
}
?>