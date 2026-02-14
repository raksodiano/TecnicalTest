<?php

namespace App\Http\Controllers\Post\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Post\Logic\PostLogic;
use App\Http\Requests\Post\CreateFormRequest;

class PostController extends Controller
{

    /**
     * @var PostLogic
     */
    private $postLogic;

    /**
     * PostController constructor.
     *
     * @param PostLogic $postLogic
     */
    public function __construct(PostLogic $postLogic) {
        $this->middleware('auth:api');
        $this->postLogic = $postLogic;
    }

    /**
     * Create a new post.
     *
     * @param CreateFormRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function create(CreateFormRequest $request)
    {
        return $this->postLogic->create($request);
    }

    /**
     * Retrieve all posts.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAll(Request $request)
    {
        return $this->postLogic->getAll($request);
    }

    /**
     * Find a specific post by ID.
     *
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function findOne(Request $request, $id)
    {
        return $this->postLogic->findOne($request, $id);
    }

    /**
     * Update a post.
     *
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        return $this->postLogic->update($request, $id);
    }

    /**
     * Update a post status.
     *
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateStatus(Request $request, $id)
    {
        return $this->postLogic->updateStatus($request, $id);
    }

    /**
     * Delete a post.
     *
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete(Request $request, $id)
    {
        return $this->postLogic->delete($request, $id);
    }
}
