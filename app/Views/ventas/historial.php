<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-history"></i> Historial de Ventas Realizadas
            </h5>
            
            <div class="btn-group">
            <a href="<?= base_url('reportes/pdf') ?>" class="btn btn-danger">
        <i class="fas fa-file-pdf"></i> Exportar PDF
    </a>
    <a href="<?= base_url('reportes/excel') ?>" class="btn btn-success">
        <i class="fas fa-file-excel"></i> Exportar Excel
    </a>
</div>
        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="tablaHistorial">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Venta</th>
                            <th>Fecha y Hora</th>
                            <th>Cliente</th>
                            <th>Total Pagado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($ventas)): ?>
                            <?php foreach($ventas as $v): ?>
                            <tr>
                                <td># <?= $v['id'] ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($v['fecha'])) ?></td>
                                <td><?= $v['cliente'] ?></td>
                                <td><strong>S/. <?= number_format($v['total'], 2) ?></strong></td>
                                <td>
                                    <button class="btn btn-info btn-sm" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalDetalle"
                                            data-id="<?= $v['id'] ?>">
                                        <i class="fas fa-eye"></i> Ver Detalle
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">No hay ventas registradas</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal para ver detalle de venta -->
<div class="modal fade" id="modalDetalle" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Detalle de la Venta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="contenidoDetalle">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#tablaHistorial').DataTable({
            language: { url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json' },
            order: [[0, 'desc']]
        });
    });
    
    // Cargar detalle de venta
    $('#modalDetalle').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var ventaId = button.data('id');
        
        $('#contenidoDetalle').html('<div class="text-center"><div class="spinner-border" role="status"></div></div>');
        
        $.ajax({
            url: '<?= base_url('ventas/detalle') ?>/' + ventaId,
            type: 'GET',
            success: function(response) {
                $('#contenidoDetalle').html(response);
            },
            error: function() {
                $('#contenidoDetalle').html('<div class="alert alert-danger">Error al cargar el detalle</div>');
            }
        });
    });
</script>
<?= $this->endSection() ?>