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

    public function RegistrarVenta()
    {
        header('Content-Type: application/json');

        $data = json_decode(file_get_contents('php://input'), true);
        $productos = $data['productos'] ?? [];
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'message' => 'peticion invalida']);
            exit;
        }
        try {
            $id = (new Venta())->Registrar($productos);
            echo json_encode(['ok' => true, 'idVenta' => $id]);
        } catch (\Throwable $e) {
            error_log($e->getMessage());
            http_response_code(500);
            echo json_encode(['ok' => false, 'message' => 'Error al registrar la venta']);
        }
    }
}
