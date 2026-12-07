<?php $base = rtrim(Flight::request()->base, '/'); ?>
<h1>Flight PHP fonctionne</h1>
<p>Version de PHP : <strong><?= htmlspecialchars($version) ?></strong></p>
<ul>
    <li><a href="<?= htmlspecialchars($base) ?>/bonjour/ITU">/bonjour/ITU</a></li>
    <li><a href="<?= htmlspecialchars($base) ?>/api/info">/api/info</a> (JSON)</li>
</ul>
