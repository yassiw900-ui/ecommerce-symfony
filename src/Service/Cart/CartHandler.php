<?php

namespace App\Service\Cart;

use App\Entity\Product;

class CartHandler
{
    public function __construct(private CartInterface $cart) {}

    public function addProduct(Product $product, int $quantity = 1): void
    {
        if ($quantity < 1) {
            return;
        }
        $this->cart->add($product, $quantity);
    }

    public function removeProduct(int $productId): void
    {
        $this->cart->remove($productId);
    }

    public function getCartItems(): array
    {
        return $this->cart->getItems();
    }

    public function getTotal(): float
    {
        return $this->cart->getTotal();
    }

    public function clearCart(): void
    {
        $this->cart->clear();
    }
}
