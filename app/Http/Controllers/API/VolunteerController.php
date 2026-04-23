<?php

namespace App\Http\Controllers\API;

use App\Models\Volunteer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\VolunteerResource;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\API\BaseController;
use App\Repositories\Volunteer\VolunteerRepositoryInterface;

class VolunteerController extends BaseController
{
    protected $VolunteerRepository;

    public function __construct(VolunteerRepositoryInterface $VolunteerRepository)
        {
            $this->VolunteerRepository = $VolunteerRepository;
        }

    public function acceptedVolunteer()
    {
        $volunteerdata = $this->VolunteerRepository->acceptVolunteer();
        $result = VolunteerResource::collection($volunteerdata);
        return $this->success($result, 'Volunteer data success', 200, count($result));

    }

    public function pendingVolunteer()
    {
        $volunteerdata = $this->VolunteerRepository->pendingVolunteer();
        $result = VolunteerResource::collection($volunteerdata);
        return $this->success($result, 'Volunteer data success', 200, count($volunteerdata));

    }

    public function index()
    {
        $volunteerdata = Volunteer::get();
        $result = VolunteerResource::collection($volunteerdata);
        return $this->success($result, 'Volunteer data success', 200, count($volunteerdata));

    }

    public function store(Request $request)
    {


        $validation = Validator::make($request->all(), [
            'name' => 'required|string',
            'skill' => 'required|string',
            'availability' => 'required|string',
            'phone' => 'required|string',
            'image' => 'required'
        ]);

        if ($validation->fails()) {
            return $this->error("Validation Error", $validation->errors(), 422);
        }
         if ($request->hasFile('image'))
        {
            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(public_path('VolunteerImage'), $imageName);

        }
        // dd($imageName);

        $Volunteer = Volunteer::create(
        [
            'name' => $request->name,
            'skill' => $request->skill,
            'availability' => $request->availability,
            'phone' => $request->phone,
            'image' =>$imageName,
        ]);


        return $this->success($Volunteer, "Volunteer updated successfully", 200);

    }


    public function show(string $id)
    {
         $volunteerdata = Volunteer::find($id);
        return $this->success($volunteerdata, 'Successfully show Volunteer data ', 200);



    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)

    {

        $Volunteer = $this->VolunteerRepository->show($id);
        if (!$Volunteer) {
            return $this->error("Volunteer not found", [], 404);
        }
        $validation = Validator::make($request->all(), [
            'name' => 'required|string',
            'skill' => 'required|string',
            'availability' => 'required|string',
            'phone' => 'required',
            'status' => 'required',
        ]);

        if ($validation->fails()) {
            return $this->error("Validation Error", $validation->errors(), 422);
        }
        $Volunteer->update([
            'name' => $request->name ?? $Volunteer->name,
            'skill' => $request->skill ?? $Volunteer->skill,
            'availability' => $request->availability ?? $Volunteer->availability,
            'phone' => $request->phone ?? $Volunteer->phone,
            'status' =>$request->status ?? $Volunteer->status,
        ]);


        return $this->success($Volunteer, "Volunteer updated successfully", 200);
    }

    

    /**
     * Remove the specified resource from storage.
     */
    public function delete(string $id)
    {

        $volunteerdata = $this->VolunteerRepository->show($id);
        $volunteerdata->delete();
        return $this->success($volunteerdata, 'Successfully Delete Volunteer data ', 200);

    }

    public function statusUpdate(Request $request, string $id)

    {

        $Volunteer = $this->VolunteerRepository->show($id);
        if (!$Volunteer) {
            return $this->error("Volunteer not found", [], 404);
        }
        $validation = Validator::make($request->all(), [
            'status' => 'required',
        ]);

        if ($validation->fails()) {
            return $this->error("Validation Error", $validation->errors(), 422);
        }
        $Volunteer->update([
            'name' => $request->name ?? $Volunteer->name,
            'skill' => $request->skill ?? $Volunteer->skill,
            'availability' => $request->availability ?? $Volunteer->availability,
            'phone' => $request->phone ?? $Volunteer->phone,
            'status' =>$request->status ?? $Volunteer->status,
        ]);


        return $this->success($Volunteer, "Volunteer updated successfully", 200);
    }
}
