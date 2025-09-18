<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class MaterialListItems extends Model
{
    use HasFactory;

     protected $fillable = [
        'material_list_id',
        'item',
        'quantity',
    ];

    public function storeMaterialItems($inputs)
    {
        foreach ($inputs['items'] as $key => $item) {

            // dd($item, $inputs['quantity'][$key]);
            MaterialListItems::create([
                'material_list_id' => $inputs['material_list_id'],
                'item'             => $item,  // Item value directly
                'quantity'         => $inputs['quantity'][$key] ?? null, // Match quantity by index
            ]);
        }
    }

    public function materialList()
    {
        return $this->belongsTo(MaterialList::class);
    }
}
