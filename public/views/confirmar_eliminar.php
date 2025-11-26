<?php if ($producto): ?>
<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card shadow border-danger">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0">
                    <i class="bi bi-exclamation-triangle"></i> Confirmar Eliminación
                </h4>
            </div>
            <div class="card-body">
                <p class="lead mb-4">¿Está seguro de que desea eliminar el siguiente producto?</p>
                
                <div class="alert alert-warning mb-4">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Nombre:</strong></p>
                            <p><?php echo htmlspecialchars($producto['nombre']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Precio:</strong></p>
                            <p>$<?php echo number_format($producto['precio'], 2); ?></p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="/index.php?action=delete">
                    <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Sí, Eliminar
                        </button>
                        <a href="/index.php?action=list" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="alert alert-danger">
    <i class="bi bi-exclamation-triangle"></i> Producto no encontrado
</div>
<a href="/index.php?action=list" class="btn btn-secondary">Volver a Productos</a>
<?php endif; ?>
