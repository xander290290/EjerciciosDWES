<?php

use function Archivo\Soporte\h;

// $personajes contiene filas con id y nombre. $participaciones contiene las filas de edición.
$inicial = json_encode(array_values($participaciones ?? []), JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
?>
<fieldset data-tripulacion data-inicial="<?= h($inicial) ?>">
    <legend>Tripulación</legend>
    <div data-filas></div>
    <template data-fila>
        <div class="fila-tripulante">
            <label>
                Personaje
                <select data-campo="personaje_id" required>
                    <option value="">Selecciona un personaje</option>
                    <?php foreach ($personajes as $personaje): ?>
                        <option value="<?= h($personaje['id']) ?>"><?= h($personaje['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                Cometido
                <input type="text" data-campo="cometido" maxlength="80" required>
            </label>
            <button type="button" data-quitar>Quitar tripulante</button>
        </div>
    </template>
    <button type="button" data-anadir>Añadir tripulante</button>
    <noscript><p>Activa JavaScript para añadir la tripulación.</p></noscript>
</fieldset>
<script src="/js/expediciones.js" defer></script>
