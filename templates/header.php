<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$tituloPagina = $tituloPagina ?? 'Aplicación Modular PHP';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tituloPagina) ?></title>
</head>

<body style="font-family: Arial, sans-serif; margin: 20px;">

    <header style="border-bottom: 2px solid #2c3e50; padding-bottom: 10px; margin-bottom: 20px;">

        <h1><?= htmlspecialchars($tituloPagina) ?></h1>

        <p>
            Usuario activo en sesión:
            <strong>
                <?= htmlspecialchars($_SESSION['usuario'] ?? 'Invitado') ?>
            </strong>
        </p>

    </header>

    <main>
