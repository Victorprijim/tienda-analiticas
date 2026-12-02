<?php

namespace App\Services;

use App\Models\Analytic;
use Throwable;

class Analytics
{
    public const REGISTER = 'register';
    public const LOGIN = 'login';
    public const LOGOUT = 'logout';
    public const PRODUCT_LISTED = 'product_listed';
    public const PRODUCT_SEARCHED = 'product_searched';
    public const PRODUCT_VIEWED = 'product_viewed';
    public const CART_ADDED = 'cart_added';
    public const CART_UPDATED = 'cart_updated';
    public const CART_REMOVED = 'cart_removed';
    public const CHECKOUT_STARTED = 'checkout_started';
    public const ORDER_PLACED = 'order_placed';
    public const PRODUCT_PURCHASED = 'product_purchased';
    public const ACCOUNT_UPDATED = 'account_updated';
    public const ACCOUNT_DELETED = 'account_deleted';

    public const FUNNEL = [
        self::PRODUCT_VIEWED => 'Productos vistos',
        self::CART_ADDED => 'Añadidos al carrito',
        self::CHECKOUT_STARTED => 'Checkout iniciado',
        self::ORDER_PLACED => 'Pedidos realizados',
    ];

    public static function keys(): array
    {
        return [
            self::REGISTER => 'Registro',
            self::LOGIN => 'Login',
            self::LOGOUT => 'Logout',
            self::PRODUCT_LISTED => 'Listado de productos',
            self::PRODUCT_SEARCHED => 'Búsqueda de productos',
            self::PRODUCT_VIEWED => 'Producto visto',
            self::CART_ADDED => 'Añadido al carrito',
            self::CART_UPDATED => 'Carrito actualizado',
            self::CART_REMOVED => 'Quitado del carrito',
            self::CHECKOUT_STARTED => 'Checkout iniciado',
            self::ORDER_PLACED => 'Pedido realizado',
            self::PRODUCT_PURCHASED => 'Producto comprado',
            self::ACCOUNT_UPDATED => 'Cuenta actualizada',
            self::ACCOUNT_DELETED => 'Cuenta eliminada',
        ];
    }

    public static function track(string $key, ?int $productId = null, array $metadata = [], ?int $userId = null): ?Analytic
    {
        try {
            return Analytic::create([
                'key' => $key,
                'user_id' => $userId ?? auth()->id(),
                'product_id' => $productId,
                'session_id' => app()->bound('session') && request()->hasSession() ? request()->session()->getId() : null,
                'metadata' => $metadata ?: null,
            ]);
        } catch (Throwable) {
            return null;
        }
    }
}
