<?php
// Seguridad extra (aunque el router ya lo hace)
if (!isset($_SESSION['user_id']) || !isset($tool)) {
    header("Location: /ia_menudeo/public/login");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($tool['nombre']); ?> | IA Menudeo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/ia_menudeo/public/dashboard">⬅ Volver al Dashboard</a>
            <span class="navbar-text text-light">
                Herramienta: <strong><?php echo htmlspecialchars($tool['nombre']); ?></strong>
            </span>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Área de Trabajo</h4>
                    </div>
                    <div class="card-body">
                        
                        <div class="alert alert-info">
                            <strong>Costo por uso:</strong> $<?php echo number_format($tool['costo_por_uso'], 2); ?>
                            <br>
                            <small>Se descontará de tu saldo al procesar.</small>
                        </div>

                        <form action="/ia_menudeo/public/process" method="POST">
                            <input type="hidden" name="tool_id" value="<?php echo $tool['id']; ?>">
                            
                            <div class="mb-3">
                                <label for="prompt" class="form-label">Describe lo que necesitas:</label>
                                <textarea class="form-control" id="prompt" name="prompt" rows="5" placeholder="Ej: Escribe un poema sobre el café..."></textarea>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100">
                                ✨ Generar Resultado
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>