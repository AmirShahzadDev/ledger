<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
// use Illuminate\Database\Eloquent\SoftDeletes;

class SubmittalType extends Model
{
    use HasFactory;


    public function getSubmittalTypeGetById($id)
    {
        return SubmittalType::where('id', $id)->first();

    }


    public function addSubmittalType($object)
    {
        return DB::transaction(function () use ($object){
           
            $submittal_Type                  = new SubmittalType();
            
            $submittal_Type->submittal_id    = $object['submittal_id'];
           
            $submittal_Type->submmital_type  = implode(',', $object['submittal_type']);

            $submittal_Type->save();


        });
    }


    public function updateSubmittalType($object)
    {
        return DB::transaction(function () use ($object){
        
            $submittal_Type  = $this->getSubmittalTypeGetById($object['submittal_type_id']);


            if(isset($submittal_Type->id))
            {
               
                $submittal_Type->submmital_type  = implode(',', $object['submittal_type']);
               
                $submittal_Type->update();
              
            }
            

        });
    }
}
