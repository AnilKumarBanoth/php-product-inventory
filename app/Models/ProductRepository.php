<?php
/**
 * Product Repository
 *
 * Handles persistence and retrieval of product records in valid JSON and XML formats.
 */

namespace App\Models;

class ProductRepository
{
    /**
     * @var string
     */
    private $jsonPath;

    /**
     * @var string
     */
    private $xmlPath;

    public function __construct(?string $storageDir = null)
    {
        $dir = $storageDir ?: dirname(__DIR__, 2) . '/storage';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $this->jsonPath = $dir . '/products.json';
        $this->xmlPath = $dir . '/products.xml';

        $this->initializeFiles();
    }

    /**
     * Initialize JSON and XML storage files if they do not exist
     */
    private function initializeFiles(): void
    {
        if (!file_exists($this->jsonPath)) {
            file_put_contents($this->jsonPath, json_encode([], JSON_PRETTY_PRINT));
        }

        if (!file_exists($this->xmlPath)) {
            $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><products></products>');
            $xml->asXML($this->xmlPath);
        }
    }

    /**
     * Retrieve all product records ordered by datetime submitted
     *
     * @param string $direction 'asc' or 'desc'
     * @return array
     */
    public function getAll(string $direction = 'asc'): array
    {
        if (!file_exists($this->jsonPath)) {
            return [];
        }

        $content = file_get_contents($this->jsonPath);
        $products = json_decode($content, true);

        if (!is_array($products)) {
            return [];
        }

        // Sort by datetime_submitted
        usort($products, function ($a, $b) use ($direction) {
            $tA = strtotime($a['datetime_submitted'] ?? 0);
            $tB = strtotime($b['datetime_submitted'] ?? 0);
            return $direction === 'desc' ? ($tB <=> $tA) : ($tA <=> $tB);
        });

        return $products;
    }

    /**
     * Calculate sum total of all products' total values
     *
     * @param array|null $products
     * @return float
     */
    public function getSumTotal(?array $products = null): float
    {
        $list = $products !== null ? $products : $this->getAll();
        $sum = 0.0;
        foreach ($list as $item) {
            $sum += (float)($item['total_value'] ?? 0);
        }
        return round($sum, 2);
    }

    /**
     * Add a new product record
     *
     * @param string $name
     * @param int $quantity
     * @param float $price
     * @return array The created product
     */
    public function create(string $name, int $quantity, float $price): array
    {
        $products = $this->getAll('asc');

        $quantity = max(0, $quantity);
        $price = max(0.0, round($price, 2));
        $totalValue = round($quantity * $price, 2);

        $newProduct = [
            'id' => uniqid('prod_', true),
            'product_name' => trim($name),
            'quantity' => $quantity,
            'price' => $price,
            'datetime_submitted' => date('Y-m-d H:i:s'),
            'total_value' => $totalValue
        ];

        $products[] = $newProduct;

        $this->saveAll($products);

        return $newProduct;
    }

    /**
     * Update an existing product record (Extra Credit)
     *
     * @param string $id
     * @param string $name
     * @param int $quantity
     * @param float $price
     * @return array|null The updated product, or null if not found
     */
    public function update(string $id, string $name, int $quantity, float $price): ?array
    {
        $products = $this->getAll('asc');
        $updatedItem = null;

        $quantity = max(0, $quantity);
        $price = max(0.0, round($price, 2));
        $totalValue = round($quantity * $price, 2);

        foreach ($products as &$product) {
            if ($product['id'] === $id) {
                $product['product_name'] = trim($name);
                $product['quantity'] = $quantity;
                $product['price'] = $price;
                $product['total_value'] = $totalValue;
                $updatedItem = $product;
                break;
            }
        }

        if ($updatedItem !== null) {
            $this->saveAll($products);
        }

        return $updatedItem;
    }

    /**
     * Delete a product record
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        $products = $this->getAll('asc');
        $originalCount = count($products);

        $products = array_values(array_filter($products, function ($p) use ($id) {
            return $p['id'] !== $id;
        }));

        if (count($products) < $originalCount) {
            $this->saveAll($products);
            return true;
        }

        return false;
    }

    /**
     * Save data to both JSON and XML files
     *
     * @param array $products
     */
    private function saveAll(array $products): void
    {
        // 1. Save valid JSON
        file_put_contents(
            $this->jsonPath,
            json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );

        // 2. Save valid XML with formatting
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $root = $dom->createElement('products');
        $dom->appendChild($root);

        foreach ($products as $p) {
            $prodElem = $dom->createElement('product');
            $prodElem->setAttribute('id', (string)($p['id'] ?? ''));

            $nameElem = $dom->createElement('product_name');
            $nameElem->appendChild($dom->createTextNode((string)$p['product_name']));
            $prodElem->appendChild($nameElem);

            $qtyElem = $dom->createElement('quantity', (string)$p['quantity']);
            $prodElem->appendChild($qtyElem);

            $priceElem = $dom->createElement('price', sprintf('%.2f', $p['price']));
            $prodElem->appendChild($priceElem);

            $dateElem = $dom->createElement('datetime_submitted', (string)$p['datetime_submitted']);
            $prodElem->appendChild($dateElem);

            $totalElem = $dom->createElement('total_value', sprintf('%.2f', $p['total_value']));
            $prodElem->appendChild($totalElem);

            $root->appendChild($prodElem);
        }

        $dom->save($this->xmlPath);
    }
}
