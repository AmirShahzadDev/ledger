<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
// use Illuminate\Database\Eloquent\SoftDeletes;
use PhpParser\Node\Stmt\Return_;

class RfiCostImpact extends Model
{
    use HasFactory;

    public function addRfiCostImpact($object)
    {
        return DB::transaction(function () use ($object) {

            $rfi_cost_impact                   = new RfiCostImpact();


            $rfi_cost_impact->rfi_id           =  $object['rfi_id'];

            if (isset($object['worked_stopped']) == 1) {

                $rfi_cost_impact->worked_stopped = $object['worked_stopped'];
            } else {

                $rfi_cost_impact->worked_stopped = $object['worked_stopped'] ?? 0;
            }
            if (isset($object['additional_cost']) == 1) {

                $rfi_cost_impact->additional_cost = $object['additional_cost'];
            } else {

                $rfi_cost_impact->additional_cost = $object['additional_cost'] ?? 0;
            }

            if (isset($object['no_cost']) == 1) {

                $rfi_cost_impact->no_cost = $object['no_cost'];
            } else {

                $rfi_cost_impact->no_cost = $object['no_cost'] ?? 0;
            }
            if (isset($object['credit']) == 1) {

                $rfi_cost_impact->credit = $object['credit'];
            } else {

                $rfi_cost_impact->credit = $object['credit'] ?? 0;
            }



            $rfi_cost_impact->save();
        });
    }


    public function updateRfiCostImpact($object)
    {
     
        return DB::transaction(function () use ($object) {
          
            $rfi_cost_impact =  $this->getRfiCostImpactById($object['rfi_cost_impact_id']);
    
            if (isset($rfi_cost_impact->id)) {

                if (isset($object['worked_stopped']) == 1) {

                    $rfi_cost_impact->worked_stopped  = $object['worked_stopped'];

                } else {

                    $rfi_cost_impact->worked_stopped  = $object['worked_stopped'] ?? 0;
                }
                if (isset($object['additional_cost']) == 1) {

                    $rfi_cost_impact->additional_cost = $object['additional_cost'];

                } else {

                    $rfi_cost_impact->additional_cost = $object['additional_cost'] ?? 0;
                }

                if (isset($object['no_cost']) == 1) {

                    $rfi_cost_impact->no_cost         = $object['no_cost'];

                } else {

                    $rfi_cost_impact->no_cost         = $object['no_cost'] ?? 0;
                }

                if (isset($object['credit']) == 1) {

                    $rfi_cost_impact->credit          = $object['credit'];

                } else {

                    $rfi_cost_impact->credit          = $object['credit'] ?? 0;
                }

                $rfi_cost_impact->save();
            }

            return with($rfi_cost_impact);
        });
    }


    public function getRfiCostImpactById($id)
    {
        return  RfiCostImpact::where('id', $id)->first();
    }
}
