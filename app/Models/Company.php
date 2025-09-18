<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'contractor_id',
        'status',
        'is_block',
        'number_of_project_per_year',
        'size_of_team',
        'average_construction_project_value',
        'external_bucket_folder',
    ];

    protected $generic_table;

    public function __construct()
    {

        $this->setGenericTable(filesGenericTables()[14]);
    }

    public function setGenericTable($generic_table)
    {

        $this->generic_table = ['generic_table' => $generic_table];
    }
    public function getGenericTable()
    {

        return $this->generic_table;
    }

    //  public function companyLogoFile()
    // {

    //     return $this->hasOne(SystemFile::class, 'generic_table_id')->where($this->getGenericTable()+['type'=>CH::systemFileTypes()[3]]);
    // }

    public function getCompanyByEmail($email)
    {
        return Company::where('email', $email)->first();
    }

    public function getCompanyById($id)
    {
        return Company::where('id', $id)->first();
    }

    public function companyLogoFile()
    {
        return $this->hasOne(SystemFile::class, 'generic_table_id')->where($this->getGenericTable() + ['type' => systemFileTypes()[3]])->orderBy('id', 'DESC')->withDefault();
    }

    public function wageSchedules()
    {
        return $this->hasMany('App\Models\WageSchdeule', 'company_id');
    }
}
