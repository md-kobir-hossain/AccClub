<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminMember;

class AdminMemberController extends Controller
{
    public function store(Request $request)
    {
        $data = new AdminMember();
        $data->timeperiod = $request->timeperiod;

        // ----------- Member 1 -------------
        $data->name = $request->name;
        $data->role = $request->role;
        if ($request->hasFile('image')) {
            $file1 = $request->file('image');
            $filename1 = time().'_1.'.$file1->getClientOriginalExtension();
            $file1->move(public_path('images'), $filename1);
            $data->image = $filename1;
        }
        $data->facebook = $request->facebook;
        $data->instagram = $request->instagram;
        $data->linkedin = $request->linkedin;

        // ----------- Member 2 -------------
        $data->name2 = $request->name2;
        $data->role2 = $request->role2;
        if ($request->hasFile('image2')) {
            $file2 = $request->file('image2');
            $filename2 = time().'_2.'.$file2->getClientOriginalExtension();
            $file2->move(public_path('images'), $filename2);
            $data->image2 = $filename2;
        }
        $data->facebook2 = $request->facebook2;
        $data->instagram2 = $request->instagram2;
        $data->linkedin2 = $request->linkedin2;

        // ----------- Member 3 -------------
        $data->name3 = $request->name3;
        $data->role3 = $request->role3;
        if ($request->hasFile('image3')) {
            $file3 = $request->file('image3');
            $filename3 = time().'_3.'.$file3->getClientOriginalExtension();
            $file3->move(public_path('images'), $filename3);
            $data->image3 = $filename3;
        }
        $data->facebook3 = $request->facebook3;
        $data->instagram3 = $request->instagram3;
        $data->linkedin3 = $request->linkedin3;

        $data->save();

        return redirect()->route('uploadform')->with('success', 'Panel saved successfully!');
    }





public function update(Request $request, $id)
{
    $profile = $request->input('profile'); // must be '1', '2', or '3'

    if (!in_array($profile, ['1', '2', '3'])) {
        return back()->withErrors(['profile' => 'Invalid profile number.']);
    }

    $rules = [
        "name$profile" => 'required|string|max:255',
        "role$profile" => 'required|string|max:255',
        "image$profile" => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        "facebook$profile" => 'nullable|url|max:255',
        "instagram$profile" => 'nullable|url|max:255',
        "linkedin$profile" => 'nullable|url|max:255',
    ];

    $request->validate($rules);

    $data = AdminMember::findOrFail($id);

    $data["name$profile"] = $request->input("name$profile");
    $data["role$profile"] = $request->input("role$profile");
    $data["facebook$profile"] = $request->input("facebook$profile");
    $data["instagram$profile"] = $request->input("instagram$profile");
    $data["linkedin$profile"] = $request->input("linkedin$profile");

    $imageField = "image$profile";

    if ($request->hasFile($imageField)) {
        $file = $request->file($imageField);
        $filename = time() . "_$profile." . $file->getClientOriginalExtension();
        $file->move(public_path('images'), $filename);
        $data["image$profile"] = $filename;
    }

    $data->save();

    return back()->with('success', "Profile $profile updated successfully!");
}


public function fetch_s_panel()
{
    $data = AdminMember::latest()->first();

    return view('student-current-panel', compact('data'));
}





public function fetch_s_p_panel()
{
    $count = AdminMember::count();
    $data = AdminMember::latest()->skip(1)->take($count - 1)->get();
    return view('student-previous-panel', compact('data'));
}


}    