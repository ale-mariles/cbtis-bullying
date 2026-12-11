# 📘 Plantilla de Documentación Técnica (README.md)
> **Materia:** Implementación de Aplicaciones Web  
> **Semana 14:** Documentación Técnica, Estructura y Proceso de Despliegue  
> **Instrucciones:** Sustituye los textos entre corchetes `[COMPLETAR AQUÍ]` con la información específica de tu sitio web.

---

## 📌 1. Información General del Proyecto

* **Nombre del Proyecto:** `Hablemos del Bullying`
* **Institución:** `Centro de Bachillerato Tecnológico Industrial y de Servicios No. 49 "José Santana"`
* **Equipo de Desarrollo / Autores:**
  * `Alexandra Mariles Martínez - Rol: Líder de Proyecto / Backend`
  * `Ingrid Jacqueline Delgado Ochoa - Rol: Frontend / UI Designer`
* **Grupo y Turno:** `5º Semestre - Grupo F - Turno: Matutino`
* **Profesor(a):** `Dunia Luna Martínez`
* **Enlace al Repositorio en GitHub:** `https://github.com/ale-mariles/cbtis-bullying`
* **Enlace al Sitio Web Publicado:** `https://mariles-ale.great-site.net/index.php`

---

## 🎯 2. Descripción General y Propósito del Sitio

### 2.1 ¿Qué es este sitio web?
`Hablemos del Bullying es un sitio web informativo e interactivo enfocado
en la prevención del acoso escolar y en la promoción de una convivencia
respetuosa dentro de la comunidad estudiantil. Incluye secciones
informativas sobre el bullying, una encuesta para recopilar percepciones
de los estudiantes y un muro donde se pueden compartir mensajes de
apoyo. Las respuestas de la encuesta se almacenan en una base de datos
para su consulta desde un panel administrativo. Los mensajes destinados
al muro pasan por un proceso de revisión antes de mostrarse
públicamente para evitar mostrar detalles privados o inapropiados.`

### 2.2 Problema que resuelve
* `Ofrece un medio digital para conocer las percepciones de los estudiantes sobre el bullying y la convivencia escolar.`
* `Difunde información relacionada con la identificación, prevención y atención del acoso escolar.`
* `Promueve la empatía mediante mensajes de apoyo compartidos en el
muro.`
* `Permite que una persona administradora revise las respuestas y
modere los mensajes antes de su publicación.`

### 2.3 Público Objetivo
1.  **Estudiantes:** pueden consultar información, responder la encuesta
    y compartir mensajes de apoyo.
2.  **Docentes y personal orientador:** pueden utilizar la información
    recopilada como referencia para conocer las percepciones de la
    comunidad escolar.
3.  **Administración del sitio:** puede consultar las respuestas y
    gestionar la publicación de los mensajes.

---

## 💻 3. Requisitos del Sistema y Stack Tecnológico

-----------------------------------------------------------------------
  Capa /            Tecnología        Versión o         Función
  herramienta                         información       
  ----------------- ----------------- ----------------- -----------------
  Frontend          HTML5             ---               Estructura y
                                                        contenido de las
                                                        páginas.

  Estilos           CSS3              ---               Diseño visual y
                                                        adaptación a
                                                        distintos tamaños
                                                        de pantalla.

  Backend           PHP               8.2.12 en el      Procesamiento de
                                      entorno local     formularios,
                                                        sesiones y
                                                        comunicación con
                                                        la base de datos.

  Base de datos     MySQL             Versión por       Almacenamiento de
                                      confirmar         encuestas,
                                                        administradores e
                                                        intentos de
                                                        acceso.

  Acceso a datos    PDO               Extensión de PHP  Conexión y
                                                        ejecución de
                                                        consultas
                                                        preparadas.

  Servidor local    XAMPP             Versión por       Entorno local
                                      confirmar         para ejecutar
                                                        Apache, PHP y
                                                        MySQL/MariaDB.

  Hosting           InfinityFree      Servicio de       Publicación del
                                      alojamiento web   sitio en
                                                        Internet.

  Administración de phpMyAdmin        Incluido en el    Importación y
  BD                                  entorno utilizado administración de
                                                        la base de datos.

  Transferencia de  FileZilla         Versión por       Carga de los
  archivos                            confirmar         archivos al
                                                        hosting mediante
                                                        FTP.

  Editor de código  Visual Studio     Versión por       Edición de los
                    Code              confirmar         archivos del
                                                        proyecto.

  Control de        Git / GitHub      No utilizado para Se puede
  versiones                           publicar este     incorporar
                                      proyecto          posteriormente
                                                        para llevar un
                                                        historial de
                                                        cambios.

---

## 📂 4. Estructura de Directorios del Proyecto

```text
bullying_act/
├── acceso_admin.php       # Inicio de sesión del administrador.
├── admin.css              # Estilos del acceso y panel administrativo.
├── cerrar_sesion.php      # Cierre seguro de la sesión administrativa.
├── db.php                 # Conexión PDO con la base de datos.
├── formulario.css         # Estilos de la encuesta.
├── formulario.php         # Formulario de la encuesta.
├── images.jpg             # Recurso gráfico del sitio.
├── index.css              # Estilos de la página principal.
├── index.php              # Página principal.
├── informacion.css        # Estilos de la sección informativa.
├── informacion.php        # Contenido informativo sobre el bullying.
├── mensajes.css           # Estilos del muro de mensajes.
├── mensajes.php           # Visualización de mensajes aprobados.
├── procesar_encuesta.php  # Validación y almacenamiento de respuestas.
├── respuestas.php        # Panel para consultar respuestas y moderar mensajes.
├── seguridad.php          # Configuración de sesión y funciones de seguridad.
├── cbtis_bullying.sql # Estructura de las tablas de la base de datos.
└── README.md                 # Documentación técnica oficial del proyecto
```

### Descripción de Archivos Clave:
* **`index.php`**: página de inicio y punto de navegación hacia las demás secciones.
* **`informacion.php`**: presenta información relacionada con el bullying.
* **`formulario.php`**: contiene las preguntas de la encuesta.
* **`procesar_encuesta.php`**: recibe los datos enviados por el formulario, valida los campos y guarda las respuestas en la base de datos.
* **`mensajes.php`**: consulta y muestra los mensajes que tienen estado aprobado.
* **`acceso_admin.php`**: contiene el formulario de autenticación del administrador y el control de intentos fallidos.
* **`respuestas.php`**: permite consultar las respuestas de la encuesta y aprobar, rechazar o regresar a pendientes los mensajes.
* **`cerrar_sesion.php`**: finaliza la sesión administrativa.
* **`db.php`**: establece la conexión con MySQL mediante PDO.
* **`seguridad.php`**: configura las cookies de sesión, genera el token de seguridad, protege el acceso al panel y proporciona una función para escapar texto HTML.
* **`cbtis_bullying.sql`**: contiene las instrucciones para crear las tablas necesarias.

---

## 🛠️ 5. Guía de Instalación y Configuración Local (XAMPP)

1. **Clonar Repositorio:**
   ```bash
   cd C:\xampp\htdocs\bullying_act
   git clone [https://github.com/ale-mariles/cbtis-bullying]
   ```
2. **Iniciar Servidores en XAMPP Control Panel:** Iniciar Apache y MySQL.
3. **Importar Base de Datos:**
   * Entrar a `http://localhost/phpmyadmin`.
   * Crear base de datos local e importar `cbtis_bullying.sql`.
4. **Verificar `db.php` Local:**
   ```php
   $host = 'localhost';
   $dbname = 'cbtis_bullying';
   $user = 'root';
   $password = '';
   ```
5. **Prueba en Navegador:** Abrir `http://localhost/bullying_act/index.php`.


### Cuenta administrativa

La tabla `administradores` almacena el nombre de usuario y el hash de la
contraseña. Para crear la cuenta inicial se debe utilizar el
procedimiento de creación de administrador del proyecto y guardar la
contraseña mediante `password_hash()`. No se guardó una contraseña
en texto plano ni en el repositorio o en este documento.

---

## 🚀 6. Guía de Despliegue en Producción (InfinityFree + FileZilla)

1. **Crear Base de Datos Remota:** En InfinityFree ⟶ MySQL Databases ⟶ Abrir phpMyAdmin ⟶ Ejecutar script SQL de la tabla.
2. **Actualizar `db.php` para Producción:**
   ```php
   $host     = "sql102.infinityfree.com";
   $dbname   = "if0_43399058_bullying";
   $user     = "if0_43399058";
   $password = "***********";
   ```
3. **Subir por FTP en FileZilla:**
   * Conectar con Servidor FTP (`ftpupload.net`), Usuario (`if0_43399058`), Puerto 21.
   * Transferir todos los archivos locales dentro de la carpeta pública **`htdocs`**.
   * Confirmar que el archivo inicial sea `index.php`.

---

## 🛡️ 7. Arquitectura de Datos y Seguridad Web

### 7.1 Esquema de la Tabla `Administradores`
-----------------------------------------------------------------------
  Campo                   Tipo                    Descripción
  ----------------------- ----------------------- -----------------------
  `id`                    INT                     Identificador único del
                                                  administrador; llave
                                                  primaria y
                                                  autoincremental.

  `usuario`               VARCHAR(50)             Nombre de usuario;
                                                  tiene restricción de
                                                  unicidad.

  `contrasena`            VARCHAR(255)            Hash de la contraseña,
                                                  no la contraseña en
                                                  texto plano.

  `creado_en`             TIMESTAMP               Fecha y hora de
                                                  creación del registro.
  -----------------------------------------------------------------------

### 7.2 Tabla `formulario`

Almacena las respuestas enviadas desde la encuesta.

  -----------------------------------------------------------------------------
  Campo                         Tipo                    Descripción
  ----------------------------- ----------------------- -----------------------
  `id`                          INT                     Identificador único de
                                                        la respuesta; llave
                                                        primaria y
                                                        autoincremental.

  `edad`                        INT                     Edad indicada por quien
                                                        responde.

  `presenciado`                 ENUM                    Indica si la persona ha
                                                        presenciado una
                                                        situación de bullying.

  `diferencia`                  ENUM                    Percepción sobre la
                                                        diferencia entre una
                                                        broma y el bullying.

  `frecuencia`                  ENUM                    Frecuencia con la que
                                                        se presentan
                                                        situaciones de
                                                        bullying.

  `ayuda`                       ENUM                    Respuesta relacionada
                                                        con la búsqueda de
                                                        ayuda.

  `seguridad`                   ENUM                    Percepción sobre la
                                                        seguridad en la
                                                        institución.

  `sugerencias`                 TEXT                    Sugerencias escritas.

  `medidas_prevencion`          TEXT                    Medidas de prevención
                                                        propuestas.

  `grado`                       INT                     Grado escolar indicado.

  `lugares`                     TEXT                    Lugares donde se
                                                        identifican estas
                                                        situaciones.

  `tipos_conocidos`             TEXT                    Tipos de bullying
                                                        conocidos.

  `afecta_rendimiento`          ENUM                    Percepción sobre la
                                                        afectación al
                                                        rendimiento escolar.

  `informacion_alumnado`        ENUM                    Percepción sobre qué
                                                        tan informado está el
                                                        alumnado.

  `motivos_no_denuncia`         TEXT                    Motivos por los que una
                                                        situación podría no
                                                        denunciarse.

  `docentes_identificacion`     ENUM                    Percepción sobre la
                                                        identificación de estas
                                                        situaciones por
                                                        docentes.

  `acciones_institucion`        TEXT                    Opinión sobre las
                                                        acciones de la
                                                        institución.

  `recibio_informacion`         ENUM                    Indica si se ha
                                                        recibido información
                                                        sobre el tema.

  `participacion_estudiantes`   ENUM                    Importancia atribuida a
                                                        la participación
                                                        estudiantil.

  `reaccion_testigo`            TEXT                    Reacción descrita ante
                                                        una situación
                                                        presenciada.

  `mensaje_apoyo`               TEXT                    Mensaje de apoyo que
                                                        puede proponerse para
                                                        el muro.

  `estado_publicacion`          ENUM                    Estado de moderación:
                                                        `Pendiente`, `Aprobado`
                                                        o `Rechazado`.
  -----------------------------------------------------------------------------

### 7.3 Tabla `intentos_acceso`

Registra los intentos de inicio de sesión administrativo para aplicar el
bloqueo temporal.

  -----------------------------------------------------------------------
  Campo                   Tipo                    Descripción
  ----------------------- ----------------------- -----------------------
  `identificador`         CHAR(64)                Identificador basado en
                                                  un hash SHA-256 de la
                                                  dirección IP; llave
                                                  primaria.

  `intentos`              INT                     Número de intentos
                                                  fallidos registrados.

  `bloqueado_hasta`       DATETIME                Fecha y hora hasta la
                                                  que permanece activo el
                                                  bloqueo; admite NULL.
  -----------------------------------------------------------------------

### 7.4 Medidas de Seguridad
1. **Consultas Preparadas PDO:** Evitan la manipulación directa de sentencias SQL en PHP.
2. **Sanitización XSS:** Aplicación de `htmlspecialchars()` en salidas de texto.
3. **Validación Doble Capa:** HTML5 en cliente + PHP en servidor.

---

## 📊 8. Control de Calidad: Pruebas y Rendimiento

* **Pruebas Funcionales:** Verificación de envíos correctos y bloqueo de campos vacíos.
* **Auditoría Lighthouse:** Puntuación de rendimiento \(\ge 85\), carga \(< 3\) segundos e imágenes optimizadas en WebP.

---

## 🔄 9. Flujo de Trabajo con Git y GitHub

```bash
git status
git add .
git commit -m "Semana 14: Finaliza documentación técnica README.md"
git push origin main
```

---

## 📝 10. Conclusiones

Documentación técnica estructurada para mantener la trazabilidad, seguridad y despliegue del proyecto web.

Hablemos del Bullying integra información, participación estudiantil y herramientas de administración en un sitio web desarrollado con HTML,
CSS, PHP y MySQL. La encuesta permite recopilar percepciones sobre la
convivencia escolar, mientras que el muro promueve mensajes de apoyo
sujetos a moderación. El panel administrativo facilita la consulta de
respuestas y el control de las publicaciones. La implementación de
validaciones, consultas preparadas, escape de salidas y controles de
sesión contribuye a proteger la información y el funcionamiento del
sitio.

## Nota:
El proyecto muestra el nombre *"Corvus Tecnhologies"* en la parte del pie de página (footer). Este nombre proviene de la empresa de desarrollo de software que se creó para el desarrollo de la página web que hicimos de proyecto con el maestro Octavio. 

Otro detalle importante: para ingresar al área de administradores se optó por esconder el ingreso a la página. Este se encuentra en el pie de página del *index.php*. Para ingresar, solo de tiene que presionar la palabra **Corvus Tecnhologies** y te dirige al inicio de sesión para administradores.
