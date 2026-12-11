<?php require 'config.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)post('id');
    if (post('action') === 'delete') {
        db()->prepare('DELETE FROM etudiants WHERE id=?')->execute([$id]);
        $msg = 'Étudiant supprimé.';
    } else {
        $d = [post('nom'), post('email'), post('filiere')];
        if (in_array('', $d, true) || !filter_var($d[1], FILTER_VALIDATE_EMAIL)) $err = 'Remplissez tous les champs avec un e-mail valide.';
        elseif ($id) { db()->prepare('UPDATE etudiants SET nom=?,email=?,filiere=? WHERE id=?')->execute([...$d, $id]); $msg = 'Étudiant modifié.'; }
        else { db()->prepare('INSERT INTO etudiants(nom,email,filiere) VALUES(?,?,?)')->execute($d); $msg = 'Étudiant ajouté.'; }
    }
    if (!$err) { $_SESSION['msg'] = $msg; header('Location: index.php'); exit; }
}
$edit = ['id'=>'', 'nom'=>'', 'email'=>'', 'filiere'=>''];
if (isset($_GET['edit'])) {
    $s = db()->prepare('SELECT * FROM etudiants WHERE id=?'); $s->execute([(int)$_GET['edit']]);
    $edit = $s->fetch() ?: $edit;
}
if ($err) $edit = ['id'=>post('id'), 'nom'=>post('nom'), 'email'=>post('email'), 'filiere'=>post('filiere')];
$q = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';
$s = db()->prepare('SELECT * FROM etudiants WHERE nom LIKE ? OR email LIKE ? OR filiere LIKE ? ORDER BY nom');
$s->execute(array_fill(0, 3, "%$q%"));
top('Gestion des étudiants');
echo '<p class="ok">'.e($_SESSION['msg'] ?? '').'</p><p class="err">'.e($err).'</p>'; unset($_SESSION['msg']);
?>
<form method="post" action="index.php"><?= csrf() ?><input type="hidden" name="id" value="<?= e($edit['id']) ?>">
<?php foreach (['nom'=>'Nom', 'email'=>'E-mail', 'filiere'=>'Filière'] as $k=>$l): ?>
<label><?= $l ?><input name="<?= $k ?>" value="<?= e($edit[$k]) ?>" maxlength="100" required></label>
<?php endforeach ?>
<button><?= $edit['id'] ? 'Enregistrer' : 'Ajouter' ?></button> <a href="index.php">Annuler</a></form>
<form><input name="q" value="<?= e($q) ?>" placeholder="Rechercher"> <button>Rechercher</button></form>
<table><tr><th>Nom<th>E-mail<th>Filière<th>Actions</tr>
<?php foreach ($s as $r): ?>
<tr><td><?= e($r['nom']) ?><td><?= e($r['email']) ?><td><?= e($r['filiere']) ?><td><a href="?edit=<?= (int)$r['id'] ?>">Modifier</a>
<form method="post" onsubmit="return confirm('Supprimer cet étudiant ?')"><?= csrf() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button name="action" value="delete">Supprimer</button></form></tr>
<?php endforeach ?></table>
