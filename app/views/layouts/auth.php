<?php
/** Layout público para crear cuenta e iniciar sesión. */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($tituloPagina ?? 'Acceso') ?> | SISTEMA 18</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">
    <?= $contenido ?>
</body>
</html>
