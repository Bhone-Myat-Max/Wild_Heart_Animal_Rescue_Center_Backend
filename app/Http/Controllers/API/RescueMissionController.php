<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\RescueMissionRequest;
use App\Http\Resources\RescueMissionResource;
use App\Models\RescueMission;
use Illuminate\Http\Request;

class RescueMissionController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = RescueMission::get();

        // if ($data->isEmpty()) {
        //     return $this->error("RescueMissions not found", [], 404);
        // }

        $result = RescueMissionResource::collection($data);

        return $this->success($result, "RescueMissions data show successfully", 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RescueMissionRequest $request)
    {
        // dd($request);
        if ($request->hasFile('image_url')) {
            $imageName = time() . '.' . $request->image_url->extension();

            $request->image_url->move(public_path('RescueMissionImages'), $imageName);
        }
        // dd($imageName);

        $data = RescueMission::create([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'target_amount' => $request->target_amount,
            'image_url' => $imageName,
        ]);

        // if ($data->fails()) {
        //     return $this->error("RescueMission create Fail", $data->errors(), 500);
        // }
        return $this->success($data, "RescueMission Create Success", 200);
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
    public function update(RescueMissionRequest $request, string $id)
    {


        $mission = RescueMission::findOrFail($id);


        $data = $request->only(['title', 'description', 'category', 'target_amount']);

        if ($request->hasFile('image_url')) {
            $imageName = time() . '.' . $request->image_url->extension();
            $request->image_url->move(public_path('RescueMissionImages'), $imageName);

            $data['image_url'] = $imageName;

        }

        // 4. Perform the Update
        $mission->update($data);

        return $this->success($mission, "RescueMission Updated Successfully", 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = RescueMission::find($id);
        $data->delete();
        return $this->success($data, 'Successfully Delete RescueMission data ', 200);
    }
}
