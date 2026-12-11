<?php require 'config.php';
if (isset($_POST['quitter'])) unset($_SESSION['pseudo']);
elseif (post('pseudo') !== '') $_SESSION['pseudo'] = mb_substr(post('pseudo'), 0, 30);
elseif (post('message') !== '' && isset($_SESSION['pseudo']))
    db()->prepare('INSERT INTO messages(pseudo,message) VALUES(?,?)')->execute([$_SESSION['pseudo'], mb_substr(post('message'), 0, 500)]);
if ($_SERVER['REQUEST_METHOD'] === 'POST') { header('Location: index.php'); exit; }
top('Salon de discussion');
if (empty($_SESSION['pseudo'])): ?>
<form method="post"><?= csrf() ?><label>Votre pseudo<input name="pseudo" maxlength="30" required></label><button>Entrer</button></form>
<?php else: ?>
<div id="fil"><?php require 'messages.php'; ?></div>
<form method="post"><?= csrf() ?><label>Message de <?= e($_SESSION['pseudo']) ?><input name="message" maxlength="500" required autofocus></label>
<button>Publier</button></form>
<form method="post"><?= csrf() ?><button name="quitter" value="1">Changer de pseudo</button></form>
<script>setInterval(async()=>{const r=await fetch('messages.php');if(r.ok)document.getElementById('fil').innerHTML=await r.text()},3000)</script>
<?php endif ?>
