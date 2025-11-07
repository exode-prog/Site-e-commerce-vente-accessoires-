<?php
echo "🔄 Installation de la base de données...<br>";

// Inclure d'abord database.php
include 'config/database.php';

// Puis setup.php (sans qu'il n'inclue database.php lui-même)
include 'config/database/setup.php';

echo "🎉 Installation terminée! <a href='index.php'>Accéder au site</a>";
?>
