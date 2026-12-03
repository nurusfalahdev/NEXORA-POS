<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customer = Customer::all();
        return response()->json([
            'success' => true,
            'message' => 'data customer berhasil di dapatkan',
            'data' => $customer
        ], 200);
    }

    public function store(Request $req)
    {
        $validated = $req->validate([
            'nama' => 'required',
            'customer_id' => 'required',
            'alamat' => 'required',
            'no_tlp' => 'required'
        ]);

        $customeradd = Customer::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'data customer berhasil di add',
            'data' => $customeradd
        ]);
    }
}
