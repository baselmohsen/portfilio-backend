<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SkillController extends Controller
{
    // GET /skills
    public function index()
    {
        return response()->json(Skill::all());
    }

    // POST /skills
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048'
        ]);

        $data = $request->only(['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('skills', 'public');
        }

        $skill = Skill::create($data);

        return response()->json($skill, 201);
    }

    // GET /skills/{id}
    public function show(Skill $skill)
    {
        return response()->json($skill);
    }

    // PUT /skills/{id}
    public function update(Request $request, Skill $skill)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($skill->image) {
                Storage::disk('public')->delete($skill->image);
            }
            $skill->image = $request->file('image')->store('skills', 'public');
        }

        $skill->update($request->only(['name']));

        return response()->json($skill);
    }

    // DELETE /skills/{id}
    public function destroy(Skill $skill)
    {
        if ($skill->image) {
            Storage::disk('public')->delete($skill->image);
        }
        $skill->delete();
        return response()->json(null, 204);
    }
}

