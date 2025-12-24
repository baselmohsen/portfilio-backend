<?php
// app/Http/Controllers/Api/HeroSectionController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use Illuminate\Http\Request;

class HeroSectionController extends Controller
{
    public function index()
    {
        // Get the first hero section (you could also filter by id)
        $hero = HeroSection::first();
        return response()->json($hero);
    }

    public function update(Request $request, HeroSection $heroSection)
    {
        $heroSection->update($request->only([
            'name',
            'job_title',
            'facebook',
            'linkedin',
            'github',
            'education_title',
            'education_description',
            'degree',
            'about',
        ]));

        return response()->json($heroSection);
    }
}
