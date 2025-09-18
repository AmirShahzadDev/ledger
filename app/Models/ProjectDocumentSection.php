<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Expr\FuncCall;
use App\Models\ProjectDocument;
use CH;

class ProjectDocumentSection extends Model
{
    use HasFactory;


    public function addProjectDocumentSection($object)
    {
        return DB::transaction(function () use ($object) {

            $section                = new ProjectDocumentSection();

            $section->company_id    = $object['company_id'];

            $section->project_id    = $object['project_id'];

            $section->title         = $object['title'];

            $section->save();

            return with($section);
        });
    }
    public function getProjectDocumentSectionById($id)
    {
        return ProjectDocumentSection::where('id', $id)->first();
    }

    public function deleteProjectDocumentSection($object)
    {
        return DB::transaction(function () use ($object) {

            $section = $this->getProjectDocumentSectionById($object['project_document_section_id']);

            if (isset($section->id)) {

                $section->delete();
            }
            return with($section);
        });
    }

    public function updateProjectSectionDcoument($object)
    {
        return DB::transaction(function () use ($object) {

            $project_document_section = $this->getProjectDocumentSectionById($object['project_document_section_id']);


            if (isset($project_document_section->id)) {

                $project_document_section->title    =   $object['title'];

                $project_document_section->save();
            }
            return with($project_document_section);
        });
    }

    public function projectDocuments()
    {
        return $this->hasMany(ProjectDocument::class, 'project_document_section_id');
    }
}
