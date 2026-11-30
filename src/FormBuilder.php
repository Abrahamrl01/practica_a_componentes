<?php
declare(strict_types=1);

class FormBuilder {

    public function __construct(
        private array $datosPrevios = [],
        private array $errores = []
    ) {}

    public function input(string $nombre, string $etiqueta, string $tipo = 'text', bool $requerido = true): string {
        $valor = htmlspecialchars((string)($this->datosPrevios[$nombre] ?? ''), ENT_QUOTES, 'UTF-8');
        $reqAttr = $requerido ? 'required' : '';
        $htmlError = $this->renderError($nombre);

        return <<<HTML
        <div class="form-group" style="margin-bottom: 12px;">
            <label for="{$nombre}"><strong>{$etiqueta}:</strong></label><br>
            <input type="{$tipo}" id="{$nombre}" name="{$nombre}" value="{$valor}" {$reqAttr} style="padding: 6px; width: 300px;">
            {$htmlError}
        </div>
        HTML;
    }

    public function select(string $nombre, string $etiqueta, array $opciones): string {
        $valorSeleccionado = (string)($this->datosPrevios[$nombre] ?? '');
        $optionsHtml = '<option value="">-- Seleccione una opción --</option>';

        foreach ($opciones as $clave => $texto) {
            $selected = ((string)$clave === $valorSeleccionado) ? 'selected' : '';
            $claveSegura = htmlspecialchars((string)$clave, ENT_QUOTES, 'UTF-8');
            $textoSeguro = htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
            $optionsHtml .= "<option value=\"{$claveSegura}\" {$selected}>{$textoSeguro}</option>";
        }

        $htmlError = $this->renderError($nombre);

        return <<<HTML
        <div class="form-group" style="margin-bottom: 12px;">
            <label for="{$nombre}"><strong>{$etiqueta}:</strong></label><br>
            <select id="{$nombre}" name="{$nombre}" style="padding: 6px; width: 316px;">
                {$optionsHtml}
            </select>
            {$htmlError}
        </div>
        HTML;
    }

    private function renderError(string $nombre): string {
        if (!isset($this->errores[$nombre])) {
            return '';
        }

        $msg = htmlspecialchars($this->errores[$nombre], ENT_QUOTES, 'UTF-8');

        return "<br><span style=\"color: #c0392b; font-size: 0.9em;\">⚠ {$msg}</span>";
    }
}
?>
