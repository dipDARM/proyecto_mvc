<?php
require_once "modelos/marca.php";

class MarcaControlador
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Marca();
    }

    public function MostrarMarcas()
    {
        $marcas = $this->modelo->TraerMarcas();

        require "vistas/plantilla/encabezado.php";
        require "vistas/marcas/listado.php";
        require "vistas/plantilla/pie.php";
    }

    public function Formulario()
    {
        $marca = isset($_GET['id']) && intval($_GET['id']) > 0
            ? $this->modelo->TraerMPorId((int) $_GET['id'])
            : null;

        require "vistas/plantilla/encabezado.php";
        require "vistas/marcas/formulario.php";
        require "vistas/plantilla/pie.php";
    }

    public function GuardarM()
    {
        $marca = $this->modelo->InsertarM($_POST);

        require "";
    }
}
