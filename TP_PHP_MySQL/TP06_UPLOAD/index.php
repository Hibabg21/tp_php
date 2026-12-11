<?php require 'config.php';
$types = ['jpg'=>'image/jpeg', 'jpeg'=>'image/jpeg', 'png'=>'image/png', 'gif'=>'image/gif', 'pdf'=>'application/pdf', 'txt'=>'text/plain'];
$dir = __DIR__.'/uploads/'; $msg = $err = '';
if (isset($_POST['delete'])) {
    $f = $dir.basename(post('delete'));
    if (isset($types[pathinfo($f, PATHINFO_EXTENSION)]) && is_file($f) && unlink($f)) $msg = 'Fichier supprimé.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $f = $_FILES['fichier'] ?? null;
    $code = $f['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($code !== UPLOAD_ERR_OK) $err = [1=>'Fichier trop gros (limite du serveur).', 2=>'Fichier trop gros.', 3=>'Envoi incomplet.', 4=>'Choisissez un fichier.', 6=>'Dossier temporaire absent.', 7=>'Écriture impossible.', 8=>'Envoi bloqué par une extension PHP.'][$code] ?? 'Erreur inconnue.';
    else {
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if ($f['size'] > 2*1024*1024) $err = 'Taille maximale : 2 Mo.';
        elseif (!isset($types[$ext]) || (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']) !== $types[$ext]) $err = 'Type de fichier non autorisé.';
        elseif (move_uploaded_file($f['tmp_name'], $dir.bin2hex(random_bytes(16)).".$ext")) $msg = 'Fichier envoyé.';
        else $err = 'Impossible d’enregistrer le fichier.';
    }
}
top('Mes fichiers');
echo "<p class=\"ok\">$msg</p><p class=\"err\">$err</p>"; ?>
<form method="post" enctype="multipart/form-data"><?= csrf() ?><input type="file" name="fichier" required> <button>Envoyer</button><p>jpg, png, gif, pdf, txt (2 Mo max)</p></form>
<?php foreach (glob($dir.'*.{jpg,jpeg,png,gif,pdf,txt}', GLOB_BRACE) as $p): $n = basename($p); ?>
<p><?php if (str_starts_with($types[pathinfo($n, PATHINFO_EXTENSION)], 'image/')): ?><img src="uploads/<?= e($n) ?>" alt="" width="120"><br><?php endif ?>
<a href="uploads/<?= e($n) ?>" download><?= e($n) ?></a></p>
<form method="post"><?= csrf() ?><button name="delete" value="<?= e($n) ?>" onclick="return confirm('Supprimer ?')">Supprimer</button></form>
<?php endforeach ?>
