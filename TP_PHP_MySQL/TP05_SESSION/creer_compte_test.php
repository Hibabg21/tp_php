<?php require 'config.php';
db()->prepare('INSERT IGNORE INTO utilisateurs(login,nom,password) VALUES(?,?,?)')
    ->execute(['admin', 'Administrateur', password_hash('Admin@123', PASSWORD_DEFAULT)]);
echo 'Compte prêt : admin / Admin@123. Supprimez ensuite ce fichier. <a href="index.php">Connexion</a>';
