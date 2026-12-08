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
        $sql = "SELECT lp.*, p.business_name AS producer_name, p.region, p.city, p.is_certified_organic
                FROM local_products lp
                JOIN producers p ON lp.producer_id = p.id
                WHERE lp.in_stock = 1";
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
        $allowedCategories = ['oils', 'spices', 'cereals', 'fruits', 'honey', 'artisanal', 'other'];
        $category = in_array($data['category'] ?? '', $allowedCategories, true) ? $data['category'] : 'other';
        $title = $data['title_fr'] ?? ($data['name_fr'] ?? '');
        $stmt = $this->db->prepare("
            INSERT INTO local_products (producer_id, name_fr, name_en, name_ar, category, price_dt, unit, image_url, terroir_description, in_stock)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
        ");
        $stmt->execute([
            (int)($data['producer_id'] ?? 1),
            $title,
            ($data['title_en'] ?? '') ?: $title,
            ($data['title_ar'] ?? '') ?: $title,
            $category,
            (float)($data['price_dt'] ?? 10.0),
            ($data['unit_label'] ?? '') ?: ($data['unit'] ?? '1kg'),
            ($data['image_url'] ?? '') ?: 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=600&q=80',
            ($data['description_fr'] ?? '') ?: ''
        ]);
        return (int)$this->db->lastInsertId();
    }
}
