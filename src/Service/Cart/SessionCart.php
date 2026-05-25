<?php

namespace App\Service\Cart;

use App\Entity\Product;
use App\Service\DTO\CartItem;
use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    private const CART_KEY = 'cart';

    public function __construct(private RequestStack $requestStack) {}

    private function getSession(): \Symfony\Component\HttpFoundation\Session\SessionInterface
    {
        return $this->requestStack->getSession();
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $items = $this->getSession()->get(self::CART_KEY, []);
        $id = $product->getId();

        if (isset($items[$id])) {
            $items[$id]->setQuantity($items[$id]->getQuantity() + $quantity);
        } else {
            $items[$id] = new CartItem($product, $quantity);
        }

        $this->getSession()->set(self::CART_KEY, $items);
    }

    public function remove(int $productId): void
    {
        $items = $this->getSession()->get(self::CART_KEY, []);
        unset($items[$productId]);
        $this->getSession()->set(self::CART_KEY, $items);
    }

    public function getItems(): array
    {
        return $this->getSession()->get(self::CART_KEY, []);
    }

    public function getTotal(): float
    {
        return array_reduce(
            $this->getItems(),
            fn(float $carry, CartItem $item) => $carry + $item->getSubtotal(),
            0.0
        );
    }

    public function clear(): void
    {
        $this->getSession()->remove(self::CART_KEY);
    }
}
