<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'supplier';

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'supplier_name',
        'contact_name',
        'phone',
        'address',
        'notes',
        'status'
    ];

    public function get_supplier(){
        $sql = $this->select("supplier.*");
        return $sql;
    }

    /**
     * storeSupplier
     *
     * @param  mixed $request
     * @return void
     */
    public static function storeSupplier($request)
    {
        // Simpan supplier baru menggunakan mass assignment
        return self::create([
            'supplier_name' => $request->supplier_name,
            'contact_name'  => $request->contact_name,
            'phone'         => $request->phone,
            'address'       => $request->address,
            'notes'         => $request->notes,
            'status'        => $request->status
        ]);
    }

    /**
     * updateSupplier
     *
     * @param  mixed $id
     * @param  mixed $request
     * @return void
     */
    public static function updateSupplier($id, $request)
    {
        $supplier = self::find($id);

        if ($supplier) {
            $data = [
                'supplier_name' => $request['supplier_name'],
                'contact_name'  => $request['contact_name'],
                'phone'         => $request['phone'],
                'address'       => $request['address'],
                'notes'         => $request['notes'],
                'status'        => $request['status']
            ];

            $supplier->update($data);
            return $supplier;
        } else {
            return "tidak ada data yang diupdate";
        }
    }
}