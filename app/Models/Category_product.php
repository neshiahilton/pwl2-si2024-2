<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category_product extends Model
{
    protected $table = 'category_product';

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'name', 
        'description'
    ];

    public function get_category_product()
    {
        return $this->select('*');
    }

    /**
     * storeSupplier
     *
     * @param  mixed $request
     * @return void
     */
    public function storeCategory($request)
    {
        return $this->create([
            'name'        => $request->name,
            'description' => $request->description
        ]);
    }

    /**
     * updateSupplier
     *
     * @param  mixed $id
     * @param  mixed $request
     * @return void
     */
    public function updateCategory($id, $request)
    {
        $category = $this->findOrFail($id);

        return $category->update([
            'name'        => $request->name,
            'description' => $request->description
        ]);
    }
}