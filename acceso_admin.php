<?php
require_once "db.php";
require_once "seguridad.php";

if (!empty($_SESSION["admin_id"])) {
    header("Location: respuestas.php");
    exit;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals($_SESSION["token"], $_POST["token"] ?? "")) {
        $mensaje = "Solicitud no válida.";

    } else {

        $usuario = trim($_POST["usuario"] ?? "");
        $contrasena = $_POST["contrasena"] ?? "";

        // Identificador privado basado en la IP del visitante.
        $ip = $_SERVER["REMOTE_ADDR"] ?? "desconocida";
        $identificador = hash("sha256", $ip);

        try {

            $pdo->beginTransaction();

            // Crea el registro si todavía no existe.
            $sql = "INSERT IGNORE INTO intentos_acceso
                    (identificador, intentos, bloqueado_hasta)
                    VALUES (:identificador, 0, NULL)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":identificador" => $identificador
            ]);

            // Bloquea el registro mientras se revisa el acceso.
            $sql = "SELECT intentos,
                           (bloqueado_hasta IS NOT NULL
                           AND bloqueado_hasta > NOW()) AS esta_bloqueado,
                           (bloqueado_hasta IS NOT NULL
                           AND bloqueado_hasta <= NOW()) AS bloqueo_vencido
                    FROM intentos_acceso
                    WHERE identificador = :identificador
                    FOR UPDATE";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":identificador" => $identificador
            ]);

            $registro = $stmt->fetch();

            if ($registro["esta_bloqueado"]) {

                $pdo->commit();
                $mensaje = "Demasiados intentos. Intenta nuevamente en 15 minutos.";

            } else {

                // Busca al administrador.
                $sql = "SELECT id, usuario, contrasena
                        FROM administradores
                        WHERE usuario = :usuario
                        LIMIT 1";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ":usuario" => $usuario
                ]);

                $admin = $stmt->fetch();

                if ($admin && password_verify($contrasena, $admin["contrasena"])) {

                    // El acceso correcto reinicia el contador.
                    $sql = "DELETE FROM intentos_acceso
                            WHERE identificador = :identificador";

                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        ":identificador" => $identificador
                    ]);

                    $pdo->commit();

                    session_regenerate_id(true);

                    $_SESSION["admin_id"] = $admin["id"];
                    $_SESSION["admin_usuario"] = $admin["usuario"];
                    $_SESSION["token"] = bin2hex(random_bytes(32));

                    header("Location: respuestas.php");
                    exit;

                } else {

                    // Si el bloqueo anterior venció, comienza desde cero.
                    if ($registro["bloqueo_vencido"]) {
                        $intentos = 1;
                    } else {
                        $intentos = (int)$registro["intentos"] + 1;
                    }

                    if ($intentos >= 5) {

                        $sql = "UPDATE intentos_acceso
                                SET intentos = :intentos,
                                    bloqueado_hasta = DATE_ADD(NOW(), INTERVAL 15 MINUTE)
                                WHERE identificador = :identificador";

                    } else {

                        $sql = "UPDATE intentos_acceso
                                SET intentos = :intentos,
                                    bloqueado_hasta = NULL
                                WHERE identificador = :identificador";
                    }

                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        ":intentos" => $intentos,
                        ":identificador" => $identificador
                    ]);

                    $pdo->commit();

                    if ($intentos >= 5) {
                        $mensaje = "Demasiados intentos. Intenta nuevamente en 15 minutos.";
                    } else {
                        $mensaje = "Usuario o contraseña incorrectos.";
                    }
                }
            }

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());
            $mensaje = "No fue posible procesar el acceso. Intenta más tarde.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso administrativo</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400..900&family=Kodchasan&family=Kode+Mono:wght@400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
</head>
<body>

    <main class="login">
        <h1>Panel administrativo</h1>
        <p>Ingresa tus datos para consultar las respuestas.</p>

        <p class="mensaje"><?php echo escapar($mensaje); ?></p>

        <form method="POST">
            <input type="hidden" name="token"
                   value="<?php echo escapar($_SESSION["token"]); ?>">

            <label>Usuario</label>
            <input type="text" name="usuario" required maxlength="50">

            <label>Contraseña</label>
            <input type="password" name="contrasena" required>

            <button type="submit">Iniciar sesión</button>
        </form>

        <a href="index.php">Volver al sitio</a>
    </main>

</body>
</html>
