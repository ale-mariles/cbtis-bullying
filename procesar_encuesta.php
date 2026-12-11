<?php
// Recibe y guarda las respuestas de la encuesta sobre bullying.

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formulario.php");
    exit;
}

require_once __DIR__ . "/db.php";

// Comprueba que una respuesta individual sea texto y no supere el límite.
function obtenerTexto(string $campo, int $maximo = 1000): string
{
    $valor = $_POST[$campo] ?? "";

    if (!is_string($valor)) {
        throw new InvalidArgumentException("Se recibió un dato no válido.");
    }

    $valor = trim($valor);

    if (mb_strlen($valor, "UTF-8") > $maximo) {
        throw new InvalidArgumentException("Una de tus respuestas supera el límite permitido.");
    }

    return $valor;
}

// Comprueba que una respuesta pertenezca a las opciones permitidas.
function obtenerOpcion(string $campo, array $opciones): string
{
    $valor = obtenerTexto($campo, 100);

    if (!in_array($valor, $opciones, true)) {
        throw new InvalidArgumentException("Falta una respuesta obligatoria o contiene una opción no válida.");
    }

    return $valor;
}

// Comprueba las respuestas de tipo checkbox.
function obtenerCasillas(string $campo, array $opcionesPermitidas): string
{
    $valores = $_POST[$campo] ?? [];

    if (!is_array($valores) || count($valores) > count($opcionesPermitidas)) {
        throw new InvalidArgumentException("Una de las selecciones no es válida.");
    }

    $seleccionadas = [];

    foreach ($valores as $valor) {
        if (!is_string($valor) || !in_array($valor, $opcionesPermitidas, true)) {
            throw new InvalidArgumentException("Se recibió una selección no válida.");
        }

        if (!in_array($valor, $seleccionadas, true)) {
            $seleccionadas[] = $valor;
        }
    }

    return implode(", ", $seleccionadas);
}

try {
    // Validación de números.
    $edad = filter_var($_POST["edad"] ?? null, FILTER_VALIDATE_INT);
    $grado = filter_var($_POST["grado"] ?? null, FILTER_VALIDATE_INT);

    if ($edad === false || $edad === null || $edad < 12 || $edad > 99) {
        throw new InvalidArgumentException("La edad debe ser un número entre 12 y 99.");
    }

    if ($grado === false || $grado === null || $grado < 1 || $grado > 6) {
        throw new InvalidArgumentException("El semestre debe ser un número del 1 al 6.");
    }

    // Validación de respuestas de opción única.
    $presenciado = obtenerOpcion("presenciado", ["Sí", "No", "No estoy seguro/a"]);
    $diferencia = obtenerOpcion("diferencia", ["Sí", "Más o menos", "No"]);
    $frecuencia = obtenerOpcion("frecuencia", ["Nunca", "Rara vez", "Algunas veces", "Frecuentemente"]);
    $ayuda = obtenerOpcion("ayuda", ["Sí", "No"]);
    $seguridad = obtenerOpcion("seguridad", ["Sí", "Más o menos", "No"]);
    $afecta_rendimiento = obtenerOpcion("afecta_rendimiento", ["Sí", "No", "Tal vez"]);
    $informacion_alumnado = obtenerOpcion("informacion_alumnado", [
        "Muy informado",
        "Medianamente informado",
        "Poco informado",
        "Nada informado"
    ]);
    $docentes_identificacion = obtenerOpcion("docentes_identificacion", [
        "Sí",
        "No",
        "Algunas veces",
        "No estoy seguro/a"
    ]);
    $recibio_informacion = obtenerOpcion("recibio_informacion", ["Sí", "No", "No lo recuerdo"]);
    $participacion_estudiantes = obtenerOpcion("participacion_estudiantes", [
        "Muy importante",
        "Poco importante",
        "Nada importante"
    ]);

    // Validación de respuestas de casillas múltiples.
    $medidas_prevencion = obtenerCasillas("medidas_prevencion", [
        "Buzón de denuncia anónima",
        "Pláticas y talleres",
        "Mayor supervisión",
        "Atención y orientación psicológica",
        "Seguimiento de los casos"
    ]);

    $lugares = obtenerCasillas("lugares", [
        "Salones de clase",
        "Patio o áreas comunes",
        "Baños",
        "Pasillos o escaleras",
        "Redes sociales o internet",
        "Fuera de la institución"
    ]);

    $tipos_conocidos = obtenerCasillas("tipos_conocidos", [
        "Físico",
        "Verbal",
        "Psicológico o emocional",
        "Social o relacional",
        "Ciberbullying"
    ]);

    $motivos_no_denuncia = obtenerCasillas("motivos_no_denuncia", [
        "Miedo a represalias",
        "Vergüenza",
        "No saber con quién acudir",
        "Pensar que no les creerán",
        "Creer que la situación no cambiará"
    ]);

    $acciones_institucion = obtenerCasillas("acciones_institucion", [
        "Escuchar a las personas involucradas",
        "Investigar lo sucedido",
        "Informar a las familias cuando corresponda",
        "Brindar orientación y apoyo",
        "Dar seguimiento al caso"
    ]);

    // Los campos de texto opcionales se guardan vacíos si no se contestan.
    $sugerencias = obtenerTexto("sugerencias");
    $reaccion_testigo = obtenerTexto("reaccion_testigo");
    $mensaje_apoyo = obtenerTexto("mensaje_apoyo");

    // Inserción segura: los valores se envían por separado de la consulta SQL.
    $sql = "INSERT INTO formulario (
        edad,
        presenciado,
        diferencia,
        frecuencia,
        ayuda,
        seguridad,
        sugerencias,
        medidas_prevencion,
        grado,
        lugares,
        tipos_conocidos,
        afecta_rendimiento,
        informacion_alumnado,
        motivos_no_denuncia,
        docentes_identificacion,
        acciones_institucion,
        recibio_informacion,
        participacion_estudiantes,
        reaccion_testigo,
        mensaje_apoyo
    ) VALUES (
        :edad,
        :presenciado,
        :diferencia,
        :frecuencia,
        :ayuda,
        :seguridad,
        :sugerencias,
        :medidas_prevencion,
        :grado,
        :lugares,
        :tipos_conocidos,
        :afecta_rendimiento,
        :informacion_alumnado,
        :motivos_no_denuncia,
        :docentes_identificacion,
        :acciones_institucion,
        :recibio_informacion,
        :participacion_estudiantes,
        :reaccion_testigo,
        :mensaje_apoyo
    )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":edad" => $edad,
        ":presenciado" => $presenciado,
        ":diferencia" => $diferencia,
        ":frecuencia" => $frecuencia,
        ":ayuda" => $ayuda,
        ":seguridad" => $seguridad,
        ":sugerencias" => $sugerencias,
        ":medidas_prevencion" => $medidas_prevencion,
        ":grado" => $grado,
        ":lugares" => $lugares,
        ":tipos_conocidos" => $tipos_conocidos,
        ":afecta_rendimiento" => $afecta_rendimiento,
        ":informacion_alumnado" => $informacion_alumnado,
        ":motivos_no_denuncia" => $motivos_no_denuncia,
        ":docentes_identificacion" => $docentes_identificacion,
        ":acciones_institucion" => $acciones_institucion,
        ":recibio_informacion" => $recibio_informacion,
        ":participacion_estudiantes" => $participacion_estudiantes,
        ":reaccion_testigo" => $reaccion_testigo,
        ":mensaje_apoyo" => $mensaje_apoyo
    ]);

} catch (InvalidArgumentException $e) {
    http_response_code(422);
    $mensaje = $e->getMessage();
    $exito = false;

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    $mensaje = "No fue posible guardar tus respuestas. Inténtalo más tarde.";
    $exito = false;
}

if (!isset($exito)) {
    $exito = true;
    $mensaje = "¡Tus respuestas se guardaron correctamente! Gracias por participar.";
}

$mensajeSeguro = htmlspecialchars($mensaje, ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de la encuesta | Hablemos del Bullying</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Kodchasan:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="formulario.css">
</head>
<body>
    <main>
        <section class="encuesta">
            <div class="encabezado-seccion">
                <span class="etiqueta">HABLEMOS DEL BULLYING</span>
                <h2><?php echo $exito ? "¡Gracias por participar!" : "No se pudo enviar la encuesta"; ?></h2>
                <p><?php echo $mensajeSeguro; ?></p>
                <p>
                    <a href="<?php echo $exito ? "index.php" : "formulario.php"; ?>">
                        <?php echo $exito ? "Volver al inicio" : "Regresar al formulario"; ?>
                    </a>
                </p>
            </div>
        </section>
    </main>
</body>
</html>
