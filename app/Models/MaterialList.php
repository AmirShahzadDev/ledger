<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\MaterialListItems;
use DB;
use CH;
use Illuminate\Support\Str;

class MaterialList extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'is_other',
        'contractor_id',
        'project_id',
        'created_by',
        'status',
        'material_date',
    ];


    public function storeMaterialList($inputs)
    {
        return DB::transaction(function () use ($inputs) {

            $materialList = new MaterialList;

            // $materialList->name = $inputs['name'];

            // $materialList->is_other = $inputs['is_other'];

            $materialList->material_date = $inputs['material_date'];

            $materialList->contractor_id = $inputs['contractor_id'];

            $materialList->project_id = $inputs['project_id'];

            $materialList->company_id = $inputs['company_id'];

            $materialList->created_by = CH::getAuthUserId();

            $materialList->save();

            // Store material items
            if ($materialList && !empty($inputs['items'])) {

                $inputs['material_list_id'] = $materialList->id;

                $storeMaterialItems = new MaterialListItems;
                $storeMaterialItems->storeMaterialItems($inputs);
            }

            return $materialList;
        });
    }


    public function updateMaterialList($inputs)
    {
        return DB::transaction(function () use ($inputs) {

            $materialList = $this->getMaterialListById($inputs['material_list_id']);

            if (isset($materialList->id)) {

                // $materialList->name = $inputs['name'];

                $materialList->material_date = $inputs['material_date'];

                $materialList->contractor_id = $inputs['contractor_id'];

                $materialList->project_id = $inputs['project_id'];

                $materialList->created_by = CH::getAuthUserId();

                $materialList->update();

                // Update material items
                if (!empty($inputs['items'])) {

                    $materialList->items()->delete(); // Delete existing items

                    $inputs['material_list_id'] = $materialList->id;

                    $storeMaterialItems = new MaterialListItems;

                    $storeMaterialItems->storeMaterialItems($inputs);
                }
            }

            return $materialList;
        });
    }


    public function deleteMaterialList($id)
    {
        return DB::transaction(function () use ($id) {

            $materialList = $this->getMaterialListById($id);

            if (isset($materialList->id)) {

                // Delete associated items
                $materialList->items()->delete();

                // Delete the material list
                return $materialList->delete();
            }
        });
    }

    public function getMaterialListForYajra($project_id)
    {
        return  MaterialList::where('project_id', $project_id)->orderBy('id', 'desc');
    }

    public function getMaterialListByProjectIdAndCompanyId($project_id, $company_id)
    {
        return MaterialList::where('project_id', $project_id)
            ->where('company_id', $company_id)
            ->orderBy('id', 'desc')
            ->get();
    }

    public function getMaterialListByProjectId($project_id)
    {
        return MaterialList::where('project_id', $project_id)->orderBy('id', 'desc')->get();
    }

    public function getAllMaterialLists()
    {
        return MaterialList::all();
    }

    public function getMaterialListById($id)
    {
        return MaterialList::where('id', $id)->first();
    }


    public function getUniqueMaterialLists()
    {
        return MaterialList::selectRaw('MIN(id) as id, name')
            ->groupBy('name')
            ->get();
    }



    // RELATIONS
    public function items()
    {
        return $this->hasMany(MaterialListItems::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}
