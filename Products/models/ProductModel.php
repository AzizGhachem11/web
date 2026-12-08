<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class ProductModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function listProducts(string $region = ''): array {
        $sql = "SELECT lp.*, p.business_name AS producer_name, p.region, p.city, p.is_bio_certified
                FROM local_products lp
                JOIN producers p ON lp.producer_id = p.id
                WHERE lp.is_available = 1";
        $params = [];
        if ($region !== '') {
            $sql .= " AND p.region LIKE ?";
            $params[] = "%{$region}%";
        }
        $sql .= " ORDER BY lp.id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function listSeasonal(): array {
        return $this->db->query("SELECT * FROM seasonal_products ORDER BY id ASC")->fetchAll();
    }

    public function listProducers(): array {
        return $this->db->query("SELECT * FROM producers ORDER BY id ASC")->fetchAll();
    }

    public function addProduct(array $data): int {
        $stmt = $this->db->prepare("
            INSERT INTO local_products (producer_id, title_fr, title_en, title_ar, category, origin_region, price_dt, unit_label, is_bio, is_available, description_fr)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?)
        ");
        $stmt->execute([
            (int)($data['producer_id'] ?? 1),
            $data['title_fr'],
            $data['title_en'] ?: $data['title_fr'],
            $data['title_ar'] ?: $data['title_fr'],
            $data['category'] ?: 'terroir',
            $data['origin_region'] ?: 'Tunisie',
            (float)($data['price_dt'] ?? 10.0),
            $data['unit_label'] ?: '1kg',
            !empty($data['is_bio']) ? 1 : 0,
            $data['description_fr'] ?: ''
        ]);
        return (int)$this->db->lastInsertId();
    }
}
