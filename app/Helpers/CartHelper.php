<?php

namespace App\Helpers;

use App\Models\Product;
use Illuminate\Support\Facades\Cookie;

class CartHelper
{
    /**
     * Get cart from session (primary) or cookie (fallback)
     */
    public static function getCart(): array
    {
        $sessionCart = session('cart', []);
        if (!empty($sessionCart)) {
            return $sessionCart;
        }

        $cookieCart = Cookie::get('cart');
        if ($cookieCart) {
            $cart = json_decode($cookieCart, true);
            if (is_array($cart)) {
                session(['cart' => $cart]);
                return $cart;
            }
        }

        return [];
    }

    /**
     * Save cart to both session and cookie
     */
    public static function saveCart(array $cart): void
    {
        session(['cart' => $cart]);
        Cookie::queue('cart', json_encode($cart), 60 * 24 * 30); // 30 days
    }

    /**
     * Add item to cart
     */
    public static function addToCart(int $productId, int $qty = 1): array
    {
        $cart = self::getCart();
        $qty = max(1, $qty);

        if (isset($cart[$productId])) {
            $cart[$productId] += $qty;
        } else {
            $cart[$productId] = $qty;
        }

        self::saveCart($cart);
        return $cart;
    }

    /**
     * Remove item from cart
     */
    public static function removeFromCart(int $productId): array
    {
        $cart = self::getCart();
        unset($cart[$productId]);
        self::saveCart($cart);
        return $cart;
    }

    /**
     * Update item quantity
     */
    public static function updateCartQty(int $productId, int $qty): array
    {
        $cart = self::getCart();
        if ($qty <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $qty;
        }
        self::saveCart($cart);
        return $cart;
    }

    /**
     * Get cart count
     */
    public static function getCartCount(): int
    {
        return array_sum(self::getCart());
    }

    /**
     * Clear cart
     */
    public static function clearCart(): void
    {
        session()->forget('cart');
        Cookie::queue(Cookie::forget('cart'));
    }

    /**
     * Get cart with product details
     */
    public static function getCartWithDetails(): array
    {
        $cart = self::getCart();
        if (empty($cart)) {
            return ['items' => [], 'total' => 0];
        }

        $products = Product::with('seller')
            ->whereIn('id', array_keys($cart))
            ->where('is_active', 1)
            ->get();

        $items = [];
        $total = 0;

        foreach ($products as $product) {
            $qty = $cart[$product->id];
            $subtotal = $product->price * $qty;
            $total += $subtotal;
            $items[] = [
                'product' => $product,
                'quantity' => $qty,
                'subtotal' => $subtotal,
            ];
        }

        return ['items' => $items, 'total' => $total];
    }
}
