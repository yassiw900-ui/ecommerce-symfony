<?php

namespace App\Service\Cart;

use App\Entity\Product;
use App\Service\DTO\CartItem;

interface CartInterface
{
    public function add(Product $product, int $quantity = 1): void;
    public function remove(int $productId): void;
    public function getItems(): array;
    public function getTotal(): float;
    public function clear(): void;
}
