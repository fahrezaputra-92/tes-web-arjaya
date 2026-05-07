@extends('layouts.app')
@section('title', 'Data Master Customers')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Data Customers</h1>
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
        <button onclick="toggleModal('modal-add')" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow cursor-pointer">
            + Tambah Customer
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="p-4 border-b">No</th>
                    <th class="p-4 border-b">Nama</th>
                    <th class="p-4 border-b">Email / Phone</th>
                    <th class="p-4 border-b">Alamat</th>
                    <th class="p-4 border-b">Status</th>
                    <th class="p-4 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $item)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 border-b font-medium text-gray-800 text-center">{{ $loop->iteration }}</td>
                    <td class="p-4 border-b font-medium text-gray-800">{{ $item->name }}</td>
                    <td class="p-4 border-b text-sm text-gray-600">
                        {{ $item->email ?? '-' }} <br>
                        {{ $item->phone ?? '-' }}
                    </td>
                    <td class="p-4 border-b text-sm text-gray-600">
                        {{ $item->address ?? '-' }}
                    </td>
                    <td class="p-4 border-b">
                        @if($item->is_active)
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold">Aktif</span>
                        @else
                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-bold">Nonaktif</span>
                        @endif
                    </td>
                    <td class="p-4 border-b text-center space-x-2">
                        <button onclick="toggleModal('modal-edit-{{ $item->id }}')" class="text-yellow-500 hover:text-yellow-700 font-bold cursor-pointer">Edit</button>
                        <button onclick="toggleModal('modal-delete-{{ $item->id }}')" class="text-red-500 hover:text-red-700 font-bold cursor-pointer">Hapus</button>
                    </td>
                </tr>

                <!-- Modal Edit -->
                <div id="modal-edit-{{ $item->id }}" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
                    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                        <h3 class="text-lg font-bold mb-4">Edit Customer</h3>
                        <form action="{{ route('customers.edit', $item->id) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="mb-4">
                                <label class="block text-sm font-bold mb-2">Nama *</label>
                                <input type="text" name="name" value="{{ $item->name }}" class="w-full border rounded px-3 py-2" required>
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-bold mb-2">Email *</label>
                                <input type="email" name="email" value="{{ $item->email }}" class="w-full border rounded px-3 py-2" required>
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-bold mb-2">Alamat</label>
                                <input type="text" name="address" value="{{ $item->address }}" class="w-full border rounded px-3 py-2">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-bold mb-2">Phone</label>
                                <input type="number" name="phone" value="{{ $item->phone }}" class="w-full border rounded px-3 py-2">
                            </div>
                            <div class="mb-4 flex items-center">
                                <input type="checkbox" name="is_active" id="active-{{ $item->id }}" value="1" {{ $item->is_active ? 'checked' : '' }} class="mr-2">
                                <label for="active-{{ $item->id }}" class="text-sm font-bold">Aktif</label>
                            </div>
                            <div class="flex justify-end space-x-2">
                                <button type="button" onclick="toggleModal('modal-edit-{{ $item->id }}')" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded cursor-pointer">Batal</button>
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded cursor-pointer">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Modal Delete -->
                <div id="modal-delete-{{ $item->id }}" class="fixed inset-0 bg-gray-400 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
                    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                        <h3 class="text-lg font-bold mb-4 text-red-600">Hapus Customer?</h3>
                        <p class="mb-4">Yakin ingin menghapus <b>{{ $item->name }}</b>?</p>
                        <form action="{{ route('customers.delete', $item->id) }}" method="POST" class="flex justify-end space-x-2">
                            @csrf @method('DELETE')
                            <button type="button" onclick="toggleModal('modal-delete-{{ $item->id }}')" class="bg-gray-400 text-white px-4 py-2 rounded cursor-pointer">Batal</button>
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-500">Belum ada data customer.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t">
        {{ $customers->links() }}
    </div>
</div>

<!-- Modal Add -->
<div id="modal-add" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <h3 class="text-lg font-bold mb-4 cursor-pointer">Tambah Customer</h3>
        <form action="{{ route('customers.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Nama *</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Email *</label>
                <input type="email" name="email" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Alamat</label>
                <input type="text" name="address" class="w-full border rounded px-3 py-2">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Phone</label>
                <input type="number" name="phone" class="w-full border rounded px-3 py-2">
            </div>
            <input type="hidden" name="is_active" value="1">
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="toggleModal('modal-add')" class="bg-gray-400 text-white px-4 py-2 rounded cursor-pointer">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded cursor-pointer">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleModal(modalID) {
        document.getElementById(modalID).classList.toggle('hidden');
    }
</script>
@endsection