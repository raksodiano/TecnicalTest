<?php

namespace App\Http\Controllers\Post\Logic;

use Illuminate\Http\Request;
use App\Http\Requests\Post\CreateFormRequest;
use App\Services\Post\PostServices;

class PostLogic
{

    private $postServices;

    public function __construct(PostServices $postServices) {
        $this->postServices = $postServices;
    }

    public function create(CreateFormRequest $request)
    {
        $post = $this->postServices->create($request);
        $post = $this->postServices->findOne($request, $post->id);

        return response()->json($post);
    }

    public function getAll(Request $request)
    {
        $posts = $this->postServices->getAll($request);

        return response()->json($posts);
    }

    public function findOne(Request $request, $id)
    {
        $post = $this->postServices->findOne($request, $id);

        return response()->json($post);
    }

    public function update(Request $request, $id)
    {
        $this->postServices->update($request, $id);
        $post = $this->postServices->findOne($request, $id);

        return response()->json($post);
    }

    public function updateStatus(Request $request, $id)
    {
        $this->postServices->update($request, $id);
        $post = $this->postServices->findOne($request, $id);

        return response()->json($post);
    }

    public function delete(Request $request, $id)
    {
        $post = $this->postServices->delete($request, $id);

        return response()->json($post);
    }

}
