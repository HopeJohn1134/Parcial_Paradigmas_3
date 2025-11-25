<?php

class Pedido
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function registrar($usuario_id, $total, $productos)
    {
        try {
            $this->conn->beginTransaction();

            $queryPedido = "INSERT INTO jh_pedidos (usuario_id, total, fecha, estado) VALUES (:uid, :total, NOW(), 'pendiente')";
            $stmt = $this->conn->prepare($queryPedido);
            $stmt->bindParam(':uid', $usuario_id);
            $stmt->bindParam(':total', $total);
            $stmt->execute();

            $pedido_id = $this->conn->lastInsertId();

            $queryDetalle = "INSERT INTO jh_detalles_pedido (pedido_id, producto_id, cantidad, precio_unitario) 
                             VALUES (:pid, :prod_id, :cant, :precio)";
            $stmtDetalle = $this->conn->prepare($queryDetalle);

            foreach ($productos as $item) {
                $stmtDetalle->bindValue(':pid', $pedido_id);
                $stmtDetalle->bindValue(':prod_id', $item['id']);
                $stmtDetalle->bindValue(':cant', $item['cantidad']);
                $stmtDetalle->bindValue(':precio', $item['precio']);
                $stmtDetalle->execute();
            }

            $this->conn->commit();
            return true;

        } catch (Exception $e) {
            // Si falla
            $this->conn->rollBack();
            return false;
        }
    }
}
?>