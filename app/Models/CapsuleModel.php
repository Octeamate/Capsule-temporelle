<?php

declare(strict_types=1);

namespace App\Models;

use App\Database\Database;
use App\Entities\Capsule;
use PDO;

class CapsuleModel
{
    private PDO $connexion;

    public function __construct()
    {
        $this->connexion = Database::getInstance()->getConnexion();
    }

    public function getAll(): array
    {
        $sql = "SELECT c.*, t.nom_theme
        FROM capsule AS c
        INNER JOIN theme AS t ON c.id_theme = t.id_theme";

        $stmt = $this->connexion->prepare($sql);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $capsules = [];

        foreach ($result as $donnees) {
            $capsules[] = $this->createObjectCapsule($donnees);
        }

        return $capsules;
    }

    public function findById(int $id): ?Capsule
    {
        $sql = "SELECT c.*, t.nom_theme
        FROM capsules AS c
        INNER JOIN theme AS t ON c.id_theme = t.id_theme
        WHERE c.id_capsule = :id";

        $stmt = $this->connexion->prepare($sql);
        $stmt->execute(['id' => $id]);

        $donnees = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$donnees){
            return null;
        }

        return $this->createObjectCapsule($donnees);
    }

    public function create(Capsule $capsule): int
    {
        $sql = "INSERT INTO capsule
            (titre, message, auteur, date_ouverture, destinataire, id_theme)
            VALUES
            (:titre, :message, :auteur, :date_ouverture, :destinataire, :id_theme)";

        $stmt = $this->connexion->prepare($sql);

        $stmt->execute([
            'titre'=>$capsule->getTitle(),
            'message'=>$capsule->getMessage(),
            'auteur'=>$capsule->getAuthor(),
            'date_ouverture'=>$capsule->getDateOuverture(),
            'destinataire'=>$capsule->getDestinataire(),
            'id_theme'=>$capsule->getInsertId()
        ]);
        return (int) $this->connexion->lastInsertId();
    }

    public function findByFilters(?string $etat, ?string $destinataire): array
{
    $sql = "SELECT c.*, t.nom_theme
            FROM capsule AS c
            INNER JOIN theme AS t ON c.id_theme = t.id_theme";

    $conditions = [];
    $parametres = [];

    if ($etat === 'scellee') {
        $conditions[] = "c.date_ouverture > CURDATE()";
    } elseif ($etat === 'ouverte') {
        $conditions[] = "c.date_ouverture <= CURDATE()";
    }

    if ($destinataire !== null && $destinataire !== '') {
        $conditions[] = "c.destinataire LIKE :destinataire";
        $parametres['destinataire'] = '%' . $destinataire . '%';
    }

    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $stmt = $this->connexion->prepare($sql);
    $stmt->execute($parametres);

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $capsules = [];

    foreach ($result as $donnees) {
        $capsules[] = $this->createObjectCapsule($donnees);
    }

    return $capsules;
}

    private function createObjectCapsule(array $donnees): Capsule
    {
        return new Capsule(
        $donnees['titre'],
        $donnees['message'],
        $donnees['auteur'],
        $donnees['date_ouverture'],
        $donnees['destinataire'],
        (int) $donnees['id_theme'],
        (int) $donnees['id_capsule'],
        $donnees['date_creation'],
        $donnees['nom_theme']
        );
    }
}
