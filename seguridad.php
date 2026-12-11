
<?php

$https = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";

session_set_cookie_params([
    "httponly" => true,
    "samesite" => "Lax",
    "secure" => $https
]);

session_start();

if (empty($_SESSION["token"])) {
    $_SESSION["token"] = bin2hex(random_bytes(32));
}

function protegerPagina() {
    if (empty($_SESSION["admin_id"])) {
        header("Location: acceso_admin.php");
        exit;
    }
}

function escapar($valor) {
    return htmlspecialchars(
        (string)($valor ?? ""),
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}

?>