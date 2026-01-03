<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>
<div class="container-fluid">
    <div class="card shadow">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-user-shield"></i> Gestión de Usuarios</h4>
            <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalUsuario">
                <i class="fas fa-plus"></i> Nuevo Usuario
            </button>
        </div>
        <div class="card-body">
            <table id="tablaUsuarios" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Usuario (Login)</th>
                        <th>Contraseña</th>
                        <th>Hobby</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($usuarios as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= $u['nombre'] ?></td>
                        <td><span class="badge bg-secondary"><?= $u['usuario'] ?></span></td>
                        <td>******</td>
                        <td><?= $u['hobby'] ?></td>
                        <td>
                            <a href="<?= base_url('usuarios/eliminar/'.$u['id']) ?>" 
                               class="btn btn-outline-danger btn-sm" 
                               onclick="return confirm('¿Eliminar este acceso?')">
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

<div class="modal fade" id="modalUsuario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Crear Nuevo Acceso</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('usuarios/guardar') ?>" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nombre Real</label>
                        <input type="text" name="nombre" class="form-control"  required>
                    </div>
                    <div class="mb-3">
                        <label>Nombre de Usuario (Login)</label>
                        <input type="text" name="usuario" class="form-control" placeholder="" required>
                    </div>
                    <div class="mb-3">
                        <label>Contraseña</label>
                        <input type="password" name="clave" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Hobby</label>
                        <input type="text" name="hobby" class="form-control" placeholder="Ej: Jugar fútbol">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-info text-white">Crear Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tablaUsuarios').DataTable({
            language: { url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json' }
        });
    });
</script>
<?= $this->endSection() ?>