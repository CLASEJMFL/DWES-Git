<?php
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/../Model/Producto.php';
require_once __DIR__ . '/../Model/Cesta.php';
requiereRol('cliente');

$idCliente = $_SESSION['usuario_id'];
$lineas = Cesta::getLineas($idCliente);

if (empty($lineas)) {
    header('Location: verCarrito.php');
    exit;
}

$conexion = $GLOBALS['CONEXION'];

try {
    $conexion->beginTransaction();

    $total = 0;
    $lineasTicket = [];

    foreach ($lineas as $linea) {
        $producto = $linea['producto'];
        $cantidad = $linea['cantidad'];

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

    // La cesta de la BD se deja vacía dentro de la misma transacción
    Cesta::vaciar($idCliente);

    $conexion->commit();

    $contenido = "TICKET DE COMPRA\n";
    $contenido .= "==============================\n";
    $contenido .= 'Cliente: ' . $_SESSION['usuario_nombre'] . "\n";
    $contenido .= date('d/m/Y H:i:s') . "\n\n";
    $contenido .= implode("\n", $lineasTicket) . "\n\n";
    $contenido .= 'TOTAL: ' . number_format($total, 2, ',', '.') . " euros\n";

    $directorio = __DIR__ . '/../tickets/';
    if (!is_dir($directorio) && !mkdir($directorio, 0775, true) && !is_dir($directorio)) {
        throw new RuntimeException('No se pudo crear la carpeta de tickets.');
    }

    $nombreArchivo = 'ticket_' . $idCliente . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.txt';
    if (file_put_contents($directorio . $nombreArchivo, $contenido) === false) {
        throw new RuntimeException('No se pudo guardar el ticket.');
    }

    $data = [
        'ticket' => $contenido,
        'archivoTicket' => $nombreArchivo
    ];

    require __DIR__ . '/../View/ticket_view.php';

} catch (Throwable $e) {
    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }
    $_SESSION['error'] = $e->getMessage();
    header('Location: verCarrito.php');
    exit;
}
