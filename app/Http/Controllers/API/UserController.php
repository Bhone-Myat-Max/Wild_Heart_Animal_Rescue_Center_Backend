<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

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

    public function updateProfile(Request $request)
    {
        try {
            $user = Auth::user();
            //  $user =Auth::user()->id;
            //  dd($user);

            $validation = Validator::make($request->all(), [
                'name' => 'nullable|string|max:255',
                'email' => 'nullable|email|unique:users,email,' . $user->id,

                // password fields
                'current_password' => 'required_with:new_password|string',
                'new_password' => 'nullable|string|min:6|confirmed',
            ]);

            if ($validation->fails()) {
                return $this->error($validation->errors(), "Validation Error", 422);
            }

            if ($request->filled('name')) {
                $user->name = $request->name;
            }

            if ($request->filled('email')) {
                $user->email = $request->email;
            }

            if ($request->filled('new_password')) {

                if (!Hash::check($request->current_password, $user->password)) {
                    return $this->error(null, "Current password is incorrect", 400);
                }

                $user->password = Hash::make($request->new_password);
            }

            $user->save();

            return $this->success($user, "Update Saved successfully", 201);
        } catch (\Exception $e) {
            return $this->error($e, 'Failed to Update: ' . $e->getMessage(), 500);
        }
    }



// public function updateProfile(Request $request)
// {
//     try {
//         $user = auth()->user();

//         $validation = Validator::make($request->all(), [
//             'name' => 'nullable|string|max:255',
//             'email' => 'nullable|email|unique:users,email,' . $user->id,

//             // password fields
//             'current_password' => 'required_with:new_password|string',
//             'new_password' => 'nullable|string|min:6|confirmed',
//         ]);

//         if ($validation->fails()) {
//             return $this->error($validation->errors(), "Validation Error", 422);
//         }

//         // ✅ Update Name
//         if ($request->filled('name')) {
//             $user->name = $request->name;
//         }

//         // ✅ Update Email (optional)
//         if ($request->filled('email')) {
//             $user->email = $request->email;
//         }

//         // 🔐 Change Password
//         if ($request->filled('new_password')) {

//             // ❗ Check current password
//             if (!Hash::check($request->current_password, $user->password)) {
//                 return $this->error(null, "Current password is incorrect", 400);
//             }

//             // ✅ Save new password
//             $user->password = Hash::make($request->new_password);
//         }

//         $user->save();

//         return $this->success($user, "Update Saved successfully", 201);

//     } catch (\Exception $e) {
//         return $this->error($e, 'Failed to Update: ' . $e->getMessage(), 500);
//     }
// }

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
