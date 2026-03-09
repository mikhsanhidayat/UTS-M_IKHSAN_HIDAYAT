<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $customers = Customer::query()
            ->when($search, function ($query) use ($search) {
                $query->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('customer_code', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('customers.index', compact('customers', 'search'));
    }
    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_code' => 'required|unique:customers',
            'customer_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'province' => 'required',
            'postal_code' => 'required',
            'status' => 'required|in:0,1'
        ],
        [
            
    'customer_code.required' => 'Kode pelanggan harus diisi.',
    'customer_code.unique'   => 'Kode pelanggan sudah terdaftar, gunakan kode lain.',
    'customer_name.required' => 'Nama pelanggan wajib diisi.',
    'email.required'         => 'Alamat email wajib diisi.',
    'email.email'            => 'Format alamat email tidak valid.',
    'phone.required'         => 'Nomor telepon wajib diisi.',
    'address.required'       => 'Alamat wajib diisi.',
    'city.required'          => 'Kota wajib diisi.',
    'province.required'      => 'Provinsi wajib diisi.',
    'postal_code.required'   => 'Kode pos wajib diisi.',
    'status.required'        => 'Status wajib dipilih.',
    'status.in'              => 'Status harus bernilai 1 (Aktif) atau 0 (Non Aktif).',
]
        
        );

        Customer::create($request->all());

        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'customer_code' => 'required|unique:customers,customer_code,' . $id,
            'customer_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'province' => 'required',
            'postal_code' => 'required',
            'status' => 'required|in:0,1'
        ],[
    'customer_code.required' => 'Kode pelanggan harus diisi.',
    'customer_code.unique'   => 'Kode pelanggan sudah terdaftar, gunakan kode lain.',
    'customer_name.required' => 'Nama pelanggan wajib diisi.',
    'email.required'         => 'Alamat email wajib diisi.',
    'email.email'            => 'Format alamat email tidak valid.',
    'phone.required'         => 'Nomor telepon wajib diisi.',
    'address.required'       => 'Alamat wajib diisi.',
    'city.required'          => 'Kota wajib diisi.',
    'province.required'      => 'Provinsi wajib diisi.',
    'postal_code.required'   => 'Kode pos wajib diisi.',
    'status.required'        => 'Status wajib dipilih.',
    'status.in'              => 'Status harus bernilai 1 (Aktif) atau 0 (Non Aktif).',  
    
        ]
        );

        $customer = Customer::findOrFail($id);
        $customer->update($request->all());

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }   

}
