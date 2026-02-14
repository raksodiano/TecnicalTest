<?php

namespace App\Http\Controllers\Categories\Logic;

use Illuminate\Http\Request;
use App\Http\Requests\Categories\CreateFormRequest;
use App\Services\Categories\CategoriesServices;

class CategoriesLogic
{

    private $categoriesServices;

    public function __construct(CategoriesServices $categoriesServices) {
        $this->categoriesServices = $categoriesServices;
    }

    public function create(CreateFormRequest $request)
    {
        $categories = $this->categoriesServices->create($request);

        return response()->json($categories);
    }

    public function getAll(Request $request)
    {
        $categories = $this->categoriesServices->getAll($request);

        return response()->json($categories);
    }

    public function getList(Request $request)
    {
        $categories = $this->categoriesServices->getList($request);

        return response()->json($categories);
    }

    public function findOne(Request $request, $id)
    {
        $categories = $this->categoriesServices->findOne($request, $id);

        return response()->json($categories);
    }

    public function update(Request $request, $id)
    {
        $categories = $this->categoriesServices->update($request, $id);

        return response()->json($categories);
    }

    public function updateStatus(Request $request, $id)
    {
        $categories = $this->categoriesServices->update($request, $id);

        return response()->json($categories);
    }

    public function delete(Request $request, $id)
    {
        $categories = $this->categoriesServices->delete($request, $id);

        return response()->json($categories);
    }

}
