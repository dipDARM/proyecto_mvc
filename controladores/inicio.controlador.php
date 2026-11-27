<?php
require "modelos/Producto.php";
class InicioControlador
{
    public function Inicio()
    {
        $producto = new Producto();
        $resultado = $producto->Cantidad();
        $operacion = $producto->Operacion()->total;
        require "vistas/plantilla/encabezado.php";
        require "vistas/inicio.php";
        require "vistas/plantilla/pie.php";
    }
}
