<?php require 'config.php';
function nouveau(): void {
    $c = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
    $_SESSION['captcha'] = '';
    for ($i = 0; $i < 6; $i++) $_SESSION['captcha'] .= $c[random_int(0, strlen($c) - 1)];
}
$ok = $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['refresh'])) {
    if (hash_equals($_SESSION['captcha'] ?? '', post('code')) && post('message') !== '') $ok = 'Code correct, message accepté : « ' . e(post('message')) . ' »';
    else $err = 'Code incorrect ou message vide. Un nouveau code a été généré.';
    nouveau();
} elseif (isset($_POST['refresh']) || empty($_SESSION['captcha'])) nouveau();
top('Vérification CAPTCHA');
echo "<p class=\"ok\">$ok</p><p class=\"err\">$err</p>";
?>
<form method="post"><?= csrf() ?>
<label>Message<textarea name="message"><?= $ok ? '' : e(post('message')) ?></textarea></label>
<p style="font:bold 2rem monospace;letter-spacing:.4rem;user-select:none;text-decoration:line-through">
<?php foreach (str_split($_SESSION['captcha']) as $l) echo '<span style="display:inline-block;transform:rotate('.random_int(-25,25).'deg)">'.$l.'</span>'; ?></p>
<button name="refresh" value="1" formnovalidate>Nouveau code</button>
<label>Recopiez le code (majuscules et minuscules comptent)<input name="code" autocomplete="off"></label>
<button>Envoyer</button></form>
