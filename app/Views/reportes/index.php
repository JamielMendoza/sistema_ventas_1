<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>
<div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4><i class="fas fa-history"></i> Historial de Ventas</h4>
        <div>
            <a href="<?= base_url('reportes/pdf') ?>" class="btn btn-danger btn-sm">
                <i class="fas fa-file-pdf"></i> PDF
            </a>
            <a href="<?= base_url('reportes/excel') ?>" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel"></i> Excel
            </a>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($ventas as $v): ?>
                <tr>
                    <td><?= $v['id'] ?></td>
                    <td><?= $v['fecha'] ?></td>
                    <td><?= $v['cliente'] ?></td>
                    <td>S/. <?= number_format($v['total'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>