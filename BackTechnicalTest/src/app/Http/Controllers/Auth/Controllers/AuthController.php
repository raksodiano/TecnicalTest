<?php

namespace App\Http\Controllers\Auth\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\User\CreateFormRequest;
use App\Http\Controllers\Auth\Logic\AuthLogic;

class AuthController extends Controller
{

    /**
     * @var AuthLogic
     */
    private $userLogic;

    /**
     * AuthController constructor.
     *
     * @param AuthLogic $authLogic
     */
    public function __construct(AuthLogic $authLogic) {
        $this->middleware('auth:api', ['except' => ['register']]);
        $this->userLogic = $authLogic;
    }

    /**
     * Register a new user.
     *
     * @param CreateFormRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(CreateFormRequest $request)
    {
       return $this->userLogic->create($request);
    }

    /**
     * Logout the authenticated user.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
       return $this->userLogic->logout($request);
    }

     /**
     * Get the authenticated user.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me(Request $request)
    {
       return $this->userLogic->me($request);
    }
}
