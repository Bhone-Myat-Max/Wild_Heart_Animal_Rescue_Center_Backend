<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class UserController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $User = User::with('roles')->get();
        return $this->success($User, "Successfully Specific User Data get", 200);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    // User::where('id', $request->user_id)
    // ->update(['availability_status' => 'On Mission']);

}
