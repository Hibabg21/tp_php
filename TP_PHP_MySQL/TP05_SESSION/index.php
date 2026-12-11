<?php require 'config.php';
if (isset($_SESSION['user'])) { header('Location: profil.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = db()->prepare('SELECT * FROM utilisateurs WHERE login=?'); $s->execute([post('login')]);
    $u = $s->fetch();
    if ($u && password_verify(post('password'), $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['login'=>$u['login'], 'nom'=>$u['nom']];
        header('Location: profil.php'); exit;
    }
    $err = 'Identifiant ou mot de passe incorrect.';
}
top('Connexion'); ?>
<p class="err"><?= $err ?></p>
<form method="post"><?= csrf() ?><label>Identifiant<input name="login" required></label>
<label>Mot de passe<input type="password" name="password" required></label><button>Se connecter</button></form>
