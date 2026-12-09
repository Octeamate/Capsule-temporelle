
<?php

require_once __DIR__ . '/app/config/database.php';

use App\Database\Database;

try {
    $db = Database::getInstance()->getConnexion();

    echo "Connexion à la base de données réussie !";

} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}
