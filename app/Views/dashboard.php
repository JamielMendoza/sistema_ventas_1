<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>
<div class="container-fluid">
    <h2 class="mb-4">Panel de Control</h2>
    
    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small">Total Productos</div>
                            <div class="text-lg fw-bold h3"><?= $totalProductos ?></div>
                        </div>
                        <i class="fas fa-box fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small">Clientes Registrados</div>
                            <div class="text-lg fw-bold h3"><?= $totalClientes ?></div>
                        </div>
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white shadow mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small">Ventas Totales</div>
                            <div class="text-lg fw-bold h3"><?= $totalVentas ?></div>
                        </div>
                        <i class="fas fa-shopping-basket fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white shadow mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small">Ingresos Totales</div>
                            <div class="text-lg fw-bold h3">S/. <?= number_format($ganancias, 2) ?></div>
                        </div>
                        <i class="fas fa-dollar-sign fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow border-0 mt-3">
        <div class="card-body text-center p-5">
            <img src="https://cdn-icons-png.flaticon.com/512/2206/2206368.png" width="100" class="mb-3">
            <h3>Bienvenido al Sistema, <?= session('nombre') ?></h3>
            <p class="text-muted">Usa el menú de la izquierda para empezar a gestionar tus ventas.</p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>