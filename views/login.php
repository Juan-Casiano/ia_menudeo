<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | IA Menudeo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            background: white;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h3 class="text-center mb-4">Iniciar Sesión</h3>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger text-center" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success text-center" role="alert">
                ¡Registro exitoso! Ya tienes tus $50. Ingresa ahora.
            </div>
        <?php endif; ?>
        
        <form action="/ia_menudeo/public/login" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Correo Electrónico</label>
                <input type="email" class="form-control" id="email" name="email" required placeholder="admin@ejemplo.com">
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="password" name="password" required placeholder="********">
            </div>

            <div class="d-grid gap-2 mb-3">
                <button type="submit" class="btn btn-primary">Ingresar</button>
            </div>

            <div class="d-grid gap-2">
                <a href="/ia_menudeo/public/guest-login" class="btn btn-outline-secondary">
                    👀 Echar un vistazo (Entrar como Invitado)
                </a>
            </div>
        </form>

        <div class="mt-4 text-center">
            <p class="mb-0">¿No tienes cuenta?</p>
            <a href="/ia_menudeo/public/register" class="text-decoration-none fw-bold">
                🎁 Regístrate y recibe $50 gratis
            </a>
        </div>

        <div class="mt-3 text-center">
            <small class="text-muted">Sistema IA Menudeo v1.0</small>
        </div>
    </div>

</body>
</html>