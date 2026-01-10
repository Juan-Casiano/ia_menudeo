<?php
// views/dashboard.php

if (!isset($_SESSION['user_id'])) {
    header("Location: /ia_menudeo/public/login");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | IA Menudeo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Estilo para los botones rápidos de dinero */
        .monto-rapido { cursor: pointer; transition: all 0.2s; }
        .monto-rapido:hover { transform: scale(1.1); }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">🤖 IA Menudeo</a>
            <div class="d-flex text-light align-items-center">
                <span class="me-3">Hola, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></span>
                <span class="badge bg-success fs-6 me-3">
                    $<?php echo number_format($usuario_actual['saldo'] ?? 0, 2); ?>
                </span>
                <a href="/ia_menudeo/public/logout" class="btn btn-sm btn-outline-danger">Salir</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">

        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card mb-5 shadow border-success">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">💳 Mi Billetera (Pago por Uso)</h5>
                <small>Sin suscripciones forzosas</small>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h6 class="text-muted">Saldo Disponible:</h6>
                        <h2 class="display-4 fw-bold text-success">
                            $<?php echo number_format($usuario_actual['saldo'] ?? 0, 2); ?>
                        </h2>
                        <p class="small text-muted">Recarga exactamente lo que necesites usar.</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <button type="button" class="btn btn-dark btn-lg w-100 mb-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalPago">
                            ➕ Recargar Saldo
                        </button>
                        <form action="/ia_menudeo/public/gastar" method="POST" class="d-inline">
                             <button type="submit" class="btn btn-sm btn-outline-danger w-100 border-0" title="Simular consumo de API">
                                🧪 Test: Simular Gasto ($2.50)
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <h2 class="mb-4">Herramientas Disponibles</h2>
        <div class="row">
            <?php if (empty($herramientas)): ?>
                <div class="col-12"><div class="alert alert-warning">No hay herramientas activas.</div></div>
            <?php else: ?>
                <?php foreach ($herramientas as $tool): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body text-center">
                            <h5 class="card-title text-primary"><?php echo htmlspecialchars($tool['nombre']); ?></h5>
                            <p class="card-text text-muted">Pago exacto por uso.</p>
                            <h3 class="fw-bold">$<?php echo number_format($tool['costo_por_uso'], 2); ?> <small class="fs-6 text-muted">/ uso</small></h3>
                            <a href="/ia_menudeo/public/tool?slug=<?php echo $tool['slug']; ?>" class="btn btn-primary w-100 mt-3">Usar Herramienta</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="modal fade" id="modalPago" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">🔒 Recarga Personalizada</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                
                <form action="/ia_menudeo/public/recargar" method="POST" id="formPago">
                    <div class="modal-body">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">¿Cuánto quieres recargar?</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">$</span>
                                <input type="number" name="monto" id="inputMonto" class="form-control fw-bold text-success" placeholder="Ej: 25.00" min="1" step="0.50" required>
                            </div>
                            <div class="form-text">Monto libre (Mínimo $1.00 MXN). Sin comisiones ocultas.</div>
                            
                            <div class="mt-2">
                                <span class="badge bg-secondary monto-rapido" onclick="setMonto(20)">$20</span>
                                <span class="badge bg-secondary monto-rapido" onclick="setMonto(50)">$50</span>
                                <span class="badge bg-secondary monto-rapido" onclick="setMonto(100)">$100</span>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="form-label">Número de Tarjeta</label>
                            <div class="input-group">
                                <span class="input-group-text">💳</span>
                                <input type="text" class="form-control" id="inputTarjeta" placeholder="0000 0000 0000 0000" maxlength="19">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Vencimiento</label>
                                <input type="text" class="form-control" id="inputVencimiento" placeholder="MM/AA" maxlength="5">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">CVV</label>
                                <input type="password" class="form-control" placeholder="123" maxlength="3">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nombre del Titular</label>
                            <input type="text" class="form-control" placeholder="Como aparece en la tarjeta">
                        </div>
                    
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success fw-bold w-100" id="btnPagar">
                            ✅ PAGAR AHORA
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Función para los botones rápidos ($20, $50...)
        function setMonto(cantidad) {
            document.getElementById('inputMonto').value = cantidad;
        }

        // 1. Formatear Tarjeta
        document.getElementById('inputTarjeta').addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, ''); 
            value = value.substring(0, 16); 
            let formatted = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formatted;
        });

        // 2. Formatear Fecha
        document.getElementById('inputVencimiento').addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, ''); 
            if (value.length > 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });

        // 3. Simular Procesando
        document.getElementById('formPago').addEventListener('submit', function(e) {
            let btn = document.getElementById('btnPagar');
            btn.innerHTML = '🔄 Procesando...';
            btn.disabled = true;
        });
    </script>

</body>
</html>