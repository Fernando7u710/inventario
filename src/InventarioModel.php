<?php

namespace Src;

use Config\Database;

class InventarioModel
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // Obtener todos los productos
    public function obtenerTodos()
    {
        $sql = "SELECT * FROM productos ORDER BY fecha_actualizacion DESC";
        return $this->db->fetchAll($sql);
    }

    // Obtener un producto por ID
    public function obtenerPorId($id)
    {
        $sql = "SELECT * FROM productos WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }

    // Crear un nuevo producto
    public function crear($datos)
    {
        $sql = "INSERT INTO productos (nombre, descripcion, cantidad, precio, categoria) 
                VALUES (?, ?, ?, ?, ?)";
        
        try {
            $this->db->execute($sql, [
                $datos['nombre'],
                $datos['descripcion'],
                $datos['cantidad'],
                $datos['precio'],
                $datos['categoria']
            ]);
            return $this->db->lastInsertId();
        } catch (\Exception $e) {
            throw new \Exception('Error al crear el producto: ' . $e->getMessage());
        }
    }

    // Actualizar un producto
    public function actualizar($id, $datos)
    {
        $sql = "UPDATE productos SET 
                nombre = ?, 
                descripcion = ?, 
                cantidad = ?, 
                precio = ?, 
                categoria = ?
                WHERE id = ?";
        
        try {
            $this->db->execute($sql, [
                $datos['nombre'],
                $datos['descripcion'],
                $datos['cantidad'],
                $datos['precio'],
                $datos['categoria'],
                $id
            ]);
            return true;
        } catch (\Exception $e) {
            throw new \Exception('Error al actualizar el producto: ' . $e->getMessage());
        }
    }

    // Eliminar un producto
    public function eliminar($id)
    {
        $sql = "DELETE FROM productos WHERE id = ?";
        
        try {
            $this->db->execute($sql, [$id]);
            return true;
        } catch (\Exception $e) {
            throw new \Exception('Error al eliminar el producto: ' . $e->getMessage());
        }
    }

    // Buscar productos
    public function buscar($termino)
    {
        $sql = "SELECT * FROM productos WHERE 
                nombre LIKE ? OR 
                descripcion LIKE ? OR 
                categoria LIKE ? 
                ORDER BY fecha_actualizacion DESC";
        
        $param = '%' . $termino . '%';
        return $this->db->fetchAll($sql, [$param, $param, $param]);
    }

    // Obtener estadísticas
    public function obtenerEstadisticas()
    {
        $sql = "SELECT 
                COUNT(*) as total_productos,
                SUM(cantidad) as cantidad_total,
                SUM(cantidad * precio) as valor_total,
                AVG(precio) as precio_promedio
                FROM productos";
        
        return $this->db->fetch($sql);
    }
}
