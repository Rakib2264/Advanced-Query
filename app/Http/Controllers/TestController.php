<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;

class TestController extends Controller
{
    function customPagination(Request $request)

{

    $page = $request->get('page', 1);

    $perPage = 5;

    $skip = ($page - 1) * $perPage;



    $total = DB::table('users')->count(); 

    $users = DB::table('users')

        ->offset($skip)

        ->limit($perPage)

        ->get(); 



    return view('pages.users.custompagination', [

        'users' => $users,

        'currentPage' => $page,

        'perPage' => $perPage,

        'total' => $total,

    ]);
}
}
 