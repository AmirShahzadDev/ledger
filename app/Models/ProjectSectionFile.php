<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use CH;
class ProjectSectionFile extends Model
{
    use HasFactory;
    protected $generic_table;

    public function __construct()
    {
        $this->setGenericTable(CH::filesGenericTables()[15]);
    }

    public function setGenericTable($generic_table)
    {

        $this->generic_table = $generic_table;
    }
    public function getGenericTable()
    {

        return $this->generic_table;
    }
    public function uploadProjectFile($object)
    {
       
        return DB::Transaction(function () use ($object) {
          
            $project_section_file = new ProjectSectionFile();
            
            $project_section_file->company_id = $object['company_id']; 

            $project_section_file->project_id = $object['project_id'];

            $project_section_file->section_id = $object['section_id'];

            $project_section_file->token = $object['token'];

            $project_section_file->type = $object['type'];

            $project_section_file->description = $object['description'];

           
            $project_section_file->save();

            return with($project_section_file);
        });
    }

    public function updateProjectSectionDcoument($object)
    {
        return DB::Transaction(function () use ($object){

            $project_section_file=$this->getById($object['section_id']);

            if(isset($project_section_file->id))
            {
                $project_section_file->type=$object['type'];

                $project_section_file->description=$object['description'];
                
                $project_section_file->update();
            }

            return with($project_section_file);

        });
    }


    public function getById($id)
    {
        return ProjectSectionFile::where('id', $id)->first();
    }

    public function deleteProjectDocumentSection($object)
    {
        return DB::transaction(function () use ($object) {

            $section = $this->getById($object['project_section_file_id']);

            if (isset($section->id)) {

                $section->delete();
            }
            return with($section);
        });
    }

//     public function projectSectionFiles()
//     {
//       return $this->hasMany(SystemFile::class, 'generic_table_id')->where('generic_table', CH::filesGenericTables()[15]);

//     }
}
