<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>
<div class="container-fluid">
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between">
            <h4>Historial de Ventas</h4>
            <div>
                <a href="<?= base_url('reportes/pdf') ?>" class="btn btn-danger btn-sm">PDF</a>
                <a href="<?= base_url('reportes/excel') ?>" class="btn btn-success btn-sm">Excel</a>
            </div>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr><th>ID</th><th>Fecha</th><th>Cliente</th><th>Total</th></tr>
                </thead>
                <tbody>
                    <?php foreach($ventas as $v): ?>
                    <tr>
                        <td><?= $v['id'] ?></td>
                        <td><?= $v['fecha'] ?></td>
                        <td><?= $v['cliente'] ?></td>
                        <td>S/. <?= $v['total'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>