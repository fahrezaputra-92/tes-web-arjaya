@extends('layouts.app')
@section('title', 'Data Master Sales Orders')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Data Sales Orders</h1>
    <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700">&larr; Kembali ke Dashboard</a>
</div>

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
    <ul class="list-disc px-4">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif


<div class="bg-white shadow-md rounded-lg overflow-hidden">
    <div class="p-4 border-b flex justify-between items-center">
        <button onclick="toggleModal('modal-add-sales-order')" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow cursor-pointer">
            + Create Sales Order
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="p-4 border-b">No. Order</th>
                    <th class="p-4 border-b">Tanggal</th>
                    <th class="p-4 border-b">Customer</th>
                    <th class="p-4 border-b text-right">Total Amount</th>
                    <th class="p-4 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($salesOrders as $salesOrder)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 border-b font-bold">{{ $salesOrder->order_number }}</td>
                    <td class="p-4 border-b">{{ \Carbon\Carbon::parse($salesOrder->order_date)->format('d M Y') }}</td>
                    <td class="p-4 border-b">{{ $salesOrder->customer->name }}</td>
                    <td class="p-4 border-b text-right font-medium">Rp {{ number_format($salesOrder->total_amount, 0, ',', '.') }}</td>
                    <td class="p-4 border-b text-center space-x-2">
                        <button onclick="toggleModal('modal-view-{{ $salesOrder->id }}')" class="text-blue-500 hover:text-blue-700 font-bold cursor-pointer">Lihat</button>
                        <form action="{{ route('sales-orders.delete', $salesOrder->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pesanan ini dan kembalikan stok?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 font-bold cursor-pointer">Hapus</button>
                        </form>
                    </td>
                </tr>

                @empty
                <tr><td colspan="5" class="p-4 text-center text-gray-500">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t">{{ $salesOrders->links() }}</div>
</div>  


{{-- modal add so --}}
<div id="modal-add-sales-order" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-4xl shadow-lg rounded-md bg-white">
        <h3 class="text-xl font-bold mb-4 border-b pb-2">Buat Sales Order Baru</h3>
        
        <form action="{{ route('sales-orders.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>   
                    <label class="block text-sm font-bold mb-2">Pilih Customer *</label>
                    <select name="customer_id" class="w-full border rounded px-3 py-2" required>
                        <option value="">-- Pilih Customer --</option>
                        @foreach($customers as $itemCustomer)
                            <option value="{{ $itemCustomer->id }}">{{ $itemCustomer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold mb-2">Tanggal Order *</label>
                    <input type="date" name="order_date" value="{{ date('Y-m-d') }}" class="w-full border rounded px-3 py-2" required>
                </div>
            </div>

            <div class="mb-2 flex justify-between items-end">
                <h4 class="font-bold text-gray-700">Detail Produk</h4>
                <button type="button" onclick="tambahBaris()" class="bg-green-500 text-white px-3 py-1 rounded text-sm font-bold cursor-pointer">
                    + Tambah Produk
                </button>
            </div>

            <div class="bg-gray-50 p-4 rounded border mb-4">
                <table class="w-full text-left" id="tabel-pesanan">
                    <thead>
                        <tr class="text-sm text-gray-600">
                            <th class="pb-2 w-2/5">Produk</th>
                            <th class="pb-2 w-1/5">Harga</th>
                            <th class="pb-2 w-1/5">Qty</th>
                            <th class="pb-2 w-1/5">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="form-pesanan">
                        {{-- generate js --}}
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-right font-bold pt-4 pr-4">Grand Total:</td>
                            <td class="pt-4 font-bold text-blue-600 text-lg" id="grand-total-text">Rp 0</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="flex justify-end space-x-2 mt-6">
                <button type="button" onclick="toggleModal('modal-add-sales-order')" class="bg-gray-400 text-white px-4 py-2 rounded cursor-pointer">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-bold cursor-pointer">Simpan Pesanan</button>
            </div>
        </form>
    </div>
</div>

@foreach($salesOrders as $salesOrder)
<div id="modal-view-{{ $salesOrder->id }}" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 mx-auto p-5 border w-11/12 max-w-3xl shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4 border-b pb-3">
            <h3 class="text-xl font-bold text-gray-800">Detail Nota: {{ $salesOrder->order_number }}</h3>
            <button onclick="toggleModal('modal-view-{{ $salesOrder->id }}')" class="text-gray-500 hover:text-red-500 font-bold text-2xl">&times;</button>
        </div>
        
        <div class="grid grid-cols-2 gap-4 mb-6 bg-gray-50 p-4 rounded border">
            <div>
                <p class="text-sm text-gray-500">Nama Customer</p>
                <p class="font-bold text-gray-800">{{ $salesOrder->customer->name ?? 'Customer Terhapus' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Tanggal Order</p>
                <p class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($salesOrder->order_date)->translatedFormat('d F Y') }}</p>
            </div>
        </div>

        <h4 class="font-bold mb-2 text-gray-700">Item Produk</h4>
        <div class="overflow-x-auto">
            <table class="w-full text-left border">
                <thead class="bg-gray-100">
                    <tr class="text-sm text-gray-600">
                        <th class="p-2 border w-1/2">Nama Produk</th>
                        <th class="p-2 border text-right">Harga</th>
                        <th class="p-2 border text-center">Qty</th>
                        <th class="p-2 border text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($salesOrder->items as $item)
                    <tr class="hover:bg-gray-50 text-sm">
                        <td class="p-2 border">{{ $item->product->name ?? 'Produk Terhapus' }}</td>
                        <td class="p-2 border text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="p-2 border text-center">{{ $item->quantity }}</td>
                        <td class="p-2 border text-right font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-gray-50">
                        <td colspan="3" class="p-2 border text-right font-bold text-gray-700">GRAND TOTAL:</td>
                        <td class="p-2 border text-right font-bold text-green-600 text-lg">Rp {{ number_format($salesOrder->total_amount, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="flex justify-end mt-6 border-t pt-4">
            <button type="button" onclick="toggleModal('modal-view-{{ $salesOrder->id }}')" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded shadow transition cursor-pointer">Tutup</button>
        </div>
    </div>
</div>
@endforeach


<script>
    const productsData = @json($products);

    function toggleModal(modalID) {
        document.getElementById(modalID).classList.toggle('hidden');
        if(!document.getElementById(modalID).classList.contains('hidden')) {
            if(document.getElementById('form-pesanan') && document.getElementById('form-pesanan').children.length === 0) {
                tambahBaris();
            }
        }
    }

    // tambah baris 
    function tambahBaris() {
        const tbody = document.getElementById('form-pesanan');
        const rowId = Date.now();
        
        let productOptions = '<option value="">-- Pilih --</option>';
        productsData.forEach(p => {
            productOptions += `<option value="${p.id}" data-price="${p.price}">[Stok: ${p.stock}] ${p.name}</option>`;
        });

        const tr = document.createElement('tr');
        tr.id = `row-${rowId}`;
        tr.innerHTML = `
            <td class="py-2 pr-2">
                <select name="product_id[]" class="w-full border rounded px-2 py-1 product-select" onchange="updateRow(${rowId})" required>
                    ${productOptions}
                </select>
            </td>
            <td class="py-2 pr-2">
                <input type="number" id="price-${rowId}" class="w-full border rounded px-2 py-1 bg-gray-100" readonly>
            </td>
            <td class="py-2 pr-2">
                <input type="number" name="quantity[]" id="qty-${rowId}" min="1" value="1" class="w-full border rounded px-2 py-1" oninput="updateRow(${rowId})" required>
            </td>
            <td class="py-2 pr-2">
                <input type="number" id="subtotal-${rowId}" class="w-full border rounded px-2 py-1 bg-gray-100" readonly>
            </td>
            <td class="py-2 text-center">
                <button type="button" onclick="hapusBaris(${rowId})" class="text-red-500 font-bold">X</button>
            </td>
        `;
        tbody.appendChild(tr);
    }

    function hapusBaris(rowId) {
        document.getElementById(`row-${rowId}`).remove();
        calculateGrandTotal();
    }

    function updateRow(rowId) {
        const row = document.getElementById(`row-${rowId}`);
        const select = row.querySelector('.product-select');
        const selectedOption = select.options[select.selectedIndex];
        
        const price = selectedOption.getAttribute('data-price') || 0;
        const qty = document.getElementById(`qty-${rowId}`).value || 0;
        
        // input harga
        document.getElementById(`price-${rowId}`).value = price;
        // subtotal
        const subtotal = parseInt(price) * parseInt(qty);
        document.getElementById(`subtotal-${rowId}`).value = subtotal;

        calculateGrandTotal();
    }

    // hitung total orderan
    function calculateGrandTotal() {
        let total = 0;
        const subtotals = document.querySelectorAll('[id^="subtotal-"]');
        subtotals.forEach(input => {
            total += parseInt(input.value || 0);
        });
        
        // rupiah
        document.getElementById('grand-total-text').innerText = 'Rp ' + total.toLocaleString('id-ID');
    }
</script>
@endsection