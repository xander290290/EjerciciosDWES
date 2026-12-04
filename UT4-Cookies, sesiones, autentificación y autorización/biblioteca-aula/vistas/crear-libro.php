<?php

use function App\Soporte\e; ?>
<h2>Crear libro</h2>

<?php if ($error !== null): ?>
    <p class="aviso"><?= e($error) ?></p>
<?php endif; ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
    <label for="titulo">Título</label>
    <input id="titulo" name="titulo" value="<?= e($titulo) ?>" required>
    <button>Crear libro</button>
</form>
