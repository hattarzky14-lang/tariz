<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->where('stock', '>', 0)->get();
        $cart = session()->get('cart', []);
        $totalPrice = 0;

        foreach ($cart as $item) {
            $totalPrice += $item['price'] * $item['qty'];
        }

        return view('pos.index', compact('products', 'cart', 'totalPrice'));
    }

    public function addToCart(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty']++;
        } else {
            $cart[$product->id] = [
                "name" => $product->name,
                "qty" => 1,
                "price" => $product->price,
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produk ditambah ke keranjang');
    }

    public function updateCart(Request $request, Product $product)
    {
        $request->validate(['qty' => 'required|numeric|min:1']);
        $cart = session()->get('cart');

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] = $request->qty;
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Keranjang diupdate');
    }

    public function removeFromCart(Product $product)
    {
        $cart = session()->get('cart');

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang');
    }

    // FUNGSI CHECKOUT DARI GAMBAR LU
    public function checkout(Request $request)
    {
        $request->validate([
            'paid' => 'required|numeric|min:0'
        ]);

        $cart = session()->get('cart', []);
        if (!$cart) {
            return redirect()->back()->with('error', 'Keranjang kosong');
        }

        // Keamanan Database (Batal jika terjadi error)
        DB::beginTransaction();
        try {
            $total = 0;
            foreach($cart as $item) {
                $total += $item['price'] * $item['qty'];
            }

            if ($request->paid < $total) {
                return redirect()->back()->with('error', 'Uang bayar kurang');
            }

            // 1. Simpan tabel Induk Transaksi
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'invoice_number' => 'INV-' . strtoupper(Str::random(10)),
                'total_price' => $total,
                'paid' => $request->paid,
                'change' => $request->paid - $total,
                'date' => now()->toDateString(),
            ]);

            // 2. Simpan setiap item di keranjang ke Detail Transaksi
            foreach($cart as $id => $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $id,
                    'qty' => $item['qty'],
                    'subtotal' => $item['price'] * $item['qty'],
                ]);

                // 3. Kurangi stok barang aslinya!
                $product = Product::find($id);
                $product->decrement('stock', $item['qty']);
            }

            DB::commit(); // Berhasil simpan
            session()->forget('cart'); // Bersihkan keranjang

            return redirect()->route('pos.struk', $transaction->id)->with('success', 'Transaksi berhasil');
        } catch (\Exception $e) {
            DB::rollBack(); // Batalkan jika gagal
            return redirect()->back()->with('error', 'Transaksi gagal: ' . $e->getMessage());
        }
    }

    public function struk(Transaction $transaction)
    {
        $transaction->load('details.product', 'user');
        return view('pos.struk', compact('transaction'));
    }
}