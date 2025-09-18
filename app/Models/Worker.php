<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Trade;
// use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\SystemFile;
use DB;
use CH;

class Worker extends Model
{
    use HasFactory;

    protected $guarded = [];

    public $generic_table;

    public function __construct()
    {
        $this->setGenericTable(CH::filesGenericTables()[11]);
    }

    public function setGenericTable($generic_table){

        $this->generic_table = ['generic_table'=>$generic_table];
    }

    public function getGenericTable()
    {
        return $this->generic_table;
    }
        
    public function addWorker($object)
    {
        return DB::transaction(function() use($object){

            $worker = new Worker;

            $worker->name           = $object['name'];

            $worker->email          = $object['email'];

            $worker->phone_number   = $object['phone_number'];

            $worker->is_union       = $object['is_union'];

            $worker->address        = $object['address'];

            $worker->trade_id       = $object['trade_id'];

            $worker->company_id     = $object['company_id'];
          
            $worker->save();

            if(isset($object['rendom_id']))
            {
                $inputs['generic_table']        = $object['generic_table'];

                $inputs['generic_table_id']     = $worker->id;

                $inputs['rendom_id']            = $object['rendom_id'];

                $system_file                    = new SystemFile;
                
                $system_file->linkSystemFileswithGenericTable($inputs);
            }
            return with($worker);

        });
    }

    public function updateWorker($object)
    {
        $worker=$this->getWorkerById($object['worker_id']);

        if(isset($worker))
        {
            $worker->name          = $object['name'];

            $worker->email         = $object['email'];

            $worker->phone_number  = $object['phone_number'];

            $worker->is_union      = $object['is_union'];

            $worker->address       = $object['address'];

            $worker->trade_id      = $object['trade_id'];

            $worker->company_id = $object['company_id'];

            $worker->save();
        }
        return with($worker);
    }

    public function deleteworker($worker)
    {
       
        return DB::transaction(function() use($worker){
           
           return $worker->delete();
        });
    }

    public function getWorkerList($company_id)
    {
        return Worker::where('company_id' , $company_id)->orderBy('id' , 'Desc')->get();
    }
    
    public function getWorkerById($id)
    {
        return Worker::where('id' , $id)->first();
    }

    public function trades()
    {
        return $this->belongsTo(Trade::class , 'trade_id');
    }

    Public function workerDocuments()
    {
        return $this->hasMany('App\Models\SystemFile', 'generic_table_id')->where($this->getGenericTable());
    }
}
