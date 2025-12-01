<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$nombreUsuario = $_SESSION['nombre'] ?? $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador de Finanzas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-wallet2"></i> Finanzas
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" id="menuInicio">
                            <i class="bi bi-house-door"></i> Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="menuUsuarios">
                            <i class="bi bi-people"></i> Usuarios
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($nombreUsuario); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#" id="btnLogout"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="card-title"><i class="bi bi-arrow-up-circle"></i> Ingresos</h5>
                                <h2 id="totalIngresos">$0</h2>
                            </div>
                            <i class="bi bi-cash-coin" style="font-size: 3rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card text-white bg-danger">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="card-title"><i class="bi bi-arrow-down-circle"></i> Egresos</h5>
                                <h2 id="totalEgresos">$0</h2>
                            </div>
                            <i class="bi bi-credit-card" style="font-size: 3rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="card-title"><i class="bi bi-graph-up"></i> Balance</h5>
                                <h2 id="totalGanancias">$0</h2>
                            </div>
                            <i class="bi bi-piggy-bank" style="font-size: 3rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección de Gestión de Usuarios (inicialmente oculta) -->
        <div id="seccionUsuarios" style="display: none;">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-person-plus"></i> Nuevo Usuario</h5>
                </div>
                <div class="card-body">
                    <form id="formUsuario">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="newUsername" class="form-label">
                                    <i class="bi bi-person"></i> Usuario
                                </label>
                                <input type="text" class="form-control" id="newUsername" required>
                            </div>
                            <div class="col-md-3">
                                <label for="newPassword" class="form-label">
                                    <i class="bi bi-lock"></i> Contraseña
                                </label>
                                <input type="password" class="form-control" id="newPassword" required>
                            </div>
                            <div class="col-md-3">
                                <label for="newNombre" class="form-label">
                                    <i class="bi bi-person-badge"></i> Nombre
                                </label>
                                <input type="text" class="form-control" id="newNombre" required>
                            </div>
                            <div class="col-md-3">
                                <label for="newEmail" class="form-label">
                                    <i class="bi bi-envelope"></i> Email
                                </label>
                                <input type="email" class="form-control" id="newEmail" required>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-plus-lg"></i> Crear Usuario
                                </button>
                            </div>
                        </div>
                    </form>
                    <div id="mensajeUsuario" class="mt-3"></div>
                </div>
            </div>

            <!-- Tabla de Usuarios -->
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="bi bi-people"></i> Lista de Usuarios</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th><i class="bi bi-person"></i> Usuario</th>
                                    <th><i class="bi bi-person-badge"></i> Nombre</th>
                                    <th><i class="bi bi-envelope"></i> Email</th>
                                    <th><i class="bi bi-calendar3"></i> Fecha Creación</th>
                                    <th class="text-center"><i class="bi bi-gear"></i> Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tablaUsuarios">
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Cargando...</span>
                                        </div>
                                        <p class="mt-2 mb-0 text-muted">Cargando usuarios...</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección de Transacciones (visible por defecto) -->
        <div id="seccionTransacciones">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Nueva Transacción</h5>
            </div>
            <div class="card-body">
                <form id="formTransaccion">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="tipo" class="form-label">
                                <i class="bi bi-tag"></i> Tipo
                            </label>
                            <select class="form-select" id="tipo" name="tipo" required>
                                <option value="">Seleccionar...</option>
                                <option value="ingreso">💰 Ingreso</option>
                                <option value="egreso">💸 Egreso</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="monto" class="form-label">
                                <i class="bi bi-currency-dollar"></i> Monto (CLP)
                            </label>
                            <input type="number" class="form-control" id="monto" name="monto" step="1" placeholder="0" required>
                        </div>
                        <div class="col-md-4">
                            <label for="descripcion" class="form-label">
                                <i class="bi bi-chat-left-text"></i> Descripción
                            </label>
                            <input type="text" class="form-control" id="descripcion" name="descripcion" placeholder="Ej: Pago de arriendo" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-plus-lg"></i> Agregar
                            </button>
                        </div>
                    </div>
                </form>
                <div id="mensajeFormulario" class="mt-3"></div>
            </div>
        </div>

        <!-- Tabla de Transacciones -->
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="bi bi-list-ul"></i> Transacciones del Mes</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th><i class="bi bi-calendar3"></i> Fecha</th>
                                <th><i class="bi bi-tag"></i> Tipo</th>
                                <th><i class="bi bi-chat-left-text"></i> Descripción</th>
                                <th><i class="bi bi-currency-dollar"></i> Monto</th>
                                <th class="text-center"><i class="bi bi-gear"></i> Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tablaTransacciones">
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Cargando...</span>
                                    </div>
                                    <p class="mt-2 mb-0 text-muted">Cargando transacciones...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/app.js"></script>
</body>
</html>
