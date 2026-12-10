<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $customers = Customer::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('member_code', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view(
                    'admin.customers.partials.list',
                    compact('customers')
                )->render(),

                'pagination' => $customers->links()->toHtml(),
                'count' => $customers->total(),
            ]);
        }

        return view('admin.customers.index', compact('customers'));
    }

    public function show(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        if ($request->ajax()) {
            return response()->json([
                'html' => view(
                    'admin.customers.partials.detail',
                    compact('customer')
                )->render(),
            ]);
        }

        return view('admin.customers.show', compact('customer'));
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);

        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

     $validated = $request->validate([
    'nama' => [
        'required',
        'string',
        'max:255'
    ],

    'email' => [
        'required',
        'email',
        'max:255',
        Rule::unique('customers', 'email')
            ->ignore($customer->id_customer, 'id_customer'),
        Rule::unique('users', 'username')
            ->ignore($customer->id_user, 'id_user'),
    ],

    'tanggal_lahir' => [
        'nullable',
        'date'
    ],

    'status_member' => [
        'required',
        'in:aktif,nonaktif'
    ]
]);

    DB::transaction(function () use ($customer, $validated) {
    $customer->update($validated);

    if ($customer->user) {
        $customer->user->update([
            'username' => $validated['email']
        ]);
    }
});

        return redirect()
            ->route('admin.customers.show', $customer->id_customer)
            ->with('success', 'Data customer berhasil diperbarui');
    }

    public function updateStatus(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'status_member' => [
                'required',
                Rule::in(['aktif', 'nonaktif'])
            ]
        ]);

        $customer->update([
            'status_member' => $validated['status_member']
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Status customer berhasil diperbarui.',
                'status_member' => $customer->status_member,
            ]);
        }

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Status customer berhasil diperbarui');
    }

    public function destroy(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        // Menggunakan Soft Delete
        $customer->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Customer berhasil dihapus.',
            ]);
        }

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer berhasil dihapus');
    }
}
