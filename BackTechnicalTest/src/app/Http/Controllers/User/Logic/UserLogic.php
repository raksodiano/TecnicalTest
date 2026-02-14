<?php

namespace App\Http\Controllers\User\Logic;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\User\CreateFormRequest;
use App\Services\User\UserServices;

class UserLogic
{

    private $userServices;

    public function __construct(UserServices $userServices) {
        $this->userServices = $userServices;
    }

    public function create(CreateFormRequest $request)
    {
        $user = $this->userServices->create($request);

        return response()->json($user);
    }

    public function getAll(Request $request)
    {
        $users = $this->userServices->getAll($request);

        return response()->json($users);
    }

    public function getList(Request $request)
    {
        $users = $this->userServices->getList($request);

        return response()->json($users);
    }

    public function findOne(Request $request, $id)
    {
        $user = $this->userServices->findOne($request, $id);

        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        $this->userServices->update($request, $id);
        $user = $this->userServices->findOne($request, $id);

        return response()->json($user);
    }

    public function updateUser(Request $request, $id)
    {
        $this->userServices->updateStatus($request, $id);
        $user = $this->userServices->findOne($request, $id);

        return response()->json($user);
    }

    public function delete(Request $request, $id)
    {
        $user = $this->userServices->delete($request, $id);

        return response()->json($user);
    }

}
