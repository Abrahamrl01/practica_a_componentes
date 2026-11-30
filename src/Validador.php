<?php
declare(strict_types=1);

class Validador {

    public static function limpiarTexto(string $dato): string {
        return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
    }

    public static function esRequerido(string $valor): bool {
        return trim($valor) !== '';
    }

    public static function longitudValida(string $valor, int $min, int $max): bool {
        $longitud = mb_strlen(trim($valor), 'UTF-8');
        return $longitud >= $min && $longitud <= $max;
    }

    public static function esCorreoValido(string $correo): bool {
        return filter_var(trim($correo), FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function esEnteroEnRango(mixed $numero, int $min, int $max): bool {
        return filter_var($numero, FILTER_VALIDATE_INT, [
            'options' => [
                'min_range' => $min,
                'max_range' => $max
            ]
        ]) !== false;
    }
}
?>
