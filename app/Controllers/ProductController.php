<?php
/**
 * Product Controller
 *
 * Handles HTTP/Ajax API requests for products.
 */

namespace App\Controllers;

use App\Models\ProductRepository;

class ProductController
{
    /**
     * @var ProductRepository
     */
    private $repository;

    public function __construct(?ProductRepository $repository = null)
    {
        $this->repository = $repository ?: new ProductRepository();
    }

    /**
     * Return all products and sum total in JSON
     */
    public function index(): void
    {
        $products = $this->repository->getAll('asc');
        $sumTotal = $this->repository->getSumTotal($products);

        $this->jsonResponse([
            'success' => true,
            'data' => $products,
            'sum_total' => $sumTotal,
            'count' => count($products)
        ]);
    }

    /**
     * Create a new product from POST data
     */
    public function store(): void
    {
        $input = $this->getRequestData();

        $errors = $this->validate($input);
        if (!empty($errors)) {
            $this->jsonResponse([
                'success' => false,
                'errors' => $errors
            ], 422);
            return;
        }

        $name = (string)$input['product_name'];
        $quantity = (int)$input['quantity'];
        $price = (float)$input['price'];

        $created = $this->repository->create($name, $quantity, $price);
        $products = $this->repository->getAll('asc');
        $sumTotal = $this->repository->getSumTotal($products);

        $this->jsonResponse([
            'success' => true,
            'message' => 'Product added successfully!',
            'created' => $created,
            'data' => $products,
            'sum_total' => $sumTotal
        ], 201);
    }

    /**
     * Update an existing product (Extra credit)
     */
    public function update(): void
    {
        $input = $this->getRequestData();

        $id = $input['id'] ?? '';
        if (empty($id)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Product ID is required.'
            ], 400);
            return;
        }

        $errors = $this->validate($input);
        if (!empty($errors)) {
            $this->jsonResponse([
                'success' => false,
                'errors' => $errors
            ], 422);
            return;
        }

        $name = (string)$input['product_name'];
        $quantity = (int)$input['quantity'];
        $price = (float)$input['price'];

        $updated = $this->repository->update($id, $name, $quantity, $price);

        if (!$updated) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Product not found.'
            ], 404);
            return;
        }

        $products = $this->repository->getAll('asc');
        $sumTotal = $this->repository->getSumTotal($products);

        $this->jsonResponse([
            'success' => true,
            'message' => 'Product updated successfully!',
            'updated' => $updated,
            'data' => $products,
            'sum_total' => $sumTotal
        ]);
    }

    /**
     * Delete a product
     */
    public function destroy(): void
    {
        $input = $this->getRequestData();
        $id = $input['id'] ?? '';

        if (empty($id)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Product ID is required.'
            ], 400);
            return;
        }

        $deleted = $this->repository->delete($id);

        $products = $this->repository->getAll('asc');
        $sumTotal = $this->repository->getSumTotal($products);

        $this->jsonResponse([
            'success' => $deleted,
            'message' => $deleted ? 'Product deleted.' : 'Product not found.',
            'data' => $products,
            'sum_total' => $sumTotal
        ]);
    }

    /**
     * Validate input data
     */
    private function validate(array $input): array
    {
        $errors = [];

        if (empty(trim($input['product_name'] ?? ''))) {
            $errors['product_name'] = 'Product name is required.';
        }

        if (!isset($input['quantity']) || !is_numeric($input['quantity']) || (int)$input['quantity'] < 0) {
            $errors['quantity'] = 'Quantity in stock must be a non-negative number.';
        }

        if (!isset($input['price']) || !is_numeric($input['price']) || (float)$input['price'] < 0) {
            $errors['price'] = 'Price per item must be a valid positive amount.';
        }

        return $errors;
    }

    /**
     * Get request parameters from $_POST or php://input JSON
     */
    private function getRequestData(): array
    {
        if (!empty($_POST)) {
            return $_POST;
        }

        $raw = file_get_contents('php://input');
        if (!empty($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return [];
    }

    /**
     * Send JSON response
     */
    private function jsonResponse(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data);
        exit;
    }
}
