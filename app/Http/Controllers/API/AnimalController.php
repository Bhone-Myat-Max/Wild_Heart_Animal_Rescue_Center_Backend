<?php

namespace App\Http\Controllers\API;

use App\Models\Animal;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\AnimalResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AnimalController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $animal = Animal::with('rescue')->get();
        // if (!$animal) {
        //     return $this->error("donation not found", [], 404);
        // }
        $result = AnimalResource::collection($animal);
        return $this->success($result, "animal data Show successfully", 201);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validation = Validator::make($request->all(), [

            'species' => 'required|string',
            'gender' => 'required|string',
            'estimated_age' => 'required|string',
            'health_status' => 'required|string',
            'rescue_id' => 'required|numeric',
            'current_status' => [
                'required',
                Rule::in(['rescued', 'under_treatment', 'adopted'])
            ],
            'image' => 'required',
        ]);

        if ($validation->fails()) {
            return $this->error("Validation Error", $validation->errors(), 422);
        }

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(public_path('AnimalImages'), $imageName);
        }

        $animal = Animal::create(
            [

                'species' => $request->species,
                'gender' => $request->gender,
                'estimated_age' => $request->estimated_age,
                'health_status' => $request->health_status,
                'rescue_id' => $request->rescue_id,
                'current_status' => $request->current_status,
                'image' => $imageName,
            ]
        );

        return $this->success($animal, "rescueCase updated successfully", 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $animal = Animal::find($id);
        $result = new AnimalResource($animal);
        return $this->success($animal, "Each Animal data Show successfully", 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $animal = Animal::find($id);
        if (!$animal) {
            return $this->error("animal not found", [], 404);
        }
        $validation = Validator::make($request->all(), [
            'tagcode' => 'required|string',
            'species' => 'required|string',
            'gender' => 'required|string',
            'estimated_age' => 'required|string',
            'health_status' => 'required|string',
            'rescue_id' => 'required|numeric',
            'current_status' => 'required|string',
            // 'image' => 'required',
        ]);

        if ($validation->fails()) {
            return $this->error("Validation Error", $validation->errors(), 422);
        }
        $animal->update([
            'tagcode' => $request->tagcode,
            'species' => $request->species,
            'gender' => $request->gender,
            'estimated_age' => $request->estimated_age,
            'health_status' => $request->health_status,
            'rescue_id' => $request->rescue_id,
            'current_status' => $request->current_status,
            // 'image' =>$imageName,
        ]);


        return $this->success($animal, "rescueCase updated successfully", 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $animal = Animal::find($id);
        $animal->delete();
        return $this->success($animal, 'Successfully Delete rescueCase data ', 200);
    }
}
