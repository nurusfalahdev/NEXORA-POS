<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Laravel\Mcp\Response;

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
        ], 201);
    }

    public function update(Request $req, $id)
    {
        $validated = $req->validate([
            'nama' => 'required',
            'customer_id' => 'required',
            'alamat' => 'required',
            'no_tlp' => 'required'
        ]);
        $customer = Customer::findOrFail($id);
        $customer->update($validated);
        return response()->json([
            'success' => true,
            'message' => 'data customer berhasil di ubah',
            'data' => $customer
        ], 200);
    }

    public function destroy(String $id)
    {
        $customer = Customer::findOrFail($id);

        $customer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Customer berhasil dihapus'
        ], 200);
    }
}
