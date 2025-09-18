<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->createPermissions();

        $this->createRoles();
    }

    public function createPermissions()
    {

        $count = -1;
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $data[++$count] =  ["module" => null, "name" => "All", "guard_name" => "web", "permission_for" => "Super Admin", "created_at" => now(), "updated_at" => now()];

        $data[++$count] =  ["module" => null, "name" => "Contractor", "guard_name" => "web", "permission_for" => "Contractor", "created_at" => now(), "updated_at" => now()];


        // Permissions PERMISSION
        $data[++$count] = ["module" => "Permissions", "name" => "View Permissions", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
        $data[++$count] = ["module" => "Permissions", "name" => "Assign Permissions", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];


        // Profile PERMISSION
        // $data[++$count] = ["module" => "Profiles", "name" => "View Profile", "guard_name" => "web", "permission_for"=>"User", "created_at" => now(), "updated_at" => now()];
        $data[++$count] = ["module" => "Profiles", "name" => "Update Self Profile", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
        $data[++$count] = ["module" => "Profiles", "name" => "Update Company Profile", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
        $data[++$count] = ["module" => "Profiles", "name" => "Change Password", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // Team PERMISSION
        $data[++$count] = ["module" => "Teams", "name" => "View Teams", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
        $data[++$count] = ["module" => "Teams", "name" => "Add Team", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
        $data[++$count] = ["module" => "Teams", "name" => "Update Team", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
        $data[++$count] = ["module" => "Teams", "name" => "Delete Team", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // PROJECT PERMISSIONS
        $data[++$count] = ["module" => "Project", "name" => "View Project", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project", "name" => "Add Project", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project", "name" => "Update Project", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project", "name" => "Delete Project", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project", "name" => "Restore Project", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project", "name" => "Add into Favorit", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project", "name" => "View Project Detail", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
          
        $data[++$count] = ["module" => "Project", "name" => "Preview Project DocumentS", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project", "name" => "Upload Project Documents", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // RFI PERMISSION
        $data[++$count] = ["module" => "RFI", "name" => "View RFIs", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "RFI", "name" => "Add RFI", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "RFI", "name" => "Update RFI", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "RFI", "name" => "Delete RFI", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "RFI", "name" => "Export RFI", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "RFI", "name" => "Download RFI", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "RFI", "name" => "Upload RFI Response", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "RFI", "name" => "Download RFI Response", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
        
        $data[++$count] = ["module" => "RFI", "name" => "Preview RFI", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // SUBMITTALS PERMISSION
        $data[++$count] = ["module" => "Submittal", "name" => "View Submittals", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Submittal", "name" => "Add Submittal Division", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Submittal", "name" => "Delete Submittal Division", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Submittal", "name" => "Update Submittal Division", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Submittal", "name" => "Add Submittal Section", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Submittal", "name" => "Update Submittal Section", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Submittal", "name" => "Delete Submittal Section", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Submittal", "name" => "Add Submittal", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Submittal", "name" => "Update Submittal", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Submittal", "name" => "Delete Submittal", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Submittal", "name" => "Export Submittals", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Submittal", "name" => "Download Submittal", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Submittal", "name" => "Upload Submittal Response", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
        
        $data[++$count] = ["module" => "Submittal", "name" => "Preview Submittal", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
        // PROGRESS PHOTO PERMISSION

        $data[++$count] = ["module" => "Progress Photo", "name" => "View Progress Photo", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Progress Photo", "name" => "Add Progress Photo", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Progress Photo", "name" => "Update Progress Photo", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Progress Photo", "name" => "Delete Progress Photo", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Progress Photo", "name" => "Preview Progress Photo", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Progress Photo", "name" => "Download Progress Photo", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // DAILY REPORT PERMISSION

        $data[++$count] = ["module" => "Daily Report", "name" => "View Daily Report", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Daily Report", "name" => "Add Daily Report", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Daily Report", "name" => "Update Daily Report", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Daily Report", "name" => "Delete Daily Report", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Daily Report", "name" => "Download Daily Report", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Daily Report", "name" => "Preview Daily Report", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // Project Team PERMISSION

        $data[++$count] = ["module" => "Project Team", "name" => "View Project Team", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project Team", "name" => "Add Project Team", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project Team", "name" => "Delete Project Team", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project Team", "name" => "Give Edit Power", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // Work Force PERMISSION

        $data[++$count] = ["module" => "Work Force", "name" => "View Workers", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Work Force", "name" => "Add Worker", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Work Force", "name" => "Delete Worker", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Work Force", "name" => "Update Worker", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Work Force", "name" => "Download Worker", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Work Force", "name" => "Preview Worker Documents", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // WAGES PERMISSION

        $data[++$count] = ["module" => "Wages", "name" => "View Wage", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Wages", "name" => "Add Wage", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Wages", "name" => "Delete Wage", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Wages", "name" => "View Wage Schedules", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Wages", "name" => "Add Wage Schedule", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Wages", "name" => "Delete Wage Schedule", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Wages", "name" => "Update Wage Schedule", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
       
        // Project Workforce PERMISSION

        $data[++$count] = ["module" => "Project Workforce", "name" => "View Project Workforce", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project Workforce", "name" => "Assign Project Workforce", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project Workforce", "name" => "Delete Project Workforce", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project Workforce", "name" => "Update Project Workforce", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];


        // Project File PERMISSION

        $data[++$count] = ["module" => "Project File", "name" => "View Project Files & Folders", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project File", "name" => "Upload Project Files", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project File", "name" => "Create Project Folders", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project File", "name" => "Update Project Folder", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project File", "name" => "Delete Project folders", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project File", "name" => "Update Project Files", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project File", "name" => "Delete Project Files", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // SUB-CONTRACTOR PERMISSION

        $data[++$count] = ["module" => "Project Sub Contractor", "name" => "View Sub Contractors", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project Sub Contractor", "name" => "Add Sub Contractor", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project Sub Contractor", "name" => "Delete Sub Contractor", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project Sub Contractor", "name" => "Invite Sub Contractor", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // CheckList PERMISSION
        $data[++$count] = ["module" => "Project CheckList", "name" => "View Project CheckList", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project CheckList", "name" => "Add Project CheckList", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project CheckList", "name" => "Update Project CheckList", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project CheckList", "name" => "Delete Project CheckList", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
        
        $data[++$count] = ["module" => "Project CheckList", "name" => "Preview Project CheckList", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // PROJECT Portal PERMISSION
        $data[++$count] = ["module" => "Project Portal", "name" => "View Project Portal", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project Portal", "name" => "Add Project Portal", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project Portal", "name" => "Update Project Portal", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project Portal", "name" => "Delete Project Portal", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Project CheckList", "name" => "Preview Project Portal", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // Agency PERMISSION
        $data[++$count] = ["module" => "Agency", "name" => "View Agencies", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Agency", "name" => "Add Agencies", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Agency", "name" => "Update Agencies", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Agency", "name" => "Delete Agencies", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Agency", "name" => "Add Sub Agency Agencies", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
        
        $data[++$count] = ["module" => "Agency", "name" => "Update Sub Agency Agencies", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
        
        $data[++$count] = ["module" => "Agency", "name" => "Delete Sub Agency Agencies", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Agency", "name" => "Add A/EOR Agencies", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
        
        $data[++$count] = ["module" => "Agency", "name" => "Update A/EOR Agencies", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
        
        $data[++$count] = ["module" => "Agency", "name" => "Delete A/EOR Agencies", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

       
        // Company PERMISSION
        $data[++$count] = ["module" => "Company", "name" => "View Companies", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Company", "name" => "Add Company", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Company", "name" => "Update Company", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Company", "name" => "Delete Company", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];


        // TRADES PERMISSION
        $data[++$count] = ["module" => "Trade", "name" => "View Trades", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Trade", "name" => "Add Trade", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Trade", "name" => "Update Trade", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Trade", "name" => "Delete Trade", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // Bidding Projects PERMISSION
        $data[++$count] = ["module" => "Bidding Projects", "name" => "View Bidding Projects", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Bidding Projects", "name" => "Add Bidding Project", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Bidding Projects", "name" => "Update Bidding Project", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Bidding Projects", "name" => "Delete Bidding Project", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Bidding Projects", "name" => "View Bidding Project Detail", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // Bidding Projects PERMISSION
        $data[++$count] = ["module" => "Settings", "name" => "View Settings", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Settings", "name" => "Update Setting", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // AGENCIES SPECIFICATION DIVISION PERMISSION
        $data[++$count] = ["module" => "Agency Speciification Division", "name" => "View Agency Specification Division", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Agency Speciification Division", "name" => "Add Agency Specification Division", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Agency Speciification Division", "name" => "Update Agency Specification Division", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Agency Speciification Division", "name" => "Delete Agency Specification Division", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];


        // AGENCIES SPECIFICATION PERMISSION

        $data[++$count] = ["module" => "Agency Speciifications", "name" => "View Agency Specifications", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Agency Speciifications", "name" => "Add Agency Specification", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Agency Speciifications", "name" => "Update Agency Specification", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Agency Speciifications", "name" => "Delete Agency Specification", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];


        // FINANCIAL ANALYSIS PERMISSION START
        $data[++$count] = ["module" => "Financial Analysis", "name" => "View Project Financials", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Financial Analysis", "name" => "View Project Financial Detail", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
        // FINANCIAL ANALYSIS PERMISSION END

        // Project Financial Info PERMISSION START

        $data[++$count] = ["module" => "Project Financial Info", "name" => "View Project Financial Info", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // Project Financial Info PERMISSION END

        // Project Financial Files PERMISSION START

        $data[++$count] = ["module" => "Project Financial Files", "name" => "View Project Financial Files", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        // Project Financial Files PERMISSION END

        // // Project Financial Sov PERMISSION START

        // $data[++$count] = [ "module" => "Project Financial Sov", "name" => "View Project Financial Sov", "guard_name" => "web", "permission_for"=>"User", "created_at" => now(), "updated_at" => now()];

        // $data[++$count] = [ "module" => "Project Financial Sov", "name" => "Add Project Financial Sov Section", "guard_name" => "web", "permission_for"=>"User", "created_at" => now(), "updated_at" => now()];

        // $data[++$count] = [ "module" => "Project Financial Sov", "name" => "Update Project Financial Sov Section", "guard_name" => "web", "permission_for"=>"User", "created_at" => now(), "updated_at" => now()];

        // $data[++$count] = [ "module" => "Project Financial Sov", "name" => "Delete Project Financial Sov Section", "guard_name" => "web", "permission_for"=>"User", "created_at" => now(), "updated_at" => now()];

        // $data[++$count] = [ "module" => "Project Financial Sov", "name" => "Add Project Financial Sov Section Items", "guard_name" => "web", "permission_for"=>"User", "created_at" => now(), "updated_at" => now()];

        // $data[++$count] = [ "module" => "Project Financial Sov", "name" => "Update Project Financial Sov Section Items", "guard_name" => "web", "permission_for"=>"User", "created_at" => now(), "updated_at" => now()];

        // $data[++$count] = [ "module" => "Project Financial Sov", "name" => "Delete Project Financial Sov Section Items", "guard_name" => "web", "permission_for"=>"User", "created_at" => now(), "updated_at" => now()];
        // Project Financial Sov PERMISSION END

        // // Project Financial Settings PERMISSION START
        // $data[++$count] = [ "module" => "Project Financial Settings", "name" => "View Project Financial Settings", "guard_name" => "web", "permission_for"=>"User", "created_at" => now(), "updated_at" => now()];
        // // Project Financial Settings PERMISSION END



        // SUPER ADMIN ROUTES STARTED
        $data[++$count] = ["module" => "Companies", "name" => "Block Company", "guard_name" => "web", "permission_for" => "Super Admin", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Companies", "name" => "Un-Block Company", "guard_name" => "web", "permission_for" => "Super Admin", "created_at" => now(), "updated_at" => now()];
        // SUPER ADMIN ROUTES END


        // PROJECT MATERIAL LIST SRTAR PERMISSION
        $data[++$count] = ["module" => "Material Lists", "name" => "View Material List", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Material Lists", "name" => "Add Material List", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Material Lists", "name" => "Update Material List", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];

        $data[++$count] = ["module" => "Material Lists", "name" => "Delete Material List", "guard_name" => "web", "permission_for" => "User", "created_at" => now(), "updated_at" => now()];
        // PROJECT MATERIAL LIST END PERMISSION

      


        foreach ($data as $row) {
            $exist = \DB::table('permissions')->where(['module' => $row['module'], 'name' => $row['name']])->first();

            if (!isset($exist->id)) {
                \DB::table('permissions')->insert($row);
            }
        }
    }

    public function createRoles()
    {
        // $roles[] = [

        //     'name'          => 'Super Admin',
        //     'guard_name'    => 'web', 
        //     'role_for'      => 'Admin', 
        //     'created_at'    => now()
        // ];

        // $roles[] = [

        //     'name'          => 'Admin',
        //     'guard_name'    => 'web', 
        //     'role_for'      => 'Admin', 
        //     'created_at'    => now()
        // ];

        // $roles[] = [

        //     'name'          => 'Developer',
        //     'guard_name'    => 'web', 
        //     'role_for'      => 'Admin', 
        //     'created_at'    => now()
        // ];

        // $roles[] = [

        //     'name'          => 'Contractor',
        //     'guard_name'    => 'web', 
        //     'created_at'    => now()
        // ];

        // $roles[] = [

        //     'name'          => 'Project Manager',
        //     'guard_name'    => 'web', 
        //     'created_at'    => now()
        // ];

        // $roles[] = [

        //     'name'          => 'Assistant Project Manager',
        //     'guard_name'    => 'web', 
        //     'flag'          => 1,
        //     'created_at'    => now()
        // ];

        // $roles[] = [

        //     'name'          => 'Supervisor',
        //     'guard_name'    => 'web', 
        //     'created_at'    => now()
        // ];

        // $roles[] = [

        //     'name'          => 'Superintendent',
        //     'guard_name'    => 'web', 
        //     'created_at'    => now()
        // ];

        foreach (getAdminRoles() as $rows) {
            if (\DB::table('roles')->where('name', $rows)->count() == 0) {
                $role = new Role;

                $role->name       = $rows;
                $role->guard_name = 'web';
                $role->created_at = now();

                $role->save();

                if (($role->name == 'Admin' || $role->name == 'Super Admin') && !$role->hasPermissionTo('All')) {
                    $role->givePermissionTo('All');
                }
            }
        }

        foreach (getContractorRoles() as $rows) {
            if (\DB::table('roles')->where('name', $rows)->count() == 0) {
                $role = new Role;

                $role->name       = $rows;
                $role->guard_name = 'web';
                $role->created_at = now();

                $role->save();

                if ($role->name == 'Contractor' && !$role->hasPermissionTo('Contractor')) {
                    $role->givePermissionTo('Contractor');
                }
            }
        }
    }
}
