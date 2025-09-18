<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
Use CH;
class WageSchdeule extends Model
{
    use HasFactory;
    protected $fillable = ['company_id', 'name', 'start_date', 'end_date'];
    public function getWageSchdeules($company_id)
    {

        return WageSchdeule::where('company_id', $company_id)->orderBy('id', 'DESC')->get();
    }

    public function getById($wage_schdeule_id)
    {
        return WageSchdeule::with('wages')->where('id', $wage_schdeule_id)->first();
    }

    public function addWageSchedule($object)
    {
        return DB::transaction(function () use ($object) {

            $wage_schdeule              = new WageSchdeule();

            $wage_schdeule->company_id  = $object['company_id'];

            $wage_schdeule->name        = $object['name'];

            $wage_schdeule->start_date  = $object['start_date'];

            $wage_schdeule->end_date    = $object['end_date'];

            $wage_schdeule->save();

            return with($wage_schdeule);
        });
    }

    public function updatedWageSchedule($object)
    {
        return DB::transaction(function () use ($object) {

            $wage_schdeule = $this->getById($object['wage_schdeule_id']);

            if (isset($wage_schdeule->id)) {

                $wage_schdeule->name = $object['name'];

                $wage_schdeule->start_date = $object['start_date'];

                $wage_schdeule->end_date = $object['end_date'];

                $wage_schdeule->update();
            }
            return with($wage_schdeule);
        });
    }

    public function  deleteWageSchedule($object)
    {
        return DB::transaction(function () use ($object) {

            $wage_schdeule = $this->getById($object['wage_schdeule_id']);

            if (isset($wage_schdeule->id)) {
                $wage_schdeule->delete();
            }
            return with($wage_schdeule);
        });
    }

    public function getWageScheduleaById($wage_schedule_id)
    {
        return WageSchdeule::where(['id'=>$wage_schedule_id])->get();
    }

  

  
    public function getWageScheduleList()
    {
        return WageSchdeule::where(CH::getGenericCondition())->get();
    }
    public function wages()
    {
        return $this->hasMany(Wage::class, 'wage_schedule_id');
    }

}
