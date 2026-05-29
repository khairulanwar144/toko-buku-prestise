<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /* ─── Dashboard ─────────────────────────────────────────── */
    public function dashboard()
    {
        $totalProducts    = Product::count();
        $totalCustomers   = User::where('role', 'pelanggan')->count();
        $totalTransactions = Transaction::count();
        $totalRevenue     = Transaction::where('status', '!=', 'cancelled')->sum('total');
        $latestTransactions = Transaction::with('user')->latest()->take(5)->get();
        $categories       = Category::all();
        $products         = Product::with('category')->latest()->paginate(10);

        return view('admin.dashboard', compact(
            'totalProducts','totalCustomers','totalTransactions',
            'totalRevenue','latestTransactions','categories','products'
        ));
    }

    /* ─── Products ───────────────────────────────────────────── */
    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'publisher'   => 'required|string|max:255',
            'year'        => 'nullable|integer|min:1900|max:2099',
            'isbn'        => 'nullable|string|max:20',
            'pages'       => 'nullable|integer|min:1',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['slug'] = Str::slug($request->title) . '-' . Str::random(6);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        Product::create($data);
        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'publisher'   => 'required|string|max:255',
            'year'        => 'nullable|integer',
            'isbn'        => 'nullable|string|max:20',
            'pages'       => 'nullable|integer',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'   => 'boolean',
        ]);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }
        $data['is_active'] = $request->boolean('is_active', true);

        $product->update($data);
        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroyProduct(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil dihapus!');
    }

    /* ─── Customers ──────────────────────────────────────────── */
    public function customers()
    {
        $customers = User::where('role', 'pelanggan')->withCount('transactions')->latest()->paginate(15);
        return view('admin.customers', compact('customers'));
    }

    public function resetPassword(Request $request, User $user)
    {
        $request->validate(['password' => 'required|min:6|confirmed']);
        $user->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Password berhasil direset!');
    }

    public function destroyCustomer(User $user)
    {
        $user->delete();
        return back()->with('success', 'Data pelanggan berhasil dihapus.');
    }

    /* ─── Transactions ───────────────────────────────────────── */
    public function transactions()
    {
        $transactions = Transaction::with('user')->latest()->paginate(15);
        return view('admin.transactions', compact('transactions'));
    }

    public function showTransaction(Transaction $transaction)
    {
        $transaction->load('user', 'items.product');
        return view('admin.transaction-detail', compact('transaction'));
    }

    public function updateTransactionStatus(Request $request, Transaction $transaction)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,shipped,delivered,cancelled']);
        $transaction->update(['status' => $request->status]);
        return back()->with('success', 'Status transaksi diperbarui!');
    }

    public function destroyTransaction(Transaction $transaction)
    {
        $transaction->delete();
        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    public function printInvoice(Transaction $transaction)
    {
        $transaction->load('user', 'items.product');
        return view('invoice', compact('transaction'));
    }
}
