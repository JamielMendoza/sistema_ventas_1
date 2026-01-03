<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>
<div class="container-fluid">
    <div class="card shadow">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Gestión de Productos</h4>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalProducto">
                <i class="fas fa-plus"></i> Nuevo Producto
            </button>
        </div>
        <div class="card-body">
            <table id="tablaProductos" class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Imagen</th>
                        <th>Código</th>
                        <th>Descripción</th>
                        <th>Stock</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $p): ?>
                        <tr>
                            <td>
                                <img src="<?= base_url('uploads/productos/' . $p['imagen']) ?>"
                                    class="img-thumbnail"
                                    style="width: 60px; height: 60px; object-fit: cover;">
                            </td>
                            <td><?= $p['codigo'] ?></td>
                            <td><?= $p['descripcion'] ?></td>
                            <td><?= $p['stock'] ?></td>
                            <td>S/. <?= $p['precio_venta'] ?></td>
                            <td>
                                <button class="btn btn-warning btn-sm btn-editar"
                                    data-id="<?= $p['id'] ?>"
                                    data-codigo="<?= $p['codigo'] ?>"
                                    data-descripcion="<?= $p['descripcion'] ?>"
                                    data-stock="<?= $p['stock'] ?>"
                                    data-precio="<?= $p['precio_venta'] ?>"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="<?= base_url('productos/eliminar/' . $p['id']) ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                    <i class="fas fa-trash"></i>
                                </a>

                            </td>

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalProducto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('productos/guardar') ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nombre del Producto</label>
                        <input type="text" name="codigo" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Descripción</label>
                        <input type="text" name="descripcion" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Stock Inicial</label>
                            <input type="number" name="stock" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Precio de Venta</label>
                            <input type="number" step="0.01" name="precio_venta" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Imagen del Producto</label>
                        <input type="file" name="imagen" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Editar Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('productos/editar') ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Código</label>
                        <input type="text" name="codigo" id="edit_codigo" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Descripción</label>
                        <input type="text" name="descripcion" id="edit_descripcion" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3"><label>Stock</label><input type="number" name="stock" id="edit_stock" class="form-control"></div>
                        <div class="col-6 mb-3"><label>Precio</label><input type="number" step="0.01" name="precio_venta" id="edit_precio" class="form-control"></div>
                    </div>
                    <div class="mb-3">
                        <label>Imagen del Producto</label>
                        <input type="file" name="imagen" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning">Actualizar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#tablaProductos').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json'
            }
        });
    });
</script>

<script>
    $(document).on('click', '.btn-editar', function() {
        // Obtenemos los datos del botón que fue presionado
        $('#edit_id').val($(this).data('id'));
        $('#edit_codigo').val($(this).data('codigo'));
        $('#edit_descripcion').val($(this).data('descripcion'));
        $('#edit_stock').val($(this).data('stock'));
        $('#edit_precio').val($(this).data('precio'));
    });
</script>
<?= $this->endSection() ?>