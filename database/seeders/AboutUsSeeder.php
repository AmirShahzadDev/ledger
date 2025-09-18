<?php

namespace Database\Seeders;

use App\Models\AboutUs;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutUsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AboutUs::create([
            'name' => 'Jazib Ali Haider',

            'designation' => 'CEO Constroot',
            
            'description' => 'My name is Jazib Haider and I am a Construction Project Manager. 
            I have had one problem that had always bothered me throughout my career - file management. To overcome this,
             I started using Dropbox and witnessed other companies try to hire an IT company,
              an IT team to run and manage their in-house server. 
              All of this effort would not even solve 10% of the problem as years later,
               no one seemed to remember where files were saved - including me. 
               My perfect vision of a centralized, collaborative environment crashed. 
               Working with templates was the cherry on top and it lead me to break out of that infinite loop of working with tools that were not designed to be used for more than just saving files. This is when Constroot was born. I envisioned it to be an assistant to all general contractors,
                and especially their employees. Time is money and it is why Constroot makes it easy to generate the core documents like RFIs, Submittals,
                 RFIs, and documenting (saving) files that are related to the project. True centralization of data and collaboration. My vision is my teams vision, and we have TONS of amazing features that make project management a fun and smooth experience. No more remembering how you structured your project folder. No more trying to remember where you saved the XYZ file. 
                 Constroot does all that for you. Just click your project and all will be in front of your eyes.',
        ]);
    }
}
