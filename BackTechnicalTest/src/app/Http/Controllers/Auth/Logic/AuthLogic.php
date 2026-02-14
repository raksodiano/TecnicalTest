<?php

namespace App\Http\Controllers\Auth\Logic;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\User\CreateFormRequest;
use App\Services\User\UserServices;

class AuthLogic
{

    /**
     * @var UserServices
     */
    private $userServices;

    /**
     * AuthLogic constructor.
     *
     * @param UserServices $userServices
     */
    public function __construct(UserServices $userServices) {
        $this->userServices = $userServices;
    }

    /**
     * Handle user registration.
     *
     * @param CreateFormRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function create(CreateFormRequest $request)
    {
        $user = $this->userServices->create($request);

        return response()->json($user);
    }

    /**
     * Handle user logout.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        $request->user()->token()->revoke();

        return response()->json([
            'message' => 'Sesión cerrada correctamente'
        ]);
    }

    /**
     * Get the authenticated user.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}
