<?php require 'config.php';
$champs = ['nom'=>['Nom','text'], 'email'=>['E-mail','email'], 'password'=>['Mot de passe','password'], 'confirm'=>['Confirmation','password']];
$err = []; $ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!preg_match("/^[\p{L} '-]{2,50}$/u", post('nom'))) $err['nom'] = '2 à 50 lettres.';
    if (!filter_var(post('email'), FILTER_VALIDATE_EMAIL)) $err['email'] = 'Adresse e-mail invalide.';
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\w\s]).{8,}$/', post('password'))) $err['password'] = '8 caractères minimum, avec majuscule, minuscule, chiffre et symbole.';
    if (post('confirm') === '' || post('confirm') !== post('password')) $err['confirm'] = 'Les mots de passe ne correspondent pas.';
    $ok = !$err;
}
top('Inscription');
if ($ok): ?>
<p class="ok">Inscription validée.</p><p>Nom : <?= e(post('nom')) ?><br>E-mail : <?= e(post('email')) ?><br>Mot de passe : ********</p><a href="index.php">Nouvelle inscription</a>
<?php else: ?>
<form method="post" novalidate><?= csrf() ?>
<?php foreach ($champs as $k=>[$l,$t]): ?>
<label><?= $l ?><input type="<?= $t ?>" name="<?= $k ?>" value="<?= $t !== 'password' && !isset($err[$k]) ? e(post($k)) : '' ?>"></label><span class="err"><?= $err[$k] ?? '' ?></span>
<?php endforeach ?>
<button>S’inscrire</button></form>
<?php endif ?>
