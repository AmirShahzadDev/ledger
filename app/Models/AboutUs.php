<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\SystemFile;
use CH;

class AboutUs extends Model
{
    use HasFactory;
    
    protected $table = 'about_us'; // Set the table name if different from the default "about_us"

    protected $fillable = ['name', 'image','designation','description']; // Define the fillable attributes


    public function aboutUsFile()
    {
        return $this->hasOne(SystemFile::class,'generic_table_id')->where('generic_table',CH::filesGenericTables()[9])->orderBy('created_at','DESC')->withDefault();
    }
    public function aboutUsFiles()
    {
        return $this->hasMany(SystemFile::class,'generic_table_id')->where('generic_table',CH::filesGenericTables()[9]);
    }
}