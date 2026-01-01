<?php

namespace App\Http\Controllers;

use App\Jobs\SendLowStockNotification;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    public function index(): Response
    {
        $cartItems = auth()->user()->cartItems()->with('product')->get();

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return Inertia::render('Cart/Index', [
            'cartItems' => $cartItems,
            'total' => $total,
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = CartItem::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $validated['quantity'];

            if ($newQuantity > $product->stock_quantity) {
                return redirect()->back()->with('error', 'Not enough stock available.');
            }

            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            if ($validated['quantity'] > $product->stock_quantity) {
                return redirect()->back()->with('error', 'Not enough stock available.');
            }

            CartItem::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
            ]);
        }

        // Check if stock is low (10 or less) and dispatch notification job
        $product->refresh();
        if ($product->stock_quantity <= 10 && $product->stock_quantity > 0) {
            SendLowStockNotification::dispatch($product);
        }

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }

        if ($validated['quantity'] > $cartItem->product->stock_quantity) {
            return redirect()->back()->with('error', 'Not enough stock available.');
        }

        $cartItem->update(['quantity' => $validated['quantity']]);

        return redirect()->back()->with('success', 'Cart updated!');
    }

    public function remove(CartItem $cartItem): RedirectResponse
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }

        $cartItem->delete();

        return redirect()->back()->with('success', 'Item removed from cart!');
    }

    public function checkout(): RedirectResponse
    {
        $cartItems = auth()->user()->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty.');
        }

        DB::transaction(function () use ($cartItems) {
            // Calculate total
            $total = $cartItems->sum(function ($item) {
                return $item->quantity * $item->product->price;
            });

            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'total' => $total,
                'status' => 'completed',
            ]);

            // Create order items and update product stock
            foreach ($cartItems as $cartItem) {
                // Create order item
                $order->items()->create([
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->product->price,
                ]);

                // Decrease product stock
                $cartItem->product->decrement('stock_quantity', $cartItem->quantity);

                // Check if stock is low after checkout
                $cartItem->product->refresh();
                if ($cartItem->product->stock_quantity <= 10 && $cartItem->product->stock_quantity > 0) {
                    SendLowStockNotification::dispatch($cartItem->product);
                }

                // Delete cart item
                $cartItem->delete();
            }
        });

        return redirect()->route('products.index')->with('success', 'Order placed successfully!');
    }
}
