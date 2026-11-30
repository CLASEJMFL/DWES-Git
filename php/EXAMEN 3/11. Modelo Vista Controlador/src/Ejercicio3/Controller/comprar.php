<?php
session_start();
require_once __DIR__ . '/../Model/Producto.php';

if (empty($_SESSION['carrito'])) {
    header('Location: verCarrito.php');
    exit;
}

global $CONEXION;

try {
    $CONEXION->beginTransaction();

    $total = 0;
    $lineasTicket = [];

    foreach ($_SESSION['carrito'] as $codigo => $cantidad) {
        $cantidad = (int)$cantidad;
        $producto = Producto::getProductoById((int)$codigo);

        if (!$producto) {
            throw new RuntimeException('Uno de los productos ya no existe.');
        }

        if ($cantidad <= 0 || $cantidad > (int)$producto->getStock()) {
            throw new RuntimeException('No hay stock suficiente de ' . $producto->getNombre() . '.');
        }

        $subtotal = (float)$producto->getPrecio() * $cantidad;
        $total += $subtotal;

        if (!$producto->vender($cantidad)) {
            throw new RuntimeException('No se pudo actualizar el stock de ' . $producto->getNombre() . '.');
        }

        $lineasTicket[] = $producto->getNombre() . ' x ' . $cantidad .
            ' - ' . number_format($subtotal, 2, ',', '.') . ' euros';
    }

    $CONEXION->commit();

    $contenido = "TICKET DE COMPRA\n";
    $contenido .= "==============================\n";
    $contenido .= date('d/m/Y H:i:s') . "\n\n";
    $contenido .= implode("\n", $lineasTicket) . "\n\n";
    $contenido .= 'TOTAL: ' . number_format($total, 2, ',', '.') . " euros\n";

    $directorio = __DIR__ . '/../tickets/';
    if (!is_dir($directorio) && !mkdir($directorio, 0775, true) && !is_dir($directorio)) {
        throw new RuntimeException('No se pudo crear la carpeta de tickets.');
    }

    $nombreArchivo = 'ticket_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.txt';
    if (file_put_contents($directorio . $nombreArchivo, $contenido) === false) {
        throw new RuntimeException('No se pudo guardar el ticket.');
    }

    $_SESSION['carrito'] = [];
    $data = [
        'ticket' => $contenido,
        'archivoTicket' => $nombreArchivo
    ];

    require __DIR__ . '/../View/ticket_view.php';

} catch (Throwable $e) {
    if (isset($CONEXION) && $CONEXION instanceof PDO && $CONEXION->inTransaction()) {
        $CONEXION->rollBack();
    }
    $_SESSION['error'] = $e->getMessage();
    header('Location: verCarrito.php');
    exit;
}
