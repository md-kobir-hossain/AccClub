<?php

namespace App\Http\Controllers;

use App\Models\AdminMember;
use App\Models\AdminSubMember;


class StudentCommonController extends Controller
{
    //--================ Throw data edit student panel ===============---

    public function fetch(){


        $data = AdminMember::latest()->first();

        $member = AdminSubMember::all();

        return view('edit-student-panel', compact( 'data','member'));

    }


        public function fetch2(){


        $data = AdminMember::latest()->first();

        $member = AdminSubMember::all();

        return view('student-current-panel', compact( 'data','member'));

    }


}