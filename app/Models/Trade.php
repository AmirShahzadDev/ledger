<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use CH;

class Trade extends Model
{
    use HasFactory;
    protected $fillable = ['company_id','name'];
    protected $guarded = [];

    public function  addTrade($object)
    {
     
        return DB::transaction(function() use($object){

            $trade = new Trade;

            $trade->company_id = $object['company_id'];

            $trade->name          = $object['name'];
            
            $trade->save();
          
            return with($trade);
        });
    }

    public function getTradeList($company_id)
    {
        return Trade::where('company_id' , $company_id)->get();
    }
    public function getTradeById($id)
    {
        return Trade::where(['id'=>$id]+['company_id' => CH::getCompanyId()])->first();
    }

    

    public function getTradeByName($name)
    {
        return Trade::where(['name'=>$name]+CH::getGenericCondition())->first();
    }
}
