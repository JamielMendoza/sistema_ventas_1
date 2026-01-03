<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        #sidebar {
            min-width: 250px;
            max-width: 250px;
            background: #212529;
            color: white;
            transition: all 0.3s;
        }

        #sidebar .nav-link {
            color: rgba(255, 255, 255, .8);
            border-radius: 0;
            padding: 15px 20px;
        }

        #sidebar .nav-link:hover {
            background: #343a40;
            color: white;
        }

        #sidebar .nav-link.active {
            background: #0d6efd;
            color: white;
        }

        #content {
            width: 100%;
            padding: 20px;
            background: #f8f9fa;
        }

        .sidebar-header {
            padding: 20px;
            background: #1a1d20;
            text-align: center;
        }
    </style>
</head>

<body>

    <nav id="sidebar">
        <div class="sidebar-header">
            <h4>Sistema Ventas</h4>
            <small class="text-muted">Bienvenido, <?= session('nombre') ?></small>
        </div>
        <div class="list-group list-group-flush">
            <a href="<?= base_url('dashboard') ?>" class="nav-link <?= (uri_string() == 'dashboard') ? 'active' : '' ?>">
                <i class="fas fa-home me-2"></i> Inicio
            </a>
            <a href="<?= base_url('usuarios') ?>" class="nav-link">
                <i class="fas fa-user-cog me-2"></i> Usuarios
            </a>
            <a href="<?= base_url('productos') ?>" class="nav-link <?= (uri_string() == 'productos') ? 'active' : '' ?>">
                <i class="fas fa-box me-2"></i> Productos
            </a>
            <a href="<?= base_url('clientes') ?>" class="nav-link">
                <i class="fas fa-users me-2"></i> Clientes
            </a>
            <a href="<?= base_url('ventas') ?>" class="nav-link">
                <i class="fas fa-shopping-cart me-2"></i> Nueva Venta
            </a>
            
            
            <li class="nav-item">
    <a href="<?= base_url('ventas/historial') ?>" class="nav-link">
        <i class="fas fa-list-alt me-2"></i> Historial de Ventas
    </a>
</li>
            <hr class="text-secondary">
            <a href="<?= base_url('salir') ?>" class="nav-link text-danger">
                <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
            </a>

        </div>
    </nav>

    <div id="content">
        <?= $this->renderSection('contenido') ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>