<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'nullable|string|max:20',    
            'company' => 'nullable|string|max:255',
        ]);

        Customer::create($validated);

        return redirect('/customers')
            ->with('success', 'Customer added successfully!');
    }
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
        ]);

        $customer->update($validated);

        return redirect('/customers')
            ->with('success', 'Customer updated successfully!');
    }
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect('/customers')
            ->with('success', 'Customer deleted successfully!');
    }
}