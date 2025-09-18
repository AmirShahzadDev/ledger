<?php

namespace App\Models;

use DB;
use App\Models\User;
// use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContectPerson extends Model
{
    use HasFactory;

    protected $fillable = [
        'contractor_id',
        'user_id',
        'generic_table',
        'generic_table_id',
    ];

    protected $table = 'contect_people';

    public function addContactPerson($object)
    {
        return DB::transaction(function () use ($object) {

            $contact_person = new ContectPerson;

            $user = new User;

            $user = $user->getUserById($object['user_id']);

            $contact_person->generic_table_id    = $object['generic_table_id'];

            $contact_person->generic_table = $object['generic_table'];

            $contact_person->user_id       = $object['user_id'];

            // $contact_person->company_id = $object['company_id'];

            $contact_person->company_id = $user->company_id ? $user->company_id : null;

            $contact_person->save();

            return with($contact_person);
        });
    }


    public function addContactPersonApi($object)
    {
        return DB::transaction(function () use ($object) {

            $user = new User;

            $user = $user->addUser($object);

            if (isset($user->id)) {

                $contact_person = new ContectPerson;

                $contact_person->generic_table_id    = $object['generic_table_id'];

                $contact_person->generic_table = $object['generic_table'];

                $contact_person->user_id       = $object['user_id'];

                // $contact_person->company_id = $object['company_id'];

                $contact_person->company_id = $user->company_id ? $user->company_id : null;

                $contact_person->save();

                return with($contact_person);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // 'user_id' is the foreign key
    }
}
