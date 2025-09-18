<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use CH;
use DB;

class ProjectDocument extends Model
{
    use HasFactory;

    protected $generic_table;

    public function __construct()
    {
        $this->setGenericTable(CH::filesGenericTables()[15]); // project_documents
    }

    public function setGenericTable($generic_table)
    {

        $this->generic_table = $generic_table;
    }
    public function getGenericTable()
    {

        return $this->generic_table;
    }
    public function uploadProjectDocument($object)
    {

        return DB::Transaction(function () use ($object) {


            $project_document                               = new ProjectDocument();

            $project_document->company_id                   = $object['company_id'];

            $project_document->project_id                   = $object['project_id'];

            $project_document->project_document_section_id  = $object['project_document_section_id'];

            $project_document->type                         = $object['type'];

            if (isset($object['is_key_document'])) {

                $project_document->is_key_document              = $object['is_key_document'];

            } else {

                $project_document->is_key_document = 1;
            }

            $project_document->save();

            if (isset($object['rendom_id'])) {
                $inputs['generic_table']        = $object['generic_table'];

                $inputs['generic_table_id']     = $project_document->id;

                $inputs['rendom_id']            = $object['rendom_id'];

                $system_file                    = new SystemFile;

                $system_file->linkSystemFileswithGenericTable($inputs);
            }

            return with($project_document);
        });
    }

    public function updateProjectDocument($object)
    {
        return DB::Transaction(function () use ($object) {

            $project_document = $this->getProjectDocumentById($object['project_document_id']);

            if (isset($project_document->id)) {

                $project_document->type                 = $object['type'];

                if (isset($object['is_key_document'])) {

                    $project_document->is_key_document  = $object['is_key_document'];
                } else {
                    $project_document->is_key_document  = 1;
                }
                $project_document->update();
            }

            return with($project_document);
        });
    }


    public function getProjectDocumentById($id)
    {
        return ProjectDocument::where('id', $id)->first();
    }

    public function deleteProjectDocument($object)
    {
        return DB::transaction(function () use ($object) {

            $project_document = $this->getProjectDocumentById($object['project_document_id']);

            if (isset($project_document->id)) {

                $project_document->delete();
            }
            return with($project_document);
        });
    }


 
}
