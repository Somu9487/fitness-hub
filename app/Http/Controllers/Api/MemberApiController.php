<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;

class MemberApiController extends Controller
{
    public function index()
    {
        return response()->json(Member::all());
    }
}
