<?php
// public/index.php

// 1. Iniciamos sesión y definimos la RUTA BASE
session_start();
define('BASE_PATH', dirname(__DIR__)); 

// 2. Procesamos la URL para Rutas Limpias
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

// Limpieza para que funcione en XAMPP con subcarpetas
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$path = str_replace($scriptDir, '', $path);

// Si está vacío, mandamos al login
if ($path == '' || $path == '/') {
    $path = '/login'; 
}

// 3. ROUTER (El Cerebro)
switch ($path) {
    
    // --- LOGIN ---
    case '/login':
        // A. LÓGICA: Si enviaron datos (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once BASE_PATH . '/config/db.php';
            $db = (new Database())->connect();

            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $stmt = $db->prepare("SELECT id, nombre, password FROM usuarios WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nombre'];
                header("Location: /ia_menudeo/public/dashboard");
                exit;
            } else {
                $error = "Correo o contraseña incorrectos.";
            }
        }

        // B. VISTA
        if (file_exists(BASE_PATH . '/views/login.php')) {
            require BASE_PATH . '/views/login.php';
        } else {
            echo "<h2>Falta crear la vista: /views/login.php</h2>";
        }
        break;

    // --- NUEVO: LOGIN DE INVITADO ---
    case '/guest-login':
        $_SESSION['user_id'] = 'guest'; 
        $_SESSION['user_name'] = 'Invitado Curioso';
        $_SESSION['saldo'] = 0.00; 
        
        header("Location: /ia_menudeo/public/dashboard");
        exit;
        break;

    // --- NUEVO: REGISTRO (Unificado: Vista y Proceso) ---
    case '/register':
        // A. LÓGICA (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once BASE_PATH . '/config/db.php';
            $db = (new Database())->connect();

            $nombre = $_POST['nombre'] ?? '';
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($nombre) || empty($email) || empty($password)) {
                $error = "Todos los campos son obligatorios";
            } else {
                // Verificar si existe el correo
                $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = :email");
                $stmt->execute([':email' => $email]);
                
                if ($stmt->rowCount() > 0) {
                    $error = "El correo ya está registrado";
                } else {
                    // Crear usuario
                    $hash = password_hash($password, PASSWORD_BCRYPT);
                    // Insertamos con saldo DE REGALO: 50.00
                    $sql = "INSERT INTO usuarios (nombre, email, password, saldo) VALUES (:nombre, :email, :pass, 50.00)";
                    $stmt = $db->prepare($sql);
                    
                    try {
                        $stmt->execute([':nombre' => $nombre, ':email' => $email, ':pass' => $hash]);
                        
                        // Opcional: Registrar transacción de regalo
                        $nuevo_id = $db->lastInsertId();
                        $stmtTrans = $db->prepare("INSERT INTO transacciones (usuario_id, monto, tipo) VALUES (:uid, 50.00, 'recarga')");
                        $stmtTrans->execute([':uid' => $nuevo_id]);

                        // Redirigir al login con mensaje de éxito
                        header("Location: /ia_menudeo/public/login?success=1");
                        exit;
                    } catch (PDOException $e) {
                        $error = "Error en base de datos: " . $e->getMessage();
                    }
                }
            }
        }

        // B. VISTA
        if (file_exists(BASE_PATH . '/views/register.php')) {
            require BASE_PATH . '/views/register.php';
        } else {
            echo "<h2>Falta crear la vista: /views/register.php</h2>";
        }
        break;

    // --- DASHBOARD ---
    case '/dashboard':
        if (!isset($_SESSION['user_id'])) {
            header("Location: /ia_menudeo/public/login");
            exit;
        }

        require_once BASE_PATH . '/config/db.php';
        $db = (new Database())->connect();

        // 1. Traemos las herramientas
        $stmt = $db->query("SELECT * FROM herramientas");
        $herramientas = $stmt->fetchAll();

        // 2. Traemos saldo (con protección para Invitado)
        if ($_SESSION['user_id'] === 'guest') {
            // Simulamos usuario vacío con saldo 0 para que no falle la vista
            $usuario_actual = ['saldo' => 0.00, 'nombre' => 'Invitado'];
        } else {
            // Usuario Real: Consultamos BD
            $stmtUser = $db->prepare("SELECT saldo, nombre FROM usuarios WHERE id = :id");
            $stmtUser->execute([':id' => $_SESSION['user_id']]);
            $usuario_actual = $stmtUser->fetch();
        }

        if (file_exists(BASE_PATH . '/views/dashboard.php')) {
            require BASE_PATH . '/views/dashboard.php';
        } else {
            echo "<h2>Falta crear la vista: /views/dashboard.php</h2>";
        }
        break;

    // --- VISTA DE HERRAMIENTA ---
    case '/tool':
        if (!isset($_SESSION['user_id'])) {
            header("Location: /ia_menudeo/public/login");
            exit;
        }

        $slug = $_GET['slug'] ?? null;
        if (!$slug) {
            header("Location: /ia_menudeo/public/dashboard");
            exit;
        }

        require_once BASE_PATH . '/config/db.php';
        $db = (new Database())->connect();

        $stmt = $db->prepare("SELECT * FROM herramientas WHERE slug = :slug LIMIT 1");
        $stmt->execute([':slug' => $slug]);
        $tool = $stmt->fetch();

        if (!$tool) {
            header("Location: /ia_menudeo/public/dashboard?error=not_found");
            exit;
        }

        if (file_exists(BASE_PATH . '/views/tool.php')) {
            require BASE_PATH . '/views/tool.php';
        } else {
            echo "<h2>Falta crear la vista: /views/tool.php</h2>";
        }
        break;

    // --- PROCESAR IA (Process) ---
    case '/process':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /ia_menudeo/public/dashboard");
            exit;
        }

        // *** BLOQUEO DE INVITADO ***
        // Si es invitado, lo mandamos a registrarse
        if (isset($_SESSION['user_id']) && $_SESSION['user_id'] === 'guest') {
            $msg = urlencode("⚠️ Modo Invitado: Regístrate para obtener tus $50.00 de regalo y usar la IA.");
            header("Location: /ia_menudeo/public/register?error=$msg");
            exit;
        }

        $tool_id = $_POST['tool_id'];
        $prompt = $_POST['prompt'];
        $user_id = $_SESSION['user_id'];

        require_once BASE_PATH . '/config/db.php';
        $db = (new Database())->connect();

        // 1. Validar Costos
        $stmtTool = $db->prepare("SELECT * FROM herramientas WHERE id = :id");
        $stmtTool->execute([':id' => $tool_id]);
        $toolData = $stmtTool->fetch();

        $stmtUser = $db->prepare("SELECT saldo FROM usuarios WHERE id = :id");
        $stmtUser->execute([':id' => $user_id]);
        $userData = $stmtUser->fetch();

        if ($userData['saldo'] < $toolData['costo_por_uso']) {
            die("<h1>⛔ Saldo Insuficiente</h1><a href='/ia_menudeo/public/dashboard'>Volver</a>");
        }

        // 2. SIMULACIÓN IA
        $fake_result_text = "";
        $fake_result_img = null;

        if ($toolData['slug'] == 'generador-imagen') {
            $fake_result_text = "Imagen generada con éxito: " . $prompt;
            $fake_result_img = "https://placehold.co/600x400?text=" . urlencode($prompt);
        } else {
            $fake_result_text = "🤖 [IA]: Respuesta generada para '$prompt'.";
        }

        try {
            // 3. TRANSACCIÓN
            $db->beginTransaction();

            $nuevo_saldo = $userData['saldo'] - $toolData['costo_por_uso'];
            $stmtUpdate = $db->prepare("UPDATE usuarios SET saldo = :saldo WHERE id = :id");
            $stmtUpdate->execute([':saldo' => $nuevo_saldo, ':id' => $user_id]);

            $stmtHistory = $db->prepare("INSERT INTO trabajos (usuario_id, herramienta_id, prompt_usado, resultado_texto, resultado_archivo_url) VALUES (:uid, :hid, :prompt, :res_txt, :res_url)");
            $stmtHistory->execute([
                ':uid' => $user_id,
                ':hid' => $tool_id,
                ':prompt' => $prompt,
                ':res_txt' => $fake_result_text,
                ':res_url' => $fake_result_img
            ]);

            $db->commit();
            header("Location: /ia_menudeo/public/history");
            exit;

        } catch (Exception $e) {
            $db->rollBack();
            echo "Error: " . $e->getMessage();
        }
        break;

    // --- HISTORIAL ---
    case '/history':
        if (!isset($_SESSION['user_id'])) {
            header("Location: /ia_menudeo/public/login");
            exit;
        }

        // Si es invitado, no tiene historial
        if ($_SESSION['user_id'] === 'guest') {
            die("<h1>Los invitados no tienen historial. <a href='/ia_menudeo/public/register'>Regístrate aquí</a></h1>");
        }

        require_once BASE_PATH . '/config/db.php';
        $db = (new Database())->connect();

        $sql = "SELECT t.*, h.nombre as nombre_herramienta 
                FROM trabajos t 
                JOIN herramientas h ON t.herramienta_id = h.id 
                WHERE t.usuario_id = :uid 
                ORDER BY t.fecha_creacion DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([':uid' => $_SESSION['user_id']]);
        $trabajos = $stmt->fetchAll();

        if (file_exists(BASE_PATH . '/views/history.php')) {
            require BASE_PATH . '/views/history.php';
        } else {
            echo "<h2>Falta crear: /views/history.php</h2>";
        }
        break;
        
    // --- LOGOUT ---
    case '/logout':
        session_destroy();
        header("Location: /ia_menudeo/public/login");
        exit;
        break;

    default:
        http_response_code(404);
        echo "<h1>Error 404</h1>";
        echo "<p>Ruta no encontrada: <strong>" . htmlspecialchars($path) . "</strong></p>";
        break;
}
?>