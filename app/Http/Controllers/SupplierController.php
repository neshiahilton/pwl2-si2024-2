<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class SupplierController extends Controller
{
    /**
    * index
    *
    * @return void
    */
    public function index(): View
    {
        $supplierModel = new Supplier();

        $totalSuppliers = $supplierModel->count();
        $activeCount = $supplierModel->where('status', 'Active')->count();
        $idleCount = $supplierModel->where('status', 'Idle')->count();
        $inactiveCount = $supplierModel->where('status', 'Inactive')->count();
        
        // Gunakan objek yang sama untuk mengambil data utama
        $suppliers = $supplierModel->latest()->paginate(10);

        return view('suppliers.index', compact(
            'suppliers', 'totalSuppliers', 'activeCount', 'idleCount', 'inactiveCount'
        ));
    }

    // ------------------------------------------------------------------
    // CRUD
    // ------------------------------------------------------------------

    /**
    * create
    *
    * @return View
    */
    public function create(): View
    {
        return view('suppliers.create');
    }

    /**
    * store
    *
    * @param  Request $request
    * @return RedirectResponse
    */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'supplier_name' => 'required|string|min:3',
            'contact_name'  => 'nullable|string|min:3',
            'phone'         => 'required|string|min:10',
            'address'       => 'nullable|string|min:10',
            'notes'         => 'nullable|string',
            'status'        => 'required|in:Active,Idle,Inactive', 
        ]);
       
        $supplierModel = new Supplier();
        $supplierModel->storeSupplier($request);

        return redirect()->route('suppliers.index')
                         ->with('success', 'Data Supplier Berhasil Disimpan!');
    }

    /**
     * show
     * 
     * @param mixed $id
     * @return View
     */
    public function show(string $id): View
    {
        $supplierModel = new Supplier();
        $supplier = $supplierModel->findOrFail($id);
        
        return view('suppliers.show', compact('supplier'));
    }

    /**
     * edit
     *
     * @param mixed $id
     * @return View
     */
    public function edit(string $id): View
    {
        $supplierModel = new Supplier();
        $supplier = $supplierModel->findOrFail($id);

        return view('suppliers.edit', compact('supplier'));
    }

    /**
     * update
     *
     * @param mixed $request
     * @param mixed $id
     * @return RedirectResponse
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        // 1. Validasi data input dari form
        $request->validate([
            'supplier_name' => 'required|string|min:3',
            'contact_name'  => 'nullable|string|min:3',
            'phone'         => 'required|string|min:10',
            'address'       => 'nullable|string|min:10',
            'notes'         => 'nullable|string',
            'status'        => 'required|in:Active,Idle,Inactive', 
        ]);

        // 2. Dapatkan data supplier berdasarkan ID
        $supplierModel = new Supplier();
        $supplier = $supplierModel->findOrFail($id);

        // 3. Update data di database
        $supplier->update([
            'supplier_name' => $request->supplier_name,
            'contact_name'  => $request->contact_name,
            'phone'         => $request->phone,
            'address'       => $request->address,
            'notes'         => $request->notes,
            'status'        => $request->status, 
        ]);

        // 4. Redirect ke halaman index dengan pesan sukses
        return redirect()->route('suppliers.index')
                         ->with('success', 'Data Supplier Berhasil Diubah!');
    }

    /**
     * destroy
     * 
     * @param mixed $id
     * @return RedirectResponse
     */
    public function destroy(string $id): RedirectResponse
    {
        $supplierModel = new Supplier();
        $supplier = $supplierModel->findOrFail($id);
        $supplier->delete();

        return redirect()->route('suppliers.index')
                         ->with('success', 'Data Supplier Berhasil Dihapus!');
    }
}