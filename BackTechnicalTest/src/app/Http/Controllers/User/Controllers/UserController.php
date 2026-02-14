<?php

namespace App\Http\Controllers\User\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\User\Logic\UserLogic;
use App\Http\Requests\User\CreateFormRequest;

class UserController extends Controller
{

    /**
     * @var UserLogic
     */
    private $userLogic;

    /**
     * UserController constructor.
     *
     * @param UserLogic $userLogic
     */
    public function __construct(UserLogic $userLogic) {
        $this->userLogic = $userLogic;
    }

    /**
     * Create a new user.
     *
     * @param CreateFormRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function create(CreateFormRequest $request)
    {
        return $this->userLogic->create($request);
    }

    /**
     * Retrieve all users.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAll(Request $request)
    {
        return $this->userLogic->getAll($request);
    }

     /**
     * Retrieve all users.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getList(Request $request)
    {
        return $this->userLogic->getList($request);
    }


    /**
     * Find a specific user by ID.
     *
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function findOne(Request $request, $id)
    {
        return $this->userLogic->findOne($request, $id);
    }

    /**
     * Update a user.
     *
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        return $this->userLogic->update($request, $id);
    }

    /**
     * Update a user using user id.
     *
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateUser(Request $request, $id)
    {
        return $this->userLogic->updateUser($request, $id);
    }

    /**
     * Delete a user.
     *
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete(Request $request, $id)
    {
        return $this->userLogic->delete($request, $id);
    }

}
