<?php
// (La seguridad ya la maneja el index.php, pero no estorba dejarla aquí por si acaso)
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
        <h2 class="mb-4">Herramientas Disponibles</h2>
        
        <div class="row">
            <?php if (empty($herramientas)): ?>
                <div class="col-12">
                    <div class="alert alert-warning">No hay herramientas activas en este momento.</div>
                </div>
            <?php else: ?>
                
                <?php foreach ($herramientas as $tool): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body text-center">
                            <h5 class="card-title text-primary"><?php echo htmlspecialchars($tool['nombre']); ?></h5>
                            <p class="card-text text-muted">
                                Genera contenido de alta calidad usando inteligencia artificial.
                            </p>
                            <h3 class="fw-bold">$<?php echo number_format($tool['costo_por_uso'], 2); ?> <small class="fs-6 text-muted">/ uso</small></h3>
                            
                            <a href="/ia_menudeo/public/tool?slug=<?php echo $tool['slug']; ?>" class="btn btn-primary w-100 mt-3">
                                Usar Herramienta
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            <?php endif; ?>
        </div>
    </div>

</body>
</html>