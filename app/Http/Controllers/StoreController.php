<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\StoreProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StoreController extends Controller
{
    private function storeView(string $name, array $data = [])
    {
        return view($name, $data + [
            'profile' => StoreProfile::settings(),
        ]);
    }

    // HALAMAN BERANDA
    public function home()
    {
        $featured = Product::with('category')
            ->where('status', 'active')
            ->latest()
            ->take(3)
            ->get();

        return $this->storeView(
            'store.home',
            compact('featured')
        );
    }

    // HALAMAN KATALOG PRODUK
    public function catalog(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'category' => 'nullable|integer|exists:categories,id',
            'price' => 'nullable|in:low,mid,high',
            'sort' => 'nullable|in:new,asc,desc',
        ]);

        $query = Product::with('category')
            ->where('status', 'active');

        if (!empty($filters['q'])) {
            $query->where(
                'name',
                'like',
                '%' . $filters['q'] . '%'
            );
        }

        if (!empty($filters['category'])) {
            $query->where(
                'category_id',
                $filters['category']
            );
        }

        match ($filters['price'] ?? '') {
            'low' => $query->where('price', '<', 30000),
            'mid' => $query->whereBetween(
                'price', [30000, 50000]
            ),
            'high' => $query->where('price', '>', 50000),
            default => null,
        };

        match ($filters['sort'] ?? '') {
            'asc' => $query->orderBy('price'),
            'desc' => $query->orderByDesc('price'),
            default => $query->latest(),
        };

        $products = $query
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return $this->storeView(
            'store.catalog',
            compact('products', 'categories')
        );
    }

    // DETAIL PRODUK
    public function show(Product $product)
    {
        abort_unless($product->status === 'active', 404);

        $product->load('category');

        $related = Product::with('category')
            ->where('status', 'active')
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(3)
            ->get();

        return $this->storeView(
            'store.product',
            compact('product', 'related')
        );
    }

    // TENTANG USAHA
    public function about()
    {
        return $this->storeView('store.about');
    }

    // KONTAK USAHA
    public function contact()
    {
        return $this->storeView('store.contact');
    }

    // MENGAMBIL DATA KERANJANG
    private function cartRows(Request $request): array
    {
        $cart = $request->session()
            ->get('bawangku.cart', []);

        $products = Product::with('category')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $rows = [];

        foreach ($cart as $id => $quantity) {
            $product = $products->get($id);

            if (!$product || $product->status !== 'active') {
                continue;
            }

            $rows[] = [
                'product' => $product,
                'quantity' => (int) $quantity,
                'subtotal' =>
                    (int) round((float) $product->price * 100)
                    * (int) $quantity / 100,
                'valid' => (int) $quantity <= $product->stock,
            ];
        }

        return $rows;
    }

    // HALAMAN KERANJANG
    public function cart(Request $request)
    {
        $rows = $this->cartRows($request);

        $cart = $request->session()
            ->get('bawangku.cart', []);

        $kept = [];

        foreach ($rows as $row) {
            $kept[$row['product']->id] = $row['quantity'];
        }

        if (count($cart) !== count($kept)) {
            $request->session()
                ->put('bawangku.cart', $kept);

            $request->session()->flash(
                'success',
                'Produk yang tidak lagi tersedia telah dikeluarkan dari keranjang.'
            );
        }

        $total = array_sum(array_column($rows, 'subtotal'));

        return $this->storeView(
            'store.cart',
            compact('rows', 'total')
        );
    }

    // TAMBAH PRODUK KE KERANJANG
    public function add(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1|max:999',
        ]);

        $cart = $request->session()
            ->get('bawangku.cart', []);

        $quantity = ($cart[$product->id] ?? 0)
            + $data['quantity'];

        if (
            $product->status !== 'active'
            || $quantity > $product->stock
            || $quantity > 999
        ) {
            return back()->withErrors([
                'cart' => 'Jumlah melebihi stok yang tersedia.',
            ]);
        }

        $cart[$product->id] = $quantity;

        $request->session()->put('bawangku.cart', $cart);

        return back()->with(
            'success',
            'Produk ditambahkan ke keranjang.'
        );
    }

    // UPDATE JUMLAH PRODUK
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1|max:999',
        ]);

        $cart = $request->session()
            ->get('bawangku.cart', []);

        if (
            !isset($cart[$product->id])
            || $product->status !== 'active'
            || $data['quantity'] > $product->stock
        ) {
            return back()->withErrors([
                'cart' => 'Jumlah tidak tersedia.',
            ]);
        }

        $cart[$product->id] = $data['quantity'];

        $request->session()->put('bawangku.cart', $cart);

        return back();
    }

    // HAPUS PRODUK DARI KERANJANG
    public function remove(Request $request, Product $product)
    {
        $cart = $request->session()
            ->get('bawangku.cart', []);

        unset($cart[$product->id]);

        $request->session()->put('bawangku.cart', $cart);

        return back();
    }

    // HALAMAN CHECKOUT
    public function checkout(Request $request)
    {
        $rows = $this->cartRows($request);

        $cart = $request->session()
            ->get('bawangku.cart', []);

        if (
            !$rows
            || count($rows) !== count($cart)
            || in_array(false, array_column($rows, 'valid'), true)
        ) {
            return redirect()
                ->route('store.cart')
                ->withErrors([
                    'cart' => 'Periksa kembali ketersediaan keranjang.',
                ]);
        }

        $total = array_sum(array_column($rows, 'subtotal'));

        return $this->storeView(
            'store.checkout',
            compact('rows', 'total')
        );
    }

    // MENYIMPAN PESANAN
    public function place(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:150',
            'phone' => 'required|string|regex:/^\+?[0-9\s-]{8,20}$/',
            'shipping_method' => 'required|in:courier,pickup',
            'address' => 'required_if:shipping_method,courier|nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
        ]);

        $cart = $request->session()
            ->get('bawangku.cart', []);

        if (!$cart) {
            return redirect()->route('store.cart');
        }

        ksort($cart);

        $order = DB::transaction(function () use ($data, $cart) {

            $order = new Order();

            $order->forceFill([
                'order_number' =>
                    'BE-' . now()->format('Ymd')
                    . '-' . strtoupper(Str::random(10)),

                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],

                'address' =>
                    $data['shipping_method'] === 'pickup'
                        ? (($data['address'] ?? null) ?: 'Ambil di tempat')
                        : $data['address'],

                'shipping_method' => $data['shipping_method'],
                'shipping_cost' => 0,
                'total_price' => 0,
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,

                'shipping_confirmed_at' =>
                    $data['shipping_method'] === 'pickup'
                        ? now()
                        : null,

            ])->save();

            $cents = 0;

            foreach ($cart as $id => $quantity) {

                $quantity = (int) $quantity;

                $product = Product::query()
                    ->lockForUpdate()
                    ->find($id);

                if (
                    !$product
                    || $quantity < 1
                    || $quantity > 999
                    || $product->status !== 'active'
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'Produk tidak tersedia.',
                    ]);
                }

                // MENGURANGI STOK OTOMATIS
                $changed = Product::whereKey($id)
                    ->where('status', 'active')
                    ->where('stock', '>=', $quantity)
                    ->decrement('stock', $quantity);

                if (!$changed) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok berubah. Periksa keranjang kembali.',
                    ]);
                }

                $line = (int) round(
                    (float) $product->price * 100
                ) * $quantity;

                // SIMPAN DETAIL PESANAN
                $order->orderDetails()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'subtotal' => $line / 100,
                ]);

                $cents += $line;
            }

            $order->forceFill([
                'total_price' => $cents / 100,
            ])->save();

            return $order;
        });

        $request->session()->forget('bawangku.cart');

        $ids = $request->session()
            ->get('bawangku.orders', []);

        $ids[] = $order->id;

        $request->session()->put(
            'bawangku.orders',
            array_values(array_unique($ids))
        );

        return redirect()->route('store.receipt', $order);
    }

    // VALIDASI AKSES PESANAN
    private function authorizeOrder(Request $request, Order $order): void
    {
        abort_unless(
            in_array(
                $order->id,
                $request->session()->get('bawangku.orders', []),
                true
            ),
            404
        );
    }

    // HALAMAN TAGIHAN PESANAN
    public function receipt(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);

        $order->load(
            'orderDetails.product',
            'payment'
        );

        return $this->storeView(
            'store.receipt',
            compact('order')
        );
    }

    // UPLOAD BUKTI PEMBAYARAN
    public function proof(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);

        $profile = StoreProfile::settings();

        abort_unless(
            filled($profile['bank'])
            && filled($profile['account_name'])
            && filled($profile['account_number']),
            422
        );

        $request->validate([
            'proof_image' =>
                'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $path = $request->file('proof_image')
            ->store('bawangku-proofs', 'local');

        if (!$path) {
            throw ValidationException::withMessages([
                'proof_image' => 'Gagal menyimpan bukti.',
            ]);
        }

        try {

            $oldPath = DB::transaction(
                function () use ($order, $path) {

                    $fresh = Order::query()
                        ->lockForUpdate()
                        ->findOrFail($order->id);

                    $payment = Payment::query()
                        ->where('order_id', $fresh->id)
                        ->first();

                    if (
                        !$fresh->shipping_confirmed_at
                        || $fresh->status !== 'pending'
                        || ($payment && $payment->status !== 'rejected')
                    ) {
                        throw ValidationException::withMessages([
                            'proof_image' =>
                                'Pesanan belum dapat menerima bukti pembayaran.',
                        ]);
                    }

                    $old = $payment?->proof_image;

                    $payment ??= new Payment();

                    $payment->forceFill([
                        'order_id' => $fresh->id,
                        'payment_method' => 'Transfer bank',
                        'amount' => $fresh->total_price,
                        'proof_image' => $path,
                        'status' => 'pending',
                        'paid_at' => now(),
                        'rejection_reason' => null,
                    ])->save();

                    return $old;
                }
            );

        } catch (\Throwable $e) {

            Storage::disk('local')->delete($path);

            throw $e;
        }

        if (
            $oldPath
            && str_starts_with($oldPath, 'bawangku-proofs/')
        ) {
            Storage::disk('local')->delete($oldPath);
        }

        return back()->with(
            'success',
            'Bukti diterima. Menunggu pemeriksaan admin.'
        );
    }
}