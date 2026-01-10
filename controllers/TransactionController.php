<?php
// controllers/TransactionController.php
require_once '../config/db.php';

class TransactionController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
        
        // SEGURIDAD: Solo usuarios logueados pueden tocar dinero
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: login"); // O la ruta de tu login
            exit;
        }
    }

    // LÓGICA: Recargar Saldo (Admin/Cajero)
    // controllers/TransactionController.php

    public function recargar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $monto = $_POST['monto'];
            $usuario_id = $_SESSION['user_id']; 

            try {
                // 1. Sumar Saldo
                $sql_saldo = "UPDATE usuarios SET saldo = saldo + :monto WHERE id = :id";
                $stmt = $this->conn->prepare($sql_saldo);
                $stmt->execute([':monto' => $monto, ':id' => $usuario_id]);

                // 2. Registrar Transacción (AQUÍ ESTÁ LA MAGIA NUEVA ✨)
                // Creamos un texto personalizado
                $detalle_bonito = "Recarga Web: $" . number_format($monto, 2);
                
                $this->registrarTransaccion($usuario_id, 'recarga', $monto, $detalle_bonito);

                $_SESSION['mensaje'] = "✅ Recarga exitosa de $$monto";
            } catch (Exception $e) {
                $_SESSION['error'] = "❌ Error: " . $e->getMessage();
            }
        }
        header("Location: dashboard"); // Ojo: asegúrate que esta ruta coincida con tu router
        exit;
    }

    // LÓGICA: Gastar Saldo (Consumo IA)
    public function gastar() {
        // Aquí podrías recibir qué herramienta usó por POST, por ahora simulamos
        $costo = 2.50; 
        $usuario_id = $_SESSION['user_id'];

        // Verificar saldo primero
        $stmt = $this->conn->prepare("SELECT saldo FROM usuarios WHERE id = :id");
        $stmt->execute([':id' => $usuario_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user['saldo'] < $costo) {
            $_SESSION['error'] = "❌ Fondos Insuficientes. Recarga saldo.";
        } else {
            try {
                // 1. Restar Saldo
                $sql_resta = "UPDATE usuarios SET saldo = saldo - :costo WHERE id = :id";
                $stmt = $this->conn->prepare($sql_resta);
                $stmt->execute([':costo' => $costo, ':id' => $usuario_id]);

                // 2. Registrar
                $this->registrarTransaccion($usuario_id, 'gasto', $costo, 'Uso de Herramienta IA');

                $_SESSION['mensaje'] = "✅ Cobro exitoso de $$costo";
            } catch (Exception $e) {
                $_SESSION['error'] = "❌ Error en cobro.";
            }
        }
        header("Location: dashboard");
        exit;
    }

    // Helper privado para no repetir código SQL
    private function registrarTransaccion($uid, $tipo, $monto, $detalle) {
        $sql = "INSERT INTO transacciones (usuario_id, tipo, monto, detalle) VALUES (:id, :tipo, :monto, :detalle)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $uid, ':tipo' => $tipo, ':monto' => $monto, ':detalle' => $detalle]);
    }
}
?>