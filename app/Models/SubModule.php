<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Module;
use DB;

class SubModule extends Model
{
    use HasFactory;

    public function getSubMobuleById($id){
        return SubModule::where('id',$id)->with('module')->first();
    }

    public function getSubMobuleByModuleId($moduleId)
    {
        return SubModule::where('module_id', $moduleId)->with('module')->get();
    }
    
    public function getSubMobuleList(){
        
        return SubModule::orderBy('id','DESC')->get();
    }

    public function addSubModules($object)
    {
        return DB::transaction(function() use($object){

            $data = [];
    
            foreach($object['sub_modules'] as $module){
    
                $data[] =[
                    'module_id'  =>  $object['module_id'],                      
                    'sub_module' =>  $module,                      
                    'created_at' =>  now(),
                    'updated_at' =>  now(),
                ];
            }
    
            return with(SubModule::insert($data));           
        });
    }

    public function updateSubModules($object)
    {
       return DB::transaction(function() use($object){

           $sub_module = $this->getSubMobuleById($object['sub_module_id']);
    
           if(isset($sub_module->id)){
    
               $sub_module->sub_module = $object['sub_module'];
    
               $sub_module->status = $object['status'];
    
               $sub_module->update();
           }
       
            return with($sub_module);           
       });
    }

    public function deleteSubModule($id)
    {
        return DB::transaction(function() use($id){

            $sub_module = $this->getSubMobuleById($id);
    
            if(isset($sub_module->id)){
    
                $sub_module->delete();            
            }

            return with($sub_module);
        });
    }

    public function deleteSubModulesByModuleId($module_id)
    {
        return DB::transaction(function() use($module_id){


            $is_deleted = SubModule::where('module_id',$module_id)->delete();

            return with($is_deleted);
    
        });
    }

    public function module(){
        return $this->belongsTo(Module::class)->withDefault();
    }
}
