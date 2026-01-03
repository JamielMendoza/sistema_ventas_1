<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-cart-plus"></i> Nueva Venta</h4>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('ventas/guardar') ?>" method="POST">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label font-weight-bold">Seleccionar Cliente</label>
                                <select name="id_cliente" class="form-select" required>
                                    <?php foreach($clientes as $c): ?>
                                        <option value="<?= $c['id'] ?>"><?= $c['nombre'] ?> (<?= $c['documento'] ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>Producto</th>
                                    <th width="150">Cantidad</th>
                                    <th>Precio Unit.</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <select name="id_producto" class="form-select">
                                            <?php foreach($productos as $p): ?>
                                                <option value="<?= $p['id'] ?>"><?= $p['descripcion'] ?> - S/. <?= $p['precio_venta'] ?> (Stock: <?= $p['stock'] ?>)</option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td><input type="number" name="cantidad" class="form-control" value="1" min="1"></td>
                                    <td>---</td>
                                    <td>---</td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <button type="submit" class="btn btn-success float-end">
                            <i class="fas fa-check"></i> Finalizar Venta
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>