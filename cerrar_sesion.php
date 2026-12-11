
<?php
require_once "seguridad.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" ||
    !hash_equals($_SESSION["token"], $_POST["token"] ?? "")) {
    http_response_code(403);
    exit("Solicitud no válida.");
}

$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

session_destroy();

header("Location: acceso_admin.php");
exit;
?>