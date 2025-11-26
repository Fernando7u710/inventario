<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cargar configuración
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../src/InventarioModel.php';

use Src\InventarioModel;

// Obtener acción
$action = $_GET['action'] ?? 'list';
$model = new InventarioModel();

// Variables para vistas
$mensaje = '';
$tipo_mensaje = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if ($action === 'create') {
            $model->crear([
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'cantidad' => $_POST['cantidad'],
                'precio' => $_POST['precio'],
                'categoria' => $_POST['categoria']
            ]);
            $mensaje = '¡Producto creado exitosamente!';
            $tipo_mensaje = 'success';
            $action = 'list';
        } elseif ($action === 'update') {
            $id = $_POST['id'];
            $model->actualizar($id, [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'cantidad' => $_POST['cantidad'],
                'precio' => $_POST['precio'],
                'categoria' => $_POST['categoria']
            ]);
            $mensaje = '¡Producto actualizado exitosamente!';
            $tipo_mensaje = 'success';
            $action = 'list';
        } elseif ($action === 'delete') {
            $model->eliminar($_POST['id']);
            $mensaje = '¡Producto eliminado exitosamente!';
            $tipo_mensaje = 'success';
            $action = 'list';
        }
    } catch (\Exception $e) {
        $mensaje = $e->getMessage();
        $tipo_mensaje = 'danger';
    }
}

// Obtener datos para mostrar
$productos = [];
$producto = null;
$estadisticas = $model->obtenerEstadisticas();

if ($action === 'list' || $action === 'list-view') {
    $buscar = $_GET['buscar'] ?? '';
    if ($buscar) {
        $productos = $model->buscar($buscar);
    } else {
        $productos = $model->obtenerTodos();
    }
} elseif ($action === 'edit' || $action === 'delete-confirm') {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $producto = $model->obtenerPorId($id);
    }
}

// Incluir la vista
include 'views/layout.php';
