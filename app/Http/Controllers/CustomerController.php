<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    /* ─── Index / Browse ─────────────────────────────────────── */
    public function index(Request $request)
    {
        $categories = Category::all();
        $query      = Product::with('category')->where('is_active', true);

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }
        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(fn($q) => $q->where('title', 'like', "%$keyword%")
                                      ->orWhere('author', 'like', "%$keyword%"));
        }

        $products = $query->latest()->paginate(12)->withQueryString();
        $cartCount = Auth::check() ? Auth::user()->carts()->count() : 0;

        return view('customer.index', compact('categories', 'products', 'cartCount'));
    }

    public function show(Product $product)
    {
        $related   = Product::where('category_id', $product->category_id)
                            ->where('id', '!=', $product->id)->take(4)->get();
        $cartCount = Auth::check() ? Auth::user()->carts()->count() : 0;
        return view('customer.product-detail', compact('product', 'related', 'cartCount'));
    }

    /* ─── Cart ───────────────────────────────────────────────── */
    public function cart()
    {
        $cartItems = Auth::user()->carts()->with('product')->get();
        $subtotal  = $cartItems->sum('subtotal');
        return view('customer.cart', compact('cartItems', 'subtotal'));
    }

    public function addToCart(Request $request, Product $product)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $request->validate(['quantity' => 'required|integer|min:1']);
        $qty = $request->quantity;

        if ($qty > $product->stock) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $cart = Cart::where('user_id', Auth::id())->where('product_id', $product->id)->first();

        if ($cart) {
            $newQty = $cart->quantity + $qty;
            if ($newQty > $product->stock) {
                return back()->with('error', 'Stok tidak mencukupi.');
            }
            $cart->update(['quantity' => $newQty]);
        } else {
            Cart::create([
                'user_id'    => Auth::id(),
                'product_id' => $product->id,
                'quantity'   => $qty,
            ]);
        }

        return back()->with('success', '"' . $product->title . '" ditambahkan ke keranjang!');
    }

    public function updateCart(Request $request, Cart $cart)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        if ($request->quantity > $cart->product->stock) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }
        $cart->update(['quantity' => $request->quantity]);
        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function removeFromCart(Cart $cart)
    {
        $cart->delete();
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    /* ─── Checkout ───────────────────────────────────────────── */
    public function checkout()
    {
        $cartItems = Auth::user()->carts()->with('product')->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.cart')->with('error', 'Keranjang masih kosong.');
        }
        $subtotal = $cartItems->sum('subtotal');
        return view('customer.checkout', compact('cartItems', 'subtotal'));
    }

    public function processCheckout(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'payment_method'   => 'required|in:transfer_bank,cod,dompet_digital',
            'shipping_method'  => 'required|in:jne,jnt,sicepat,pos_indonesia',
        ]);

        $cartItems = Auth::user()->carts()->with('product')->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.cart')->with('error', 'Keranjang kosong.');
        }

        $shippingCosts = ['jne' => 15000, 'jnt' => 12000, 'sicepat' => 13000, 'pos_indonesia' => 10000];
        $shippingCost  = $shippingCosts[$request->shipping_method] ?? 15000;
        $subtotal      = $cartItems->sum('subtotal');
        $total         = $subtotal + $shippingCost;

        $transaction = Transaction::create([
            'invoice_number'   => Transaction::generateInvoiceNumber(),
            'user_id'          => Auth::id(),
            'subtotal'         => $subtotal,
            'shipping_cost'    => $shippingCost,
            'total'            => $total,
            'payment_method'   => $request->payment_method,
            'shipping_method'  => $request->shipping_method,
            'shipping_address' => $request->shipping_address,
            'status'           => 'pending',
            'notes'            => $request->notes,
        ]);

        foreach ($cartItems as $item) {
            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'product_id'     => $item->product_id,
                'product_title'  => $item->product->title,
                'product_author' => $item->product->author,
                'quantity'       => $item->quantity,
                'price'          => $item->product->price,
                'subtotal'       => $item->subtotal,
            ]);
            // Reduce stock
            $item->product->decrement('stock', $item->quantity);
        }

        // Clear cart
        Auth::user()->carts()->delete();

        return redirect()->route('customer.invoice', $transaction->id)
                         ->with('success', 'Pesanan berhasil dibuat!');
    }

    /* ─── Invoice ────────────────────────────────────────────── */
    public function invoice(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }
        $transaction->load('user', 'items.product');
        return view('invoice', compact('transaction'));
    }

    /* ─── Profile ────────────────────────────────────────────── */
    public function profile()
    {
        $user         = Auth::user();
        $transactions = $user->transactions()->with('items')->latest()->paginate(5);
        return view('customer.profile', compact('user', 'transactions'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name'     => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = $request->only('name', 'username', 'phone', 'address');
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
