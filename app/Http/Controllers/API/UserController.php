<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\Hash;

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

    public function store(UserRequest $request)
    {
        try {
            // 1. Get validated data from UserRequest
            $validated = $request->validated();

            // 2. Hash the password before saving
            $validated['password'] = Hash::make($validated['password']);

            // 3. Create the User
            $user = User::create($validated);

            // 4. Assign the 'Staff' role
            $user->assignRole('Staff');

            return $this->success($user, "User created and Staff role assigned successfully", 201);
        } catch (\Exception $e) {
            // return response()->json([
            //     'success' => false,
            //     'message' => 'Failed to create user: ' . $e->getMessage()
            // ], 500);
        } catch (\Exception $e) {
            return $this->error($e, 'Failed to create user:' . $e->getMessage(), 500);
        }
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
