<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cart = Auth::user()->cart;

        if (!$cart) {
            $cart = Cart::create(['user_id' => Auth::id()]);
        }

        $cartItems = $cart->items()->with('product')->get();
        $total = $cart->total;

        return view('cart.index', compact('cart', 'cartItems', 'total'));
    }

    public function add(Request $request, $productId)
    {
        // Get quantity from JSON or form data
        $quantity = $request->input('quantity', $request->json('quantity', 1));

        $request->merge(['quantity' => $quantity]);

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($productId);

        if ($product->stock < $request->quantity) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Stock tidak mencukupi!'], 400);
            }
            return redirect()->back()->with('error', 'Stock tidak mencukupi!');
        }

        $cart = Auth::user()->cart;

        if (!$cart) {
            $cart = Cart::create(['user_id' => Auth::id()]);
        }

        $existingItem = $cart->items()->where('product_id', $productId)->first();

        if ($existingItem) {
            $newQuantity = $existingItem->quantity + $request->quantity;

            if ($product->stock < $newQuantity) {
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Stock tidak mencukupi!'], 400);
                }
                return redirect()->back()->with('error', 'Stock tidak mencukupi!');
            }

            $existingItem->update(['quantity' => $newQuantity]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $productId,
                'quantity' => $request->quantity,
                'price' => $product->price
            ]);
        }

        // Get total cart items count
        $cartCount = $cart->items()->sum('quantity');

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan ke keranjang!',
                'cart_count' => $cartCount
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = CartItem::findOrFail($itemId);

        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403);
        }

        if ($cartItem->product->stock < $request->quantity) {
            return redirect()->back()->with('error', 'Stock tidak mencukupi!');
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return redirect()->route('cart.index')->with('success', 'Jumlah produk berhasil diupdate!');
    }

    public function remove($itemId)
    {
        $cartItem = CartItem::findOrFail($itemId);

        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Produk berhasil dihapus dari keranjang!');
    }
}
