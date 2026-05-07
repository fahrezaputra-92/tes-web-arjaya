<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CustomerController extends Controller
{
    public function index()
    {
        // ambil 10 customer terakhir
        $customers = Customer::latest()->paginate(10);

        return view('customers.index', compact('customers'));
    }

    public function store(Request $request)
    {
        // validasi
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'address' => 'nullable|string',
            'phone' => ['nullable', 'string', 'max:15', 'regex:/^[0-9]+$/'],
            'is_active' => 'boolean'
        ]);

        // masuk db
        Customer::create($request->all());
        Log::info('Customer berhasil ditambahkan! Customer: ' . $request->name);

        return redirect()->route('customers.index')->with('success', 'Customer berhasil ditambahkan! Name: ' . $request->name);
    }

    public function edit(Request $request, Customer $customer)
    {
        // validasi
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:15|regex:/^[0-9]+$/',
            'is_active' => 'boolean'
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        $customer->update($data);

        Log::info('Customer berhasil diupdate! Customer: ' . $request->name);

        return redirect()->route('customers.index')->with('success', 'Customer berhasil diupdate! Name: ' . $request->name);
    }

    public function delete(Customer $customer)
    {
        $customer->delete();

        Log::info('Customer berhasil dihapus! Customer: ' . $customer->name);

        return redirect()->route('customers.index')->with('success', 'Customer berhasil dihapus! Name: ' . $customer->name);
    }
}
