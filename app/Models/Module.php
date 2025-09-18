<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\SubModule;
use DB;


class Module extends Model
{
    use HasFactory;

    public function setModuleAttribute($value)
    {
        $this->attributes['module'] = strtolower($value);
    }

    public function getModuleAttribute($value)
    {
        return ucwords($value);
    }
    
    // public function setSubModuleAttribute($value)
    // {
    //     $this->attributes['sub_module'] = strtolower($value);
    // }

    // public function getSubModuleAttribute($value)
    // {
    //     return strtoupper($value);
    // }

    public function getModuleList()
    {
        return Module::orderBy('id','DESC')->with('subModules')->get();
    }

    public function getDistinctMainModules()
    {
        return Module::groupBy('module','id')->orderBy('id','DESC')->pluck('module')->toarray();
    }

    public function getModuleByName($module_name)
    {
        return Module::where('module', 'like', '%'.$module_name.'%')->get();
    }

    public function getModuleById($id)
    {
        return Module::where('id',$id)->first();
    }

    public function addModules($object)
    {
        return DB::transaction(function() use($object){

        $data = [];

            foreach($object['modules'] as $module){

                $data[] =[
                    'module' =>  $module,                      
                    'created_at' =>  now(),
                    'updated_at' =>  now(),
                ];
            }

            return with(Module::insert($data));
        }); 
    }

    public function updateModules($object)
    {
       return DB::transaction(function() use($object){

           $module = $this->getModuleById($object['module_id']);
    
           if(isset($module->id)){
    
               $module->module = $object['module'];
    
               $module->status = $object['status'];
    
               $module->update();
           }
       
            return with($module);           
       });

        

    }

    public function deleteModuleByName($main_module)
    {
       $module_list = $this->getModuleByName($main_module);

       $module_ids = [];

        if(sizeof( $module_list) > 0)
        {
            $module_ids =  $module_list->pluck('id')->toArray();
        }

        if(sizeof($module_ids) > 0){
            if($this->deleteModulesByIDs($module_ids))
            {
                $package_has_module = new PackageHasModule;


            }
        }
    }

    public function deleteModulesByIDs($ids)
    {
        return Module::whereIn('id',$ids)->delete();
    }

    public function deleteModule($id)
    {
        return DB::transaction(function() use($id){

            $module = $this->getModuleById($id);
    
            if(isset($module->id)){
    
                $module->delete();            
            }

            $sub_module = new SubModule;

            $sub_module->deleteSubModulesByModuleId($id);
               
            return with($module);
        });
    }

    public function getModuleListByIDs($module_ids = [])
    {
        return Module::whereIn('id',$module_ids)->orderBy('id','DESC')->get();
    }

    public function getSubModuleListById($id)
    {
        $module = $this->getModuleById($id);

        $module_list = [];

        if(isset($module->id)){

            $module_list = $this->getModuleByName($module->module);
        }

        return $module_list;
    }

    
    public function geActiveModuleList()
    {
        return Module::where('status','Active')->orderBy('id','ASC')->get();
    }


    public function subModules(){
        return $this->hasMany(SubModule::class,'module_id');
    }
}
