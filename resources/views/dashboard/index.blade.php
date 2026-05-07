@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md mb-10">
    <h1 class="text-2xl font-bold mb-4">Dashboard</h1>
    <p>Selamat datang di sistem manajemen pesanan. Silakan gunakan menu untuk mengelola data.</p>
</div>


<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <a href="{{ route('customers.index')}} " class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:bg-blue-50 transition duration-200 group">
          <div class="flex items-center">
            <div class="p-3 bg-blue-100 text-blue-600 rounded-full group-hover:bg-blue-200">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div class="ml-4">
                <h2 class="text-xl font-bold text-gray-800">Customers</h2>
                <p class="text-sm text-gray-500">Kelola master pelanggan</p>
            </div>
        </div>
    </a>  

    <a href="{{route('products.index')}}" class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:bg-green-50 transition duration-200 group">
          <div class="flex items-center">
            <div class="p-3 bg-green-100 text-green-600 rounded-full group-hover:bg-green-200">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div class="ml-4">
                <h2 class="text-xl font-bold text-gray-800">Products</h2>
                <p class="text-sm text-gray-500">Kelola master produk</p>
            </div>
        </div>
    </a>  

    <a href="{{ route('sales-orders.index')}}" class="bg-white rounded-lg shadow-md p-6 border-l-4 border-amber-500 hover:bg-amber-50 transition duration-200 group">
          <div class="flex items-center">
            <div class="p-3 bg-amber-100 text-amber-600 rounded-full group-hover:bg-amber-200">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div class="ml-4">
                <h2 class="text-xl font-bold text-gray-800">Sales Orders</h2>
                <p class="text-sm text-gray-500">Kelola master sales order</p>
            </div>
        </div>
    </a>
    


</div>
@endsection