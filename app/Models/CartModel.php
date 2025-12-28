<?php
/**
 * Cart Model (Session based)
 */

class CartModel
{
    /**
     * Initialize cart
     */
    public function __construct()
    {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    /**
     * Get all cart items
     */
    public function getAll()
    {
        return $_SESSION['cart'];
    }

    /**
     * Add item to cart
     */
    public function add($productId, $quantity = 1)
    {
        $productId = intval($productId);
        $quantity = intval($quantity);
        
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] += $quantity;
        } else {
            $_SESSION['cart'][$productId] = $quantity;
        }
    }

    /**
     * Update item quantity
     */
    public function update($productId, $quantity)
    {
        $productId = intval($productId);
        $quantity = intval($quantity);
        
        if ($quantity <= 0) {
            $this->remove($productId);
        } else {
            $_SESSION['cart'][$productId] = $quantity;
        }
    }

    /**
     * Remove item from cart
     */
    public function remove($productId)
    {
        $productId = intval($productId);
        if (isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
        }
    }

    /**
     * Clear cart
     */
    public function clear()
    {
        $_SESSION['cart'] = [];
    }

    /**
     * Get cart count
     */
    public function count()
    {
        return array_sum($_SESSION['cart']);
    }

    /**
     * Get cart total
     */
    public function getTotal($products)
    {
        $total = 0;
        foreach ($products as $product) {
            $quantity = isset($_SESSION['cart'][$product['ID']]) ? $_SESSION['cart'][$product['ID']] : 0;
            $total += $product['new_price'] * $quantity;
        }
        return $total;
    }

    /**
     * Check if cart is empty
     */
    public function isEmpty()
    {
        return empty($_SESSION['cart']);
    }

    /**
     * Get item quantity
     */
    public function getQuantity($productId)
    {
        $productId = intval($productId);
        return isset($_SESSION['cart'][$productId]) ? $_SESSION['cart'][$productId] : 0;
    }
}
