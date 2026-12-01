<?php

class Producto
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = BasedeDatos::Conectar();
    }

    public function Cantidad()
    {
        try {
            $sql = "SELECT SUM(cantidad) as cantidad from productos";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function TraerProductos()
    {
        try {
            $sql = "SELECT * FROM productos";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function TraerProductosVenta()
    {
        try {
            $sql = "SELECT p.id, p.nombre, m.nombre as marca, p.precio, p.cantidad FROM productos p JOIN marcas m ON p.marca = m.id";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function TraerPorId($id)
    {
        try {
            $sql = "SELECT * FROM productos WHERE id=?";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute(array($id));
            return $consulta->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function Operacion()
    {
        try {
            $sql = "SELECT SUM(cantidad * precio) as total FROM productos";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function Actualizar($datosProducto, $imagen)
    {
        $datos = array(

            $datosProducto['nombre'],
            $datosProducto['marca'],
            $datosProducto['precio'],
            $datosProducto['costo'],
            $datosProducto['cantidad'],
            $imagen,
            $datosProducto['id']
        );
        try {
            $sql = "UPDATE productos SET 
            nombre = ?,
            marca = ?,
            precio = ?,
            costo = ?,
            cantidad = ?,
            imagen = ?
            WHERE id = ?;
            ";
            return $this->pdo->prepare($sql)->execute($datos);
        } catch (Exception $e) {
            die("no se pudo insertar " . $e->getMessage());
        }
    }

    public function Insertar($datosProducto, $imagen)
    {
        $datos = array(
            $datosProducto['nombre'],
            $datosProducto['marca'],
            $datosProducto['precio'],
            $datosProducto['costo'],
            $datosProducto['cantidad'],
            $imagen,
        );
        try {
            $sql = "INSERT INTO productos (nombre, marca, precio, costo, cantidad, imagen) VALUES (?, ?, ?, ?, ?, ?)";
            return $this->pdo->prepare($sql)->execute($datos);
        } catch (Exception $e) {
            die("no se pudo insertar " . $e->getMessage());
        }
    }

    public function Eliminar($id)
    {
        try {
            $sql = "DELETE FROM productos WHERE id = ?";
            $this->pdo->prepare($sql)->execute(array($id));
        } catch (Exception $e) {
            die("No hizo nada pa borrar" . $e->getMessage());
        }
    }
}
