<?php
class Product
{
    private $db;

    private const BUNDLED_IMAGE_MAP = [
        'Atelier Wool Jacket' => 'atelier-wool-jacket',
        'Silk Blend Shirt' => 'silk-blend-shirt',
        'Noir Tailored Trousers' => 'noir-tailored-trousers',
        'Élan Derby' => 'elan-derby',
        'Horizon Sneaker' => 'horizon-sneaker',
        'Avenue Loafer' => 'avenue-loafer',
        'Avenue Messenger' => 'avenue-messenger',
        'Noir City Tote' => 'noir-city-tote',
        'Ligne Crossbody' => 'ligne-crossbody',
        'Signature Belt' => 'signature-belt',
        'Halo Sunglasses' => 'halo-sunglasses',
        'Compact Leather Wallet' => 'compact-leather-wallet',
        'Sculpted Blazer' => 'sculpted-blazer',
        'Lumière Midi Dress' => 'lumiere-midi-dress',
        'Épure Knit Top' => 'epure-knit-top',
        'Élise Pump' => 'elise-pump',
        'Lumi Sneaker' => 'lumi-sneaker',
        'Ligne Sandal' => 'ligne-sandal',
        'Élan Shoulder Bag' => 'elan-shoulder-bag',
        'Lumière Mini Tote' => 'lumiere-mini-tote',
        'Arc Crossbody' => 'arc-crossbody',
        'Atelier Silk Scarf' => 'atelier-silk-scarf',
        'Ligne Belt' => 'ligne-belt',
        'Éclat Sunglasses' => 'eclat-sunglasses',
        'Áo thun nam' => 'ao-thun-nam',
        'Quần Jeans' => 'quan-jeans',
    ];

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function all(): array
    {
        $rows = $this->db
            ->query("SELECT p.*, (SELECT COALESCE(SUM(v.stock),0) FROM product_variants v WHERE v.product_id=p.id) available_stock, c.name category_name FROM products p JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC")
            ->fetchAll(PDO::FETCH_ASSOC);

        return array_map([$this, 'withResolvedImage'], $rows);
    }

    public function latest(int $limit = 8): array
    {
        $limit = max(1, min($limit, 40));
        return array_slice(array_values(array_filter($this->all(),fn($p)=>$p['is_active'])), 0, $limit);
    }

    public function savedProducts(array $ids): array
    {
        if (!$ids) return [];
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $query = $this->db->prepare(
            "SELECT p.*, (SELECT COALESCE(SUM(v.stock),0) FROM product_variants v
                          WHERE v.product_id=p.id) available_stock
             FROM products p WHERE p.is_active=1 AND p.id IN ($placeholders)"
        );
        $query->execute(array_values($ids));
        $byId = array_column($query->fetchAll(), null, 'id');
        $products = [];
        foreach ($ids as $id) {
            if (isset($byId[$id])) $products[] = $this->withResolvedImage($byId[$id]);
        }
        return $products;
    }

    public function catalog(array $filters = []): array
    {
        $products = $this->all();
        $newIds = array_map('intval', array_column(array_slice($products, 0, 12), 'id'));
        $result = [];

        foreach ($products as $product) {
            if(!$product['is_active']) continue;
            $meta = $this->classify($product);
            $product['gender_key'] = $meta['gender'];
            $product['type_key'] = $meta['type'];
            $product['is_new'] = in_array((int)$product['id'], $newIds, true);

            $gender = $filters['gender'] ?? '';
            $type = $filters['type'] ?? '';
            $q = mb_strtolower(trim($filters['q'] ?? ''), 'UTF-8');
            $minPrice = isset($filters['min_price']) && $filters['min_price'] !== '' ? (float)$filters['min_price'] : null;
            $maxPrice = isset($filters['max_price']) && $filters['max_price'] !== '' ? (float)$filters['max_price'] : null;
            $inStock = !empty($filters['in_stock']);
            $onlyNew = !empty($filters['new']);

            if ($gender && $gender !== 'all' && $product['gender_key'] !== $gender) {
                continue;
            }
            if ($type && $type !== 'all' && $product['type_key'] !== $type) {
                continue;
            }
            if ($onlyNew && !$product['is_new']) {
                continue;
            }
            if ($inStock && (int)$product['quantity'] <= 0) {
                continue;
            }
            if ($minPrice !== null && (float)$product['price'] < $minPrice) {
                continue;
            }
            if ($maxPrice !== null && (float)$product['price'] > $maxPrice) {
                continue;
            }
            if ($q !== '') {
                $haystack = mb_strtolower(
                    ($product['name'] ?? '') . ' ' . ($product['description'] ?? '') . ' ' . ($product['category_name'] ?? ''),
                    'UTF-8'
                );
                if (!str_contains($haystack, $q)) {
                    continue;
                }
            }

            $result[] = $product;
        }

        $sort = $filters['sort'] ?? 'newest';
        if ($sort === 'price_asc') {
            usort($result, fn($a, $b) => (float)$a['price'] <=> (float)$b['price']);
        } elseif ($sort === 'price_desc') {
            usort($result, fn($a, $b) => (float)$b['price'] <=> (float)$a['price']);
        } elseif ($sort === 'name') {
            usort($result, fn($a, $b) => strcasecmp($a['name'], $b['name']));
        }

        return $result;
    }

    private function classify(array $product): array
    {
        $category = mb_strtolower(trim($product['category_name'] ?? ''), 'UTF-8');
        $name = mb_strtolower(trim($product['name'] ?? ''), 'UTF-8');

        $gender = 'unisex';
        if (str_starts_with($category, 'men ') || str_contains($category, 'nam')) {
            $gender = 'men';
        } elseif (str_starts_with($category, 'women ') || str_contains($category, 'nữ')) {
            $gender = 'women';
        } elseif (in_array($category, ['áo', 'quần', 'giày'], true) || str_contains($name, 'nam')) {
            $gender = 'men';
        }

        $type = 'ready-to-wear';
        if (str_contains($category, 'shoe') || str_contains($category, 'giày')) {
            $type = 'shoes';
        } elseif (str_contains($category, 'bag') || str_contains($category, 'túi')) {
            $type = 'bags';
        } elseif (str_contains($category, 'access') || str_contains($category, 'phụ kiện')) {
            $type = 'accessories';
        } elseif (str_contains($category, 'ready') || in_array($category, ['áo', 'quần'], true)) {
            $type = 'ready-to-wear';
        }

        return ['gender' => $gender, 'type' => $type];
    }

    private function withResolvedImage(array $product): array
    {
        $product['legacy_quantity']=$product['quantity'];$product['quantity']=(int)$product['available_stock'];
        $product['regular_price']=$product['price'];
        if($product['sale_price']!==null) $product['price']=$product['sale_price'];
        if (!empty($product['image'])) {
            return $product;
        }

        $name = (string)($product['name'] ?? '');
        $slug = self::BUNDLED_IMAGE_MAP[$name] ?? null;
        if (!$slug) {
            return $product;
        }

        $relative = 'public/images/products/' . $slug . '/cover.webp';
        $absolute = __DIR__ . '/../' . $relative;
        if (is_file($absolute)) {
            $product['image'] = $relative;
        }

        return $product;
    }

    public function categories(): array
    {
        return $this->db->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $s = $this->db->prepare("
            SELECT
                p.*, (SELECT COALESCE(SUM(v.stock),0) FROM product_variants v WHERE v.product_id=p.id) available_stock,
                c.name AS category_name
            FROM products p
            LEFT JOIN categories c
                ON c.id = p.category_id
            WHERE p.id = ?
            LIMIT 1
        ");

        $s->execute([(int)$id]);
        $product = $s->fetch(PDO::FETCH_ASSOC);

        return $product ? $this->withResolvedImage($product) : false;
    }

    public function related(int $categoryId, int $excludeId, int $limit = 4): array
    {
        $limit = max(1, min($limit, 8));

        $s = $this->db->prepare("
            SELECT
                p.*, (SELECT COALESCE(SUM(v.stock),0) FROM product_variants v WHERE v.product_id=p.id) available_stock,
                c.name AS category_name
            FROM products p
            LEFT JOIN categories c
                ON c.id = p.category_id
            WHERE p.category_id = ?
              AND p.id != ? AND p.is_active=1
            ORDER BY p.id DESC
            LIMIT $limit
        ");

        $s->execute([$categoryId, $excludeId]);
        $rows = $s->fetchAll(PDO::FETCH_ASSOC);

        return array_map([$this, 'withResolvedImage'], $rows);
    }

    public function create($d)
    {
        $s = $this->db->prepare("INSERT INTO products(category_id,name,price,quantity,image,description,is_active,sale_price) VALUES(?,?,?,?,?,?,?,?)");
        return $s->execute([$d['category_id'], $d['name'], $d['price'], $d['quantity'], $d['image'], $d['description'], $d['is_active'], $d['sale_price']]);
    }

    public function update($id, $d)
    {
        $s = $this->db->prepare("UPDATE products SET category_id=?,name=?,price=?,quantity=?,image=?,description=?,is_active=?,sale_price=? WHERE id=?");
        return $s->execute([$d['category_id'], $d['name'], $d['price'], $d['quantity'], $d['image'], $d['description'], $d['is_active'], $d['sale_price'], $id]);
    }

    public function delete($id)
    {
        $s = $this->db->prepare("UPDATE products SET is_active=0 WHERE id=?");
        return $s->execute([$id]);
    }

    public function isReferencedByOrder(int $id): bool
    {
        $s = $this->db->prepare("SELECT 1 FROM order_details WHERE product_id=? LIMIT 1");
        $s->execute([$id]);
        return (bool)$s->fetchColumn();
    }
}
