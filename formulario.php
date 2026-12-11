<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Encuesta anónima sobre la convivencia y la prevención del bullying en la institución.">
    <title>Encuesta sobre el bullying</title>

    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Kodchasan:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="formulario.css">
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

    <main>
        <section id="encuesta" class="encuesta">
            <div class="encabezado-seccion">
                <span class="etiqueta">TU OPINIÓN CUENTA</span>
                <h2>Encuesta sobre el bullying</h2>
                <p>Responde con sinceridad. Tus respuestas son anónimas y ayudarán a conocer mejor la convivencia escolar.</p>
            </div>

            <form class="formulario" action="procesar_encuesta.php" method="POST">
                <p class="nota-obligatorios"><span>*</span> Los campos marcados son obligatorios.</p>

                <fieldset class="grupo-preguntas">
                    <legend>Información general</legend>

                    <div class="campo">
                        <label for="edad">1. ¿Cuál es tu edad? <span>*</span></label>
                        <input type="number" id="edad" name="edad" min="12" max="99" required>
                    </div>

                    <div class="campo">
                        <p class="pregunta">2. ¿Has presenciado alguna situación que consideres bullying dentro de la institución? <span>*</span></p>
                        <div class="opciones">
                            <label><input type="radio" name="presenciado" value="Sí" required> Sí</label>
                            <label><input type="radio" name="presenciado" value="No"> No</label>
                            <label><input type="radio" name="presenciado" value="No estoy seguro/a"> No estoy seguro/a</label>
                        </div>
                    </div>

                    <div class="campo">
                        <p class="pregunta">3. ¿Sabes diferenciar una broma de una situación de bullying? <span>*</span></p>
                        <div class="opciones">
                            <label><input type="radio" name="diferencia" value="Sí" required> Sí</label>
                            <label><input type="radio" name="diferencia" value="Más o menos"> Más o menos</label>
                            <label><input type="radio" name="diferencia" value="No"> No</label>
                        </div>
                    </div>

                    <div class="campo">
                        <p class="pregunta">4. ¿Con qué frecuencia has observado situaciones de acoso escolar? <span>*</span></p>
                        <div class="opciones">
                            <label><input type="radio" name="frecuencia" value="Nunca" required> Nunca</label>
                            <label><input type="radio" name="frecuencia" value="Rara vez"> Rara vez</label>
                            <label><input type="radio" name="frecuencia" value="Algunas veces"> Algunas veces</label>
                            <label><input type="radio" name="frecuencia" value="Frecuentemente"> Frecuentemente</label>
                        </div>
                    </div>

                    <div class="campo">
                        <p class="pregunta">5. ¿Sabrías con quién acudir para pedir ayuda ante una situación de bullying? <span>*</span></p>
                        <div class="opciones">
                            <label><input type="radio" name="ayuda" value="Sí" required> Sí</label>
                            <label><input type="radio" name="ayuda" value="No"> No</label>
                        </div>
                    </div>

                    <div class="campo">
                        <p class="pregunta">6. ¿Te sentirías seguro/a reportando una situación de bullying a una autoridad escolar? <span>*</span></p>
                        <div class="opciones">
                            <label><input type="radio" name="seguridad" value="Sí" required> Sí</label>
                            <label><input type="radio" name="seguridad" value="Más o menos"> Más o menos</label>
                            <label><input type="radio" name="seguridad" value="No"> No</label>
                        </div>
                    </div>

                    <div class="campo">
                        <label for="sugerencias">7. ¿Qué sugerencias darías para mejorar la convivencia y prevenir el bullying?</label>
                        <textarea id="sugerencias" name="sugerencias" rows="3" maxlength="1000" placeholder="Escribe tus sugerencias..."></textarea>
                    </div>

                    <div class="campo">
                        <p class="pregunta">8. ¿Qué medidas preventivas te gustaría que implementara la institución?</p>
                        <div class="opciones opciones-lista">
                            <label><input type="checkbox" name="medidas_prevencion[]" value="Buzón de denuncia anónima"> Buzón de denuncia anónima</label>
                            <label><input type="checkbox" name="medidas_prevencion[]" value="Pláticas y talleres"> Pláticas y talleres</label>
                            <label><input type="checkbox" name="medidas_prevencion[]" value="Mayor supervisión"> Mayor supervisión</label>
                            <label><input type="checkbox" name="medidas_prevencion[]" value="Atención y orientación psicológica"> Atención y orientación psicológica</label>
                            <label><input type="checkbox" name="medidas_prevencion[]" value="Seguimiento de los casos"> Seguimiento de los casos</label>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="grupo-preguntas">
                    <legend>Experiencias y conocimiento</legend>

                    <div class="campo">
                        <label for="grado">9. ¿En qué semestre te encuentras? <span>*</span></label>
                        <input type="number" id="grado" name="grado" min="1" max="6" required>
                        <small>Escribe un número del 1 al 6.</small>
                    </div>

                    <div class="campo">
                        <p class="pregunta">10. ¿En qué lugares consideras que ocurre con mayor frecuencia el bullying?</p>
                        <div class="opciones opciones-lista">
                            <label><input type="checkbox" name="lugares[]" value="Salones de clase"> Salones de clase</label>
                            <label><input type="checkbox" name="lugares[]" value="Patio o áreas comunes"> Patio o áreas comunes</label>
                            <label><input type="checkbox" name="lugares[]" value="Baños"> Baños</label>
                            <label><input type="checkbox" name="lugares[]" value="Pasillos o escaleras"> Pasillos o escaleras</label>
                            <label><input type="checkbox" name="lugares[]" value="Redes sociales o internet"> Redes sociales o internet</label>
                            <label><input type="checkbox" name="lugares[]" value="Fuera de la institución"> Fuera de la institución</label>
                        </div>
                    </div>

                    <div class="campo">
                        <p class="pregunta">11. ¿Qué tipos de bullying conoces?</p>
                        <div class="opciones opciones-lista">
                            <label><input type="checkbox" name="tipos_conocidos[]" value="Físico"> Físico</label>
                            <label><input type="checkbox" name="tipos_conocidos[]" value="Verbal"> Verbal</label>
                            <label><input type="checkbox" name="tipos_conocidos[]" value="Psicológico o emocional"> Psicológico o emocional</label>
                            <label><input type="checkbox" name="tipos_conocidos[]" value="Social o relacional"> Social o relacional</label>
                            <label><input type="checkbox" name="tipos_conocidos[]" value="Ciberbullying"> Ciberbullying</label>
                        </div>
                    </div>

                    <div class="campo">
                        <p class="pregunta">12. ¿Consideras que el bullying puede afectar el rendimiento académico de una persona? <span>*</span></p>
                        <div class="opciones">
                            <label><input type="radio" name="afecta_rendimiento" value="Sí" required> Sí</label>
                            <label><input type="radio" name="afecta_rendimiento" value="No"> No</label>
                            <label><input type="radio" name="afecta_rendimiento" value="Tal vez"> Tal vez</label>
                        </div>
                    </div>

                    <div class="campo">
                        <p class="pregunta">13. ¿Qué tan informado consideras que está el alumnado sobre el bullying? <span>*</span></p>
                        <div class="opciones">
                            <label><input type="radio" name="informacion_alumnado" value="Muy informado" required> Muy informado</label>
                            <label><input type="radio" name="informacion_alumnado" value="Medianamente informado"> Medianamente informado</label>
                            <label><input type="radio" name="informacion_alumnado" value="Poco informado"> Poco informado</label>
                            <label><input type="radio" name="informacion_alumnado" value="Nada informado"> Nada informado</label>
                        </div>
                    </div>

                    <div class="campo">
                        <p class="pregunta">14. ¿Por qué crees que algunas personas no denuncian una situación de bullying?</p>
                        <div class="opciones opciones-lista">
                            <label><input type="checkbox" name="motivos_no_denuncia[]" value="Miedo a represalias"> Miedo a represalias</label>
                            <label><input type="checkbox" name="motivos_no_denuncia[]" value="Vergüenza"> Vergüenza</label>
                            <label><input type="checkbox" name="motivos_no_denuncia[]" value="No saber con quién acudir"> No saber con quién acudir</label>
                            <label><input type="checkbox" name="motivos_no_denuncia[]" value="Pensar que no les creerán"> Pensar que no les creerán</label>
                            <label><input type="checkbox" name="motivos_no_denuncia[]" value="Creer que la situación no cambiará"> Creer que la situación no cambiará</label>
                        </div>
                    </div>

                    <div class="campo">
                        <p class="pregunta">15. ¿Consideras que los docentes identifican adecuadamente los casos de bullying? <span>*</span></p>
                        <div class="opciones">
                            <label><input type="radio" name="docentes_identificacion" value="Sí" required> Sí</label>
                            <label><input type="radio" name="docentes_identificacion" value="No"> No</label>
                            <label><input type="radio" name="docentes_identificacion" value="Algunas veces"> Algunas veces</label>
                            <label><input type="radio" name="docentes_identificacion" value="No estoy seguro/a"> No estoy seguro/a</label>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="grupo-preguntas">
                    <legend>Prevención y participación</legend>

                    <div class="campo">
                        <p class="pregunta">16. ¿Qué acciones debería tomar la institución ante un caso de bullying?</p>
                        <div class="opciones opciones-lista">
                            <label><input type="checkbox" name="acciones_institucion[]" value="Escuchar a las personas involucradas"> Escuchar a las personas involucradas</label>
                            <label><input type="checkbox" name="acciones_institucion[]" value="Investigar lo sucedido"> Investigar lo sucedido</label>
                            <label><input type="checkbox" name="acciones_institucion[]" value="Informar a las familias cuando corresponda"> Informar a las familias cuando corresponda</label>
                            <label><input type="checkbox" name="acciones_institucion[]" value="Brindar orientación y apoyo"> Brindar orientación y apoyo</label>
                            <label><input type="checkbox" name="acciones_institucion[]" value="Dar seguimiento al caso"> Dar seguimiento al caso</label>
                        </div>
                    </div>

                    <div class="campo">
                        <p class="pregunta">17. ¿Has recibido información o participado en actividades escolares para prevenir el bullying? <span>*</span></p>
                        <div class="opciones">
                            <label><input type="radio" name="recibio_informacion" value="Sí" required> Sí</label>
                            <label><input type="radio" name="recibio_informacion" value="No"> No</label>
                            <label><input type="radio" name="recibio_informacion" value="No lo recuerdo"> No lo recuerdo</label>
                        </div>
                    </div>

                    <div class="campo">
                        <p class="pregunta">18. ¿Qué tan importante consideras la participación de los estudiantes para prevenir el bullying? <span>*</span></p>
                        <div class="opciones">
                            <label><input type="radio" name="participacion_estudiantes" value="Muy importante" required> Muy importante</label>
                            <label><input type="radio" name="participacion_estudiantes" value="Poco importante"> Poco importante</label>
                            <label><input type="radio" name="participacion_estudiantes" value="Nada importante"> Nada importante</label>
                        </div>
                    </div>

                    <div class="campo">
                        <label for="reaccion_testigo">19. Si presenciaras una situación de bullying, ¿cómo actuarías?</label>
                        <textarea id="reaccion_testigo" name="reaccion_testigo" rows="3" maxlength="1000" placeholder="Comparte qué harías..."></textarea>
                    </div>

                    <div class="campo">
                        <label for="mensaje_apoyo">20. ¿Qué mensaje de apoyo compartirías con alguien que está pasando por una situación de bullying?</label>
                        <textarea id="mensaje_apoyo" name="mensaje_apoyo" rows="3" maxlength="1000" placeholder="Escribe un mensaje de apoyo..."></textarea>
                    </div>
                </fieldset>

                <p class="privacidad">Esta encuesta es anónima. No escribas nombres ni información que permita identificarte o identificar a otras personas.</p>

                <button type="submit" class="boton-enviar">Enviar respuestas</button>
            </form>
        </section>
    </main>

    <footer class="pie-pagina">
        <div>
            <h3> Hablemos del Bullying </h3>
            <p> Información para una sana convivencia</p>
        </div>
        
        <p class="copyright"> Corvus Tecnhologies  </p>
    </footer>
</body>
</html>