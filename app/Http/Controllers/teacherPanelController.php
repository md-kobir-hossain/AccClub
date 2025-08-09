<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\teacherModel;
use Illuminate\Support\Facades\Storage;

class teacherPanelController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'timeperiod' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'facebook' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
        ]);

        // Store image
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('public/teacher-profiles');
            $validated['image'] = str_replace('public/', '', $path);
        }

        $teacher = teacherModel::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Profile created successfully!',
            'data' => $teacher,
        ]);
    }



    public function fetch_t_panel_e()
    {
        $data = teacherModel::all(); 
        return view('edit-teacher-panel', compact('data'));
    }

    public function update_teacher_panel(Request $request, $id)
    {
        $teacher = teacherModel::findOrFail($id); 

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'timeperiod' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'facebook' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
        ]);

        // Handle new image
        if ($request->hasFile('image')) {
            // Delete old image
            if ($teacher->image && Storage::exists('public/' . $teacher->image)) {
                Storage::delete('public/' . $teacher->image);
            }

            $path = $request->file('image')->store('public/teacher-profiles');
            $validated['image'] = str_replace('public/', '', $path);
        }

        $teacher->update($validated);

        return redirect()->route('editTeacherPanel')->with('success', 'Profile updated successfully!');
    }
}
