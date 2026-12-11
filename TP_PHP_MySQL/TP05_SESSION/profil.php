<?php require 'config.php';
if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
top('Espace membre'); ?>
<p>Bienvenue <b><?= e($_SESSION['user']['nom']) ?></b> (<?= e($_SESSION['user']['login']) ?>)</p>
<form method="post" action="logout.php"><?= csrf() ?><button>Se déconnecter</button></form>
