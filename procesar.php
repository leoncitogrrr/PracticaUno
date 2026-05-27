<?php
declare(strict_types=1);
// Verificar si se recibieron los datos del formulario metodo post
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recepcion (formulario) y conversion de tipos(casteo)
    //utilizamos un operador ?? null si el dato no existe
    $componenteRecibido = ($_POST['componente'] ?? '');
    //convertir el componente a entero
    $cantidad = (int) ($_POST['cantidad'] ?? 0);
    //trabajamos en el checkbox lo convertimos a booleano
    $esInstitucional = isset($_POST['institucional']) ? true : false;
    //estructuras de control funcion de php 8.x "match"
    $precioUnitario = match ($componenteRecibido){
        'procesador' => 350.00,
        'ram' => 85.00,
        'disco' => 120.25,
        default => 0.00,
    };
    //operadores y expresiones
    $subtotal = $precioUnitario * $cantidad;
    //declaramos el descuento
    $descuento = 0.00;
    //lofica del negocio
    if ($esInstitucional) {
        $descuento = $subtotal * 0.10; // 10% de descuento
    }
    //expersion final
    $totalPagar = $subtotal - $descuento;
    //salida de datos
    

}
?>