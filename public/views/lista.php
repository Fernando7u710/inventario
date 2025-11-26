<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="mb-4">
            <i class="bi bi-list"></i> Productos en Inventario
        </h1>
    </div>
    <div class="col-md-4">
        <form method="GET" class="d-flex" role="search">
            <input type="hidden" name="action" value="list">
            <input class="form-control me-2" type="search" name="buscar" placeholder="Buscar producto..." 
                   value="<?php echo htmlspecialchars($_GET['buscar'] ?? ''); ?>">
            <button class="btn btn-outline-primary" type="submit">
                <i class="bi bi-search"></i> Buscar
            </button>
        </form>
    </div>
</div>

<?php if ($estadisticas): ?>
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center bg-info text-white">
            <div class="card-body">
                <h6 class="card-title">Total de Productos</h6>
                <h3><?php echo $estadisticas['total_productos']; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-success text-white">
            <div class="card-body">
                <h6 class="card-title">Cantidad Total</h6>
                <h3><?php echo $estadisticas['cantidad_total']; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-warning text-white">
            <div class="card-body">
                <h6 class="card-title">Valor Total</h6>
                <h3>$<?php echo number_format($estadisticas['valor_total'], 2); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-secondary text-white">
            <div class="card-body">
                <h6 class="card-title">Precio Promedio</h6>
                <h3>$<?php echo number_format($estadisticas['precio_promedio'], 2); ?></h3>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (count($productos) > 0): ?>
<div class="table-responsive">
    <table class="table table-hover table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Categoría</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $prod): ?>
            <tr>
                <td class="fw-bold"><?php echo $prod['id']; ?></td>
                <td><?php echo htmlspecialchars($prod['nombre']); ?></td>
                <td><?php echo htmlspecialchars(substr($prod['descripcion'], 0, 50)) . '...'; ?></td>
                <td>
                    <span class="badge bg-<?php echo $prod['cantidad'] > 5 ? 'success' : 'warning'; ?>">
                        <?php echo $prod['cantidad']; ?>
                    </span>
                </td>
                <td>$<?php echo number_format($prod['precio'], 2); ?></td>
                <td><span class="badge bg-primary"><?php echo $prod['categoria']; ?></span></td>
                <td>
                    <a href="/index.php?action=edit&id=<?php echo $prod['id']; ?>" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i> Editar
                    </a>
                    <a href="/index.php?action=delete-confirm&id=<?php echo $prod['id']; ?>" class="btn btn-sm btn-danger">
                        <i class="bi bi-trash"></i> Eliminar
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php else: ?>
<div class="alert alert-info text-center py-5">
    <i class="bi bi-inbox" style="font-size: 3rem;"></i>
    <p class="mt-3">No hay productos en el inventario</p>
    <a href="/index.php?action=create-form" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Crear el primer producto
    </a>
</div>
<?php endif; ?>
