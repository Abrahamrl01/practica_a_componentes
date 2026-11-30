<?php
require_once __DIR__ . '/src/Validador.php';
require_once __DIR__ . '/src/FormBuilder.php';

$tituloPagina = "Prueba de Componentes Reutilizables";
$errores = [];
$mensajeExito = '';

$carreras = [
    'ISC'  => 'Ingeniería en Sistemas Computacionales',
    'ITIC' => 'Ingeniería en Tecnologías de la Información y Comunicaciones',
    'II'   => 'Ingeniería Industrial'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $matricula = $_POST['matricula'] ?? '';
    $nombre    = $_POST['nombre'] ?? '';
    $correo    = $_POST['correo'] ?? '';
    $carrera   = $_POST['carrera'] ?? '';

    if (!Validador::longitudValida($matricula, 8, 10)) {
        $errores['matricula'] = "La matrícula debe contener entre 8 y 10 caracteres.";
    }

    if (!Validador::longitudValida($nombre, 3, 60)) {
        $errores['nombre'] = "Ingrese un nombre válido (3 a 60 caracteres).";
    }

    if (!Validador::esCorreoValido($correo)) {
        $errores['correo'] = "El correo electrónico no tiene un formato válido.";
    }

    if (!array_key_exists($carrera, $carreras)) {
        $errores['carrera'] = "Debe seleccionar una carrera válida del catálogo.";
    }

    if (empty($errores)) {
        $nombreLimpio = Validador::limpiarTexto($nombre);
        $mensajeExito = "Datos validados correctamente para el estudiante: {$nombreLimpio}.";
        $_POST = [];
    }
}

$form = new FormBuilder($_POST, $errores);

include_once __DIR__ . '/templates/header.php';
?>

<?php if ($mensajeExito): ?>

    <div style="background: #d4edda; color: #155724; padding: 12px; margin-bottom: 15px; border-radius: 4px;">
        <?= $mensajeExito ?>
    </div>

<?php endif; ?>

<form method="POST" action="" novalidate>

    <?= $form->input('matricula', 'Matrícula Escolar') ?>

    <?= $form->input('nombre', 'Nombre Completo') ?>

    <?= $form->input('correo', 'Correo Electrónico', 'email') ?>

    <?= $form->select('carrera', 'Programa Educativo', $carreras) ?>

    <button type="submit" style="padding: 8px 16px; background: #2980b9; color: white; border: none; cursor: pointer;">
        Validar y Procesar
    </button>

</form>

<?php include_once __DIR__ . '/templates/footer.php'; ?>
