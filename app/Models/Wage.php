<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use CH;
use Illuminate\Support\Str;

class Wage extends Model
{
    use HasFactory;


    public function addWage($object)
    {

        return DB::transaction(function () use ($object) {


            $wage = new Wage;


            $this->deleteWagesByWageScheduleId($object['wage_schedule_id']);

            foreach ($object['trade'] as $key => $trad) {
                $wage = new Wage;

                $wage->company_id        = $object['company_id'];

                $wage->wage_schedule_id     = $object['wage_schedule_id'];

                $wage->trade_id             = $trad;

                $benefit_rate = $object['benefit_rate'][$key];

               // Remove all dollar signs ('$') from the string
                $wage->benefit_rate = str_replace('$', '', $benefit_rate);

                $wage_rate = $object['wage_rate'][$key];

                 // Remove all dollar signs ('$') from the string
                $wage->wage_rate = str_replace('$', '', $wage_rate);

                $wage->save();
            }

            return with($wage);
        });
    }

    public function getById($wage_id)
    {
        return Wage::where('id', $wage_id)->first();
    }

    public function deleteWage($wage_id)
    {

        return DB::transaction(function () use ($wage_id) {

            $wage = $this->getById($wage_id);


            if (isset($wage->id)) {

                $wage->delete();

                return with($wage);
            }
        });
    }

    public function deleteWagesByWageScheduleId($wage_schedule_id)
    {

        return DB::transaction(function () use ($wage_schedule_id) {
            return Wage::where('wage_schedule_id', $wage_schedule_id)
                ->where('company_id', CH::getCompanyId())
                ->delete();
        });
    }

    public function getWageById($wage_id)
    {
        return Wage::where(['id' => $wage_id] + CH::getGenericCondition())->first();
    }
    public function trade()
    {
        return $this->belongsTo(Trade::class, 'trade_id')->withDefault();
    }

    public function getWagesByWageScheduleaId($wage_schedule_id)
    {
        return Wage::where(['wage_schedule_id' => $wage_schedule_id] + CH::getGenericCondition())->get();
    }
}
