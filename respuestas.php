<?php
require_once "db.php";
require_once "seguridad.php";

protegerPagina();

$notificacion = "";

// Procesar aprobación o rechazo
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["token"] ?? "";

    if (!hash_equals($_SESSION["token"], $token)) {
        http_response_code(403);
        exit("Solicitud no válida.");
    }

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $estado = $_POST["estado"] ?? "";

    $estadosPermitidos = ["Aprobado", "Rechazado", "Pendiente"];

    if (!$id || !in_array($estado, $estadosPermitidos, true)) {
        $notificacion = "No fue posible procesar la solicitud.";
    } else {

        $sql = "UPDATE formulario
                SET estado_publicacion = :estado
                WHERE id = :id
                AND mensaje_apoyo IS NOT NULL
                AND TRIM(mensaje_apoyo) <> ''";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":estado" => $estado,
            ":id" => $id
        ]);

        header("Location: respuestas.php?actualizado=1");
        exit;
    }
}

// Consultar mensajes pendientes
$sqlPendientes = "SELECT id, mensaje_apoyo
                  FROM formulario
                  WHERE estado_publicacion = 'Pendiente'
                  AND mensaje_apoyo IS NOT NULL
                  AND TRIM(mensaje_apoyo) <> ''
                  ORDER BY id DESC";

$pendientes = $pdo->query($sqlPendientes)->fetchAll();

// Consultar mensajes revisados
$sqlRevisados = "SELECT id, mensaje_apoyo, estado_publicacion
                 FROM formulario
                 WHERE estado_publicacion IN ('Aprobado', 'Rechazado')
                 AND mensaje_apoyo IS NOT NULL
                 AND TRIM(mensaje_apoyo) <> ''
                 ORDER BY id DESC";

$revisados = $pdo->query($sqlRevisados)->fetchAll();

// Consultar todas las respuestas
$sqlRespuestas = "SELECT * FROM formulario ORDER BY id DESC";
$respuestas = $pdo->query($sqlRespuestas)->fetchAll();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administrativo</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>

<main class="panel">

    <header class="encabezado">

        <div>
            <h1>Panel administrativo</h1>
            <p>
                Bienvenido,
                <?php echo escapar($_SESSION["admin_usuario"]); ?>.
            </p>
        </div>

        <form action="cerrar_sesion.php" method="POST">
            <input type="hidden" name="token"
                   value="<?php echo escapar($_SESSION["token"]); ?>">

            <button type="submit" class="salir">
                Cerrar sesión
            </button>
        </form>

    </header>

    <?php if (isset($_GET["actualizado"])): ?>
        <p class="notificacion">
            El estado del mensaje se actualizó correctamente.
        </p>
    <?php endif; ?>

    <p class="mensaje-error">
        <?php echo escapar($notificacion); ?>
    </p>

    <!-- MODERACIÓN DE MENSAJES -->

    <section class="moderacion">

        <h2>Moderación de mensajes</h2>

        <p>
            Revisa los mensajes antes de permitir que aparezcan
            públicamente en el muro.
        </p>

        <h3>Mensajes pendientes</h3>

        <?php if (count($pendientes) > 0): ?>

            <div class="lista-mensajes">

                <?php foreach ($pendientes as $mensaje): ?>

                    <article class="mensaje-admin">

                        <span class="estado pendiente">
                            Pendiente
                        </span>

                        <p>
                            <?php
                            echo nl2br(
                                escapar($mensaje["mensaje_apoyo"])
                            );
                            ?>
                        </p>

                        <small>
                            Registro #<?php echo escapar($mensaje["id"]); ?>
                        </small>

                        <div class="acciones">

                            <form method="POST">
                                <input type="hidden" name="token"
                                    value="<?php echo escapar($_SESSION["token"]); ?>">

                                <input type="hidden" name="id"
                                    value="<?php echo escapar($mensaje["id"]); ?>">

                                <input type="hidden" name="estado"
                                    value="Aprobado">

                                <button type="submit" class="aprobar">
                                    Aprobar
                                </button>
                            </form>

                            <form method="POST">
                                <input type="hidden" name="token"
                                    value="<?php echo escapar($_SESSION["token"]); ?>">

                                <input type="hidden" name="id"
                                    value="<?php echo escapar($mensaje["id"]); ?>">

                                <input type="hidden" name="estado"
                                    value="Rechazado">

                                <button type="submit" class="rechazar">
                                    Rechazar
                                </button>
                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p class="vacio">
                No hay mensajes pendientes por revisar.
            </p>

        <?php endif; ?>


        <!-- HISTORIAL DE MENSAJES -->

        <h3>Mensajes revisados</h3>

        <?php if (count($revisados) > 0): ?>

            <div class="lista-mensajes">

                <?php foreach ($revisados as $mensaje): ?>

                    <article class="mensaje-admin">

                        <span class="estado
                            <?php echo $mensaje["estado_publicacion"] === "Aprobado"
                                ? "aprobado" : "rechazado"; ?>">

                            <?php echo escapar($mensaje["estado_publicacion"]); ?>

                        </span>

                        <p>
                            <?php
                            echo nl2br(
                                escapar($mensaje["mensaje_apoyo"])
                            );
                            ?>
                        </p>

                        <small>
                            Registro #<?php echo escapar($mensaje["id"]); ?>
                        </small>
                        
                        <div class="acciones">

                            <form method="POST">
                                <input type="hidden" name="token"
                                    value="<?php echo escapar($_SESSION["token"]); ?>">

                                <input type="hidden" name="id"
                                    value="<?php echo escapar($mensaje["id"]); ?>">

                                <input type="hidden" name="estado"
                                    value="Pendiente">

                                <button type="submit" class="regresar">
                                    Volver a pendiente
                                </button>
                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p class="vacio">
                Todavía no hay mensajes revisados.
            </p>

        <?php endif; ?>

    </section>


    <!-- RESPUESTAS DE LA ENCUESTA -->

    <section class="respuestas">

        <h2>Respuestas de la encuesta</h2>

        <p>
            Total de registros:
            <strong><?php echo count($respuestas); ?></strong>
        </p>

        <?php if (count($respuestas) > 0): ?>

            <div class="tabla-contenedor">

                <table>

                    <thead>
                        <tr>

                            <?php foreach (array_keys($respuestas[0]) as $columna): ?>

                                <th>
                                    <?php echo escapar($columna); ?>
                                </th>

                            <?php endforeach; ?>

                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($respuestas as $fila): ?>

                            <tr>

                                <?php foreach ($fila as $valor): ?>

                                    <td>
                                        <?php
                                        echo nl2br(escapar($valor));
                                        ?>
                                    </td>

                                <?php endforeach; ?>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <p class="vacio">
                Todavía no hay respuestas registradas.
            </p>

        <?php endif; ?>

    </section>

</main>

</body>
</html>
