<?php
require_once "modelos/venta.php";
require_once "modelos/Producto.php";

class VentaControlador
{
    public $modelo;

    public function __construct()
    {
        $this->modelo = new Venta();
    }

    public function MostrarVentas()
    {

        $ventas = $this->modelo->TraerVentas();
        require "vistas/plantilla/encabezado.php";
        require "vistas/ventas/listado.php";
        require "vistas/plantilla/pie.php";
    }

    public function Formulario()
    {
        $productos = new Producto();
        $productos = $productos->TraerProductosVenta();
        require "vistas/plantilla/encabezado.php";
        require "vistas/ventas/formulario.php";
        require "vistas/plantilla/pie.php";
    }
}
