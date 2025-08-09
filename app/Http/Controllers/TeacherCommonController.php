<?php

namespace App\Http\Controllers;

use App\Models\teacherModel;


class TeacherCommonController extends Controller
{
    //--================ Throw data edit student panel ===============---



    public function fetch_t_panel()
    {
        $item = teacherModel::latest()->first(); 
        return view('teacher-current-panel', compact('item'));
    }

public function fetch_t_p_panel()
{
    $count =  teacherModel::count();
    $data = teacherModel::latest()->skip(1)->take($count - 1)->get();
    return view('teacher-previous-panel', compact('data'));
}



}