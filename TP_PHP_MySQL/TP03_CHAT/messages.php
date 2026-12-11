<?php require_once 'config.php';
$rows = db()->query('SELECT * FROM messages ORDER BY id DESC LIMIT 20')->fetchAll();
foreach (array_reverse($rows) as $m)
    echo '<p><small>'.e($m['cree_le']).'</small> <b>'.e($m['pseudo']).'</b> : '.e($m['message']).'</p>';
