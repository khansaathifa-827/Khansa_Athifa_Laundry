<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class CartController extends Controller
{
    // Menampilkan isi keranjang
    public function index()
    {
        $cart = session()->get('cart', []);

        return view('visit.cart', compact('cart'));
    }

    // Menambahkan paket ke keranjang
    public function store(Request $request)
    {
        $request->validate([
            'id_paket' => 'required|exists:tb_paket,id_paket',
            'qty' => 'required|numeric|min:0.1',
        ]);

        $paket = Paket::findOrFail($request->id_paket);

        // Ambil keranjang dari session
        $cart = session()->get('cart', []);

        $id = $paket->id_paket;

        // Hitung jumlah yang sudah ada di keranjang
        $qtyLama = isset($cart[$id]) ? $cart[$id]['qty'] : 0;

        // Hitung total jumlah setelah penambahan
        $totalQty = $qtyLama + $request->qty;

        // Periksa stok paket
        if ($totalQty > $paket->stok) {
            return back()->with(
                'error',
                "Kuota {$paket->nama_paket} tidak mencukupi. Sisa kuota: {$paket->stok} Kg."
            );
        }

        // Jika paket sudah ada, tambahkan jumlahnya
        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $request->qty;
        } else {
            // Jika belum ada, masukkan sebagai item baru
            $cart[$id] = [
                'id_paket' => $paket->id_paket,
                'nama_paket' => $paket->nama_paket,
                'jenis_paket' => $paket->jenis_paket,
                'harga' => $paket->harga,
                'qty' => $request->qty,
            ];
        }

        // Simpan keranjang ke session
        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Paket berhasil ditambahkan ke keranjang.');
    }


    // Mengubah jumlah pesanan
    public function update(Request $request, $id)
    {
        $request->validate([
            'qty' => 'required|numeric|min:0.1',
        ]);

        $cart = session()->get('cart', []);

        // Pastikan paket tersedia di keranjang
        if (!isset($cart[$id])) {
            return redirect()->route('cart.index')
                ->with('error', 'Paket tidak ditemukan di keranjang.');
        }

        // Ambil data paket dari database
        $paket = Paket::findOrFail($id);

        // Periksa apakah jumlah pesanan melebihi stok
        if ($request->qty > $paket->stok) {
            return redirect()->route('cart.index')
                ->with(
                    'error',
                    "Kuota {$paket->nama_paket} tidak mencukupi. Maksimal pesanan {$paket->stok} Kg."
                );
        }

        // Perbarui jumlah pesanan
        $cart[$id]['qty'] = $request->qty;

        // Simpan perubahan ke session
        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Jumlah laundry berhasil diperbarui.');
    }


    // Menghapus paket dari keranjang
    public function destroy($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Paket berhasil dihapus dari keranjang.');
    }


    // Menampilkan halaman checkout
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $pelanggan = Pelanggan::with('member')
            ->findOrFail(session('id_pelanggan'));

        // Pastikan profil Member sudah lengkap
        if (!$pelanggan->id_member || !$pelanggan->member) {
            return redirect()->route('member.profile')
                ->with('error', 'Lengkapi profil Member terlebih dahulu.');
        }

        return view('visit.checkout', compact('cart', 'pelanggan'));
    }


    public function processCheckout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $pelanggan = Pelanggan::with('member')
            ->findOrFail(session('id_pelanggan'));

        if (!$pelanggan->id_member || !$pelanggan->member) {
            return redirect()->route('member.profile')
                ->with('error', 'Lengkapi profil Member terlebih dahulu.');
        }

        $kodeInvoice = 'INV-' . now()->format('YmdHis')
            . '-' . strtoupper(Str::random(4));

        try {
            DB::transaction(function () use ($cart, $pelanggan, $kodeInvoice) {

                foreach ($cart as $item) {

                    // Ambil data paket terbaru dan kunci selama transaksi
                    $paket = Paket::where('id_paket', $item['id_paket'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    // Periksa kecukupan stok
                    if ($paket->stok < $item['qty']) {
                        throw new \Exception(
                            "Stok paket {$paket->nama_paket} tidak mencukupi. Sisa stok: {$paket->stok} kg."
                        );
                    }

                    // Kurangi stok sesuai jumlah pesanan
                    $paket->decrement('stok', $item['qty']);

                    // Simpan transaksi
                    Transaksi::create([
                        'id_outlet' => $paket->id_outlet,
                        'kode_invoice' => $kodeInvoice,
                        'id_member' => $pelanggan->id_member,
                        'tgl_transaksi' => now(),
                        'batas_waktu' => now()->addDays(3),
                        'tgl_bayar' => null,
                        'biaya_tambahan' => 0,
                        'diskon' => 0,
                        'pajak' => 0,
                        'status_transaksi' => 'Baru',
                        'status_bayar' => 'Belum Dibayar',
                        'id_user' => null,
                        'id_paket' => $paket->id_paket,
                        'qty' => $item['qty'],
                        'keterangan' => 'Pesanan melalui website',
                    ]);
                }
            });

            // Kosongkan keranjang setelah checkout berhasil
            session()->forget('cart');

            return redirect()->route('home')
                ->with('success', 'Pesanan berhasil dibuat. Kode invoice: ' . $kodeInvoice);
        } catch (\Throwable $e) {
            return redirect()->route('cart.index')
                ->with('error', $e->getMessage());
        }
    }
}
