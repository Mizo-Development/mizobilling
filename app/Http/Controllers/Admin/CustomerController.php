<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::withCount(['services', 'invoices', 'orders'])->latest()->get();
        return view('admin.customers.index', compact('customers'));
    }

    public function edit(User $customer)
    {
        return view('admin.customers.form', compact('customer'));
    }

    public function update(Request $request, User $customer)
    {
        $data = $request->validate([
            'name' => 'required|max:150',
            'email' => 'required|email|unique:users,email,' . $customer->id,
            'phone' => 'nullable|max:30',
            'company' => 'nullable|max:150',
            'address' => 'nullable',
            'city' => 'nullable|max:100',
            'country' => 'nullable|max:100',
        ]);

        $data['is_admin'] = $request->has('is_admin');

        $customer->update($data);
        return redirect()->route('admin.customers.index')->with('success', 'Customer updated.');
    }

    public function destroy(User $customer)
    {
        if ($customer->is_admin && User::where('is_admin', true)->count() <= 1) {
            return back()->with('error', 'Cannot delete the last admin.');
        }
        if ($customer->services()->exists() || $customer->invoices()->exists()) {
            return back()->with('error', 'Cannot delete customer with services or invoices.');
        }
        $customer->delete();
        return redirect()->route('admin.customers.index')->with('success', 'Customer deleted.');
    }
}
