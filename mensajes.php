<?php
require_once "db.php";

$sql = "SELECT mensaje_apoyo
        FROM formulario
        WHERE estado_publicacion = 'Aprobado'
        AND mensaje_apoyo IS NOT NULL
        AND TRIM(mensaje_apoyo) <> ''
        ORDER BY id DESC";

$stmt = $pdo->query($sql);
$mensajes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muro de mensajes | Hablemos del Bullying</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400..900&family=Kodchasan&family=Kode+Mono:wght@400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="mensajes.css">
</head>

<body>
    <header class="encabezado">
        <div class="logo">
            <img src="images.jpg" alt="Logo de Hablemos del Bullying">
            <div>
                <h1>Hablemos del Bullying</h1>
                <p>Una comunidad segura comienza con el respeto</p>
            </div>
        </div>

        <nav class="navegacion">
            <a href="index.php">Volver al inicio</a>
        </nav>
    </header>


    <main class="contenedor">

        <section class="presentacion">
            <h2>Palabras que acompañan</h2>

            <p>
                Un espacio para compartir mensajes de apoyo,
                respeto y solidaridad. A veces, unas palabras
                pueden recordarnos que no estamos solos.
            </p>
        </section>

        <section class="muro">

            <?php if (count($mensajes) > 0): ?>

                <?php foreach ($mensajes as $mensaje): ?>

                    <article class="tarjeta-mensaje">
                        <span class="comilla">“</span>

                        <p>
                            <?php
                            echo nl2br(
                                htmlspecialchars(
                                    $mensaje["mensaje_apoyo"],
                                    ENT_QUOTES | ENT_SUBSTITUTE,
                                    "UTF-8"
                                )
                            );
                            ?>
                        </p>

                        <span class="autor">Mensaje anónimo</span>
                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="sin-mensajes">
                    <h3>¡Este espacio está esperando tus palabras!</h3>

                    <p>
                        Todavía no hay mensajes publicados.
                        Cuando se compartan y sean aprobados,
                        aparecerán aquí.
                    </p>

                    <a href="formulario.php" class="boton">
                        Participar en la encuesta
                    </a>
                </div>

            <?php endif; ?>

        </section>

    </main>
    <footer class="pie-pagina">
        <div>
            <h3> Hablemos del Bullying </h3>
            <p> Un espacio de respeto y apoyo</p>
        </div>
        
        <p class="copyright"> Corvus Tecnhologies  </p>
    </footer>

</body>
</html>