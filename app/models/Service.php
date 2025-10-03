<?php
ini_set('display_error', 1);
ini_set('display_startup_error', 1);
error_reporting(E_ALL);
class Service {
    private $pdo;

    public function __construct() {
        require __DIR__ . "/../../core/conect.php"; 
        $this->pdo = $pdo;
    }

    public function search($bairro, $categoria, $lat, $lng, $radius = 5) {
        $sql = "
        SELECT id, name, address, category, lat, lng,
        (6371 * ACOS(
            COS(RADIANS(:lat)) * COS(RADIANS(lat)) *
            COS(RADIANS(lng) - RADIANS(:lng)) +
            SIN(RADIANS(:lat)) * SIN(RADIANS(lat))
        )) AS distance_km
        FROM services
        WHERE address LIKE :bairro
        AND category LIKE :categoria
        HAVING distance_km <= :radius
        ORDER BY distance_km ASC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':lat', $lat);
        $stmt->bindValue(':lng', $lng);
        $stmt->bindValue(':radius', $radius);
        $stmt->bindValue(':bairro', "%$bairro%");
        $stmt->bindValue(':categoria', "%$categoria%");
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
