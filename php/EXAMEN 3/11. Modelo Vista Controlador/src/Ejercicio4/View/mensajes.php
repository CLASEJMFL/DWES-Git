<?php
// Muestra (y borra) los mensajes de aviso o error guardados en sesión
if (isset($_SESSION['mensaje'])): ?>
    <p style="color:green"><?= htmlspecialchars($_SESSION['mensaje'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php unset($_SESSION['mensaje']); ?>
<?php endif; ?>
<?php if (isset($_SESSION['error'])): ?>
    <p style="color:red"><?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>
