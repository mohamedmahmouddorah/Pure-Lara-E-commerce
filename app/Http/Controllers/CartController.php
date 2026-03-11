<?php

namespace App\Http\Controllers;

use App\Helpers\CartHelper;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * View cart page
     */
    public function index()
    {
        $cartData = CartHelper::getCartWithDetails();
        return view('cart.index', [
            'items' => $cartData['items'],
            'total' => $cartData['total'],
        ]);
    }

    /**
     * Add item to cart
     */
    public function add(Request $request)
    {
        $productId = (int) $request->input('product_id', 0);
        $qty = (int) $request->input('quantity', 1);
        $redirect = $request->input('redirect', 'cart');

        if ($productId > 0) {
            CartHelper::addToCart($productId, $qty);
        }

        return redirect($redirect);
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request)
    {
        $productId = (int) $request->input('product_id', 0);
        $qty = (int) $request->input('quantity', 1);

        if ($productId > 0) {
            CartHelper::updateCartQty($productId, $qty);
        }

        return redirect()->route('cart');
    }

    /**
     * Remove item from cart
     */
    public function remove(Request $request)
    {
        $productId = (int) $request->input('product_id', 0);

        if ($productId > 0) {
            CartHelper::removeFromCart($productId);
        }

        return redirect()->route('cart');
    }

    /**
     * Clear entire cart
     */
    public function clear()
    {
        CartHelper::clearCart();
        return redirect()->route('cart');
    }

    /**
     * Checkout page
     */
    public function checkout()
    {
        $cartData = CartHelper::getCartWithDetails();

        if (empty($cartData['items'])) {
            return redirect()->route('cart');
        }

        $userPhone = Auth::user()->phone ?? '';

        return view('cart.checkout', [
            'items' => $cartData['items'],
            'total' => $cartData['total'],
            'userPhone' => $userPhone,
        ]);
    }

    /**
     * Process checkout
     */
    public function processCheckout(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'address' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        $cartData = CartHelper::getCartWithDetails();
        $items = $cartData['items'];
        $total = $cartData['total'];

        if (empty($items)) {
            return redirect()->route('cart');
        }

        try {
            DB::beginTransaction();

            // Create Order
            $order = Order::create([
                'buyer_id' => Auth::id(),
                'total' => $total,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'shipping_address' => $request->address,
                'phone' => $request->phone,
                'notes' => $request->notes,
            ]);

            // Add Order Items & Update Stock
            foreach ($items as $item) {
                $product = $item['product'];
                $qtyRequested = $item['quantity'];

                if ($product->stock < $qtyRequested) {
                    throw new \Exception("Stock error: {$product->name} only has {$product->stock} left.");
                }

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $qtyRequested,
                    'price' => $product->price,
                ]);

                $product->decrement('stock', $qtyRequested);
            }

            DB::commit();
            CartHelper::clearCart();

            return redirect()->route('order.success', ['id' => $order->id]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Transaction failed: ' . $e->getMessage());
        }
    }

    /**
     * Order success page
     */
    public function orderSuccess(Request $request)
    {
        $orderId = (int) $request->input('id', 0);
        if ($orderId <= 0) {
            return redirect()->route('home');
        }

        return view('cart.order_success', compact('orderId'));
    }

    /**
     * My orders page
     */
    public function myOrders()
    {
        $orders = Order::with(['items.product'])
            ->where('buyer_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('cart.my_orders', compact('orders'));
    }
}
