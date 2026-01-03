<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Trabajos | IA Menudeo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/ia_menudeo/public/dashboard">⬅ Volver al Dashboard</a>
            <span class="navbar-text">Historial de Trabajos</span>
        </div>
    </nav>

    <div class="container">
        <h3 class="mb-3">Tus Generaciones Recientes</h3>

        <?php if (empty($trabajos)): ?>
            <div class="alert alert-info">Aún no has generado nada. ¡Ve al Dashboard y usa una herramienta!</div>
        <?php else: ?>
            
            <div class="list-group">
                <?php foreach ($trabajos as $job): ?>
                <div class="list-group-item list-group-item-action mb-3 shadow-sm border rounded">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1 text-primary"><?php echo htmlspecialchars($job['nombre_herramienta']); ?></h5>
                        <small class="text-muted"><?php echo $job['fecha_creacion']; ?></small>
                    </div>
                    
                    <p class="mb-1"><strong>Tu petición:</strong> <em><?php echo htmlspecialchars($job['prompt_usado']); ?></em></p>
                    
                    <div class="p-3 bg-light border rounded mt-2">
                        <strong>Resultado IA:</strong><br>
                        <?php echo nl2br(htmlspecialchars($job['resultado_texto'])); ?>
                        
                        <?php if ($job['resultado_archivo_url']): ?>
                            <div class="mt-3">
                                <img src="<?php echo $job['resultado_archivo_url']; ?>" class="img-fluid rounded" style="max-height: 300px;">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </div>

</body>
</html>