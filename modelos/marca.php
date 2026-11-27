<?php

class Marca
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = BasedeDatos::Conectar();
    }

    public function TraerMarcas()
    {
        try {
            $sql = "SELECT * FROM marcas";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function TraerMPorId($id)
    {
        try {
            $sql = "SELECT * FROM marcas WHERE id=?";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute(array($id));
            return $consulta->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function Actualizar($datosMarca)
    {
        $datos = array(

            $datosMarca['nombre'],
            $datosMarca['descripcion'],
        );
        try {
            $sql = "UPDATE marcas SET 
            nombre = ?,
            descripcion = ?,
            WHERE id = ?;
            ";
            return $this->pdo->prepare($sql)->execute($datos);
        } catch (Exception $e) {
            die("no se pudo insertar " . $e->getMessage());
        }
    }

    public function InsertarM($datosMarca)
    {
        $datos = array(
            $$datosMarca['nombre'],
            $$datosMarca['descripcion'],
        );
        try {
            $sql = "INSERT INTO marcas (nombre, descripcion) VALUES (?, ?, ?, ?, ?, ?)";
            return $this->pdo->prepare($sql)->execute($datos);
        } catch (Exception $e) {
            die("no se pudo insertar " . $e->getMessage());
        }
    }
}
