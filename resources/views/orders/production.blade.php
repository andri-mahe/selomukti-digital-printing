@extends('layouts.app')

@section('title', 'Pemantauan Produksi')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold tracking-tight text-slate-900">Papan Produksi (Kanban)</h2>
        <a href="{{ route('orders.index') }}" class="text-sm text-teal-600 font-medium">← Kembali ke Daftar</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @foreach(['pending' => 'Menunggu', 'design' => 'Desain', 'printing' => 'Cetak', 'finishing' => 'Finishing'] as $status => $label)
            <div class="bg-slate-100 p-4 rounded-xl">
                <h3 class="font-bold text-slate-700 mb-4 uppercase text-xs tracking-wider">{{ $label }} ({{ $orders->where('status', $status)->count() }})</h3>
                <div class="space-y-3">
                    @foreach($orders->where('status', $status) as $order)
                        <div class="bg-white p-4 rounded-lg shadow-sm border border-slate-200 space-y-2 cursor-pointer hover:border-teal-500 transition" onclick="openDetailModal({{ $order->id }})">
                            <div class="flex justify-between items-start">
                                <span class="font-bold text-sm text-slate-900">{{ $order->order_number }}</span>
                                <span class="text-[10px] font-bold {{ $order->deadline->isPast() ? 'text-rose-600' : 'text-slate-500' }}">
                                    {{ $order->deadline->format('d/m') }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 font-medium truncate">{{ $order->customer->name }}</p>
                            <p class="text-[10px] text-slate-500">{{ $order->product_type }} ({{ $order->quantity }} pcs)</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Modal Detail (Reused from index) -->
<div id="orderModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-xl p-6 space-y-6">
        <div class="flex items-center justify-between border-b pb-4">
            <h3 class="text-lg font-bold text-slate-900" id="modalOrderNumber">Detail Pesanan</h3>
            <button onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-600 text-xl font-bold">×</button>
        </div>
        <div id="modalContent" class="space-y-4 text-sm">
            <p class="text-slate-500 text-center py-4">Memuat data...</p>
        </div>
    </div>
</div>

<script>
    const ordersData = @json($orders->values());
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
                <div><p class="text-xs text-slate-500">Nama Pelanggan</p><p class="font-semibold text-slate-900">${order.customer.name}</p></div>
                <div><p class="text-xs text-slate-500">Deadline</p><p class="font-semibold text-slate-900">${new Date(order.deadline).toLocaleDateString('id-ID')}</p></div>
            </div>
            <form action="/orders/${order.id}/status" method="POST" class="border-t pt-4 space-y-3">
                @csrf @method('PATCH')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <select name="status" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg">
                        <option value="pending" ${order.status=='pending'?'selected':''}>Menunggu</option>
                        <option value="design" ${order.status=='design'?'selected':''}>Desain</option>
                        <option value="printing" ${order.status=='printing'?'selected':''}>Cetak</option>
                        <option value="finishing" ${order.status=='finishing'?'selected':''}>Finishing</option>
                        <option value="completed" ${order.status=='completed'?'selected':''}>Selesai</option>
                    </select>
                    <input type="text" name="operator_name" required placeholder="Nama Operator" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg">
                </div>
                <input type="text" name="description" placeholder="Keterangan" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg">
                <button type="submit" class="w-full px-4 py-2 bg-[#009688] hover:bg-teal-700 text-white text-xs font-semibold rounded-lg shadow transition">Simpan Progress</button>
            </form>
        `;
        document.getElementById('orderModal').classList.remove('hidden');
    }
    function closeDetailModal() { document.getElementById('orderModal').classList.add('hidden'); }
</script>
@endsection
