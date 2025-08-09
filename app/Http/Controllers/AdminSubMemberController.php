<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminSubMember;

class AdminSubMemberController extends Controller
{
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'facebook' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255'
        ]);

        $member = AdminSubMember::findOrFail($id);

        $updateData = [
            'name' => $request->input('name'),
            'role' => $request->input('role'),
            'facebook' => $request->input('facebook') ?: null,
            'instagram' => $request->input('instagram') ?: null,
            'linkedin' => $request->input('linkedin') ?: null
        ];

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($member->image && file_exists(public_path('images/'.$member->image))) {
                unlink(public_path('images/'.$member->image));
            }
            
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $updateData['image'] = $filename;
        }

        $member->update($updateData);

        return redirect()->route('editStudentPanel')
            ->with('success', 'Member updated successfully!');
    }


    public function fetch_current_member()
    {
        $member = AdminSubMember::all();
        return view('test', compact('member'));
    }
}