@extends('layouts.app')

@section('title', 'Daftar Pesanan & Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Page Header & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard & Daftar Pesanan</h2>
            <p class="text-sm text-slate-600">Kelola dan pantau seluruh pesanan cetak digital Selomukti dengan mudah.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('orders.production') }}" class="inline-flex items-center justify-center px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 shadow-sm transition">
                ⚡ Buka Kanban Produksi
            </a>
            <a href="{{ route('orders.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-[#009688] hover:bg-teal-700 text-white rounded-lg text-sm font-semibold shadow-sm transition">
                + Tambah Pesanan Baru
            </a>
        </div>
    </div>

    <!-- Stat KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Pesanan</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-medium text-amber-600 uppercase tracking-wider">Menunggu</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Desain</p>
            <p class="mt-2 text-2xl font-bold text-blue-600">{{ $stats['design'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-medium text-indigo-600 uppercase tracking-wider">Cetak</p>
            <p class="mt-2 text-2xl font-bold text-indigo-600">{{ $stats['printing'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-medium text-purple-600 uppercase tracking-wider">Finishing</p>
            <p class="mt-2 text-2xl font-bold text-purple-600">{{ $stats['finishing'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-medium text-emerald-600 uppercase tracking-wider">Selesai</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">{{ $stats['completed'] }}</p>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 flex flex-col md:flex-row items-center justify-between gap-4">
        <form action="{{ route('orders.index') }}" method="GET" class="w-full flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari No. Pesanan atau Nama Pelanggan..." class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
            </div>
            <div>
                <select name="status" class="w-full sm:w-48 px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="design" {{ $status == 'design' ? 'selected' : '' }}>Desain</option>
                    <option value="printing" {{ $status == 'printing' ? 'selected' : '' }}>Cetak</option>
                    <option value="finishing" {{ $status == 'finishing' ? 'selected' : '' }}>Finishing</option>
                    <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="flex space-x-2">
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-sm font-medium transition">Filter</button>
                @if($search || $status)
                    <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg text-sm font-medium transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-slate-700 uppercase text-xs font-semibold tracking-wider">
                    <tr>
                        <th class="px-6 py-3">No. Pesanan</th>
                        <th class="px-6 py-3">Pelanggan</th>
                        <th class="px-6 py-3">Jenis Produk</th>
                        <th class="px-6 py-3">Jumlah</th>
                        <th class="px-6 py-3">Total Harga</th>
                        <th class="px-6 py-3">Pembayaran</th>
                        <th class="px-6 py-3">Status Produksi</th>
                        <th class="px-6 py-3">Deadline</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $order->order_number }}</td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-900">{{ $order->customer->name }}</div>
                                <div class="text-xs text-slate-500">{{ $order->customer->phone }}</div>
                            </td>
                            <td class="px-6 py-4 text-slate-700">{{ $order->product_type }}</td>
                            <td class="px-6 py-4 text-slate-700 font-medium">{{ $order->quantity }} pcs</td>
                            <td class="px-6 py-4 font-semibold text-slate-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @if($order->payment_status == 'paid')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Lunas</span>
                                @elseif($order->payment_status == 'down_payment')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">DP (Panjar)</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-800">Belum Bayar</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-amber-100 text-amber-800',
                                        'design' => 'bg-blue-100 text-blue-800',
                                        'printing' => 'bg-indigo-100 text-indigo-800',
                                        'finishing' => 'bg-purple-100 text-purple-800',
                                        'completed' => 'bg-emerald-100 text-emerald-800',
                                        'cancelled' => 'bg-slate-100 text-slate-800',
                                    ];
                                    $statusLabels = [
                                        'pending' => 'Menunggu',
                                        'design' => 'Desain',
                                        'printing' => 'Cetak',
                                        'finishing' => 'Finishing',
                                        'completed' => 'Selesai',
                                        'cancelled' => 'Dibatalkan',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusColors[$order->status] ?? 'bg-slate-100 text-slate-800' }}">
                                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600">
                                {{ $order->deadline->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button onclick="openDetailModal({{ $order->id }})" class="text-teal-600 hover:text-teal-900 font-semibold text-xs bg-teal-50 hover:bg-teal-100 px-3 py-1.5 rounded-lg transition">Detail & Riwayat</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-slate-500">
                                Belum ada pesanan yang ditemukan. <a href="{{ route('orders.create') }}" class="text-teal-600 font-medium underline">Tambah pesanan baru</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 bg-slate-50 border-t border-slate-200">
            {{ $orders->withQueryString()->links() }}
        </div>
    </div>
</div>

<!-- Modal Detail Pesanan -->
<div id="orderModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-xl p-6 space-y-6">
        <div class="flex items-center justify-between border-b pb-4">
            <h3 class="text-lg font-bold text-slate-900" id="modalOrderNumber">Detail Pesanan</h3>
            <button onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-600 text-xl font-bold">×</button>
        </div>

        <div id="modalContent" class="space-y-4 text-sm">
            <!-- Dynamically populated via JS -->
            <p class="text-slate-500 text-center py-4">Memuat data...</p>
        </div>

        <div class="border-t pt-4 flex justify-end">
            <button onclick="closeDetailModal()" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-lg text-sm font-medium">Tutup</button>
        </div>
    </div>
</div>

<script>
    const ordersData = @json($orders->items());

    function openDetailModal(orderId) {
        const order = ordersData.find(o => o.id === orderId);
        if (!order) return;

        document.getElementById('modalOrderNumber').innerText = `Detail Pesanan #${order.order_number}`;

        let logsHtml = order.production_logs.map(log => `
            <div class="border-l-2 border-teal-500 pl-3 py-1 space-y-0.5">
                <div class="flex items-center justify-between text-xs text-slate-500">
                    <span class="font-semibold text-slate-700">${log.operator_name}</span>
                    <span>${new Date(log.created_at).toLocaleString('id-ID')}</span>
                </div>
                <p class="text-xs uppercase font-bold text-teal-600">Tahap: ${log.stage}</p>
                <p class="text-slate-600 text-xs">${log.description || '-'}</p>
            </div>
        `).join('');

        document.getElementById('modalContent').innerHTML = `
            <div class="grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl">
                <div>
                    <p class="text-xs text-slate-500">Nama Pelanggan</p>
                    <p class="font-semibold text-slate-900">${order.customer.name}</p>
                    <p class="text-xs text-slate-600">${order.customer.phone}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Deadline</p>
                    <p class="font-semibold text-slate-900">${new Date(order.deadline).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'})}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Jenis Produk & Qty</p>
                    <p class="font-semibold text-slate-900">${order.product_type} (${order.quantity} pcs)</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Total & Pembayaran</p>
                    <p class="font-semibold text-slate-900">Rp ${Number(order.total_price).toLocaleString('id-ID')}</p>
                    <p class="text-xs font-semibold text-teal-600 uppercase">${order.payment_status}</p>
                </div>
            </div>

            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Catatan Pesanan:</p>
                <p class="bg-amber-50 border border-amber-200 text-amber-900 p-3 rounded-lg text-xs">${order.notes || 'Tidak ada catatan khusus.'}</p>
            </div>

            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase mb-2">Riwayat & Pemantauan Produksi:</p>
                <div class="space-y-3 bg-white border border-slate-200 p-4 rounded-xl max-h-48 overflow-y-auto">
                    ${logsHtml || '<p class="text-xs text-slate-500">Belum ada log produksi.</p>'}
                </div>
            </div>

            <form action="/orders/${order.id}/status" method="POST" class="border-t pt-4 space-y-3">
                @csrf
                @method('PATCH')
                <p class="text-xs font-semibold text-slate-700 uppercase">Update Status & Progress Produksi</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-slate-600 mb-1">Status Baru</label>
                        <select name="status" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg">
                            <option value="pending" ${order.status=='pending'?'selected':''}>Menunggu</option>
                            <option value="design" ${order.status=='design'?'selected':''}>Desain</option>
                            <option value="printing" ${order.status=='printing'?'selected':''}>Cetak</option>
                            <option value="finishing" ${order.status=='finishing'?'selected':''}>Finishing</option>
                            <option value="completed" ${order.status=='completed'?'selected':''}>Selesai</option>
                            <option value="cancelled" ${order.status=='cancelled'?'selected':''}>Dibatalkan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-600 mb-1">Nama Operator / Staf</label>
                        <input type="text" name="operator_name" required placeholder="Cth: Joko (Operator)" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-slate-600 mb-1">Keterangan Pengerjaan</label>
                    <input type="text" name="description" placeholder="Cth: Selesai cetak muka depan, lanjut laminasi" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg">
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 bg-[#009688] hover:bg-teal-700 text-white text-xs font-semibold rounded-lg shadow transition">Simpan Perubahan Status</button>
                </div>
            </form>
        `;

        document.getElementById('orderModal').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('orderModal').classList.add('hidden');
    }
</script>
@endsection
