@extends('layouts.app')

@section('title', 'Tambah Pesanan Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center space-x-3">
        <a href="{{ route('orders.index') }}" class="text-slate-400 hover:text-slate-600">← Kembali</a>
        <h2 class="text-2xl font-bold tracking-tight text-slate-900">Tambah Pesanan Baru</h2>
    </div>

    <form action="{{ route('orders.store') }}" method="POST" class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Pelanggan</label>
                <select name="customer_id" id="customer_id" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-teal-500">
                    <option value="">-- Pilih Pelanggan Terdaftar --</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone }})</option>
                    @endforeach
                </select>
                <div id="newCustomerFields" class="mt-4 p-4 bg-slate-50 border border-slate-200 rounded-lg hidden space-y-3">
                    <p class="text-xs font-bold text-slate-500 uppercase">Data Pelanggan Baru</p>
                    <input type="text" name="customer_name" placeholder="Nama Pelanggan" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
                    <input type="text" name="customer_phone" placeholder="No. WhatsApp" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
                    <textarea name="customer_address" placeholder="Alamat Lengkap" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm"></textarea>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Jenis Produk / Layanan</label>
                <input type="text" name="product_type" required placeholder="Cth: Banner 3x2" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Jumlah</label>
                <input type="number" name="quantity" required min="1" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Total Harga (Rp)</label>
                <input type="number" name="total_price" required min="0" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Status Pembayaran</label>
                <select name="payment_status" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
                    <option value="unpaid">Belum Bayar</option>
                    <option value="down_payment">DP (Panjar)</option>
                    <option value="paid">Lunas</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Deadline Selesai</label>
                <input type="date" name="deadline" required class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Catatan Khusus</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm"></textarea>
            </div>
        </div>

        <div class="pt-4 border-t flex justify-end">
            <button type="submit" class="px-6 py-2.5 bg-[#009688] hover:bg-teal-700 text-white rounded-lg font-semibold shadow-sm transition">Simpan Pesanan</button>
        </div>
    </form>
</div>

<script>
    document.getElementById('customer_id').addEventListener('change', function() {
        const fields = document.getElementById('newCustomerFields');
        if (this.value === '') {
            fields.classList.remove('hidden');
        } else {
            fields.classList.add('hidden');
        }
    });
</script>
@endsection
