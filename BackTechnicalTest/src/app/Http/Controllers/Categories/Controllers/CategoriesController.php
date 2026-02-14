<?php

namespace App\Http\Controllers\Categories\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Categories\CreateFormRequest;
use App\Http\Controllers\Categories\Logic\CategoriesLogic;

class CategoriesController extends Controller
{
    /**
     * @var CategoriesLogic
     */
    private $categoriesLogic;

    /**
     * CategoriesController constructor.
     *
     * @param CategoriesLogic $categoriesLogic
     */
    public function __construct(CategoriesLogic $categoriesLogic) {
        $this->middleware('auth:api');
        $this->categoriesLogic = $categoriesLogic;
    }
    
    /**
     * Create a new category.
     *
     * @param CreateFormRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function create(CreateFormRequest $request)
    {
        return $this->categoriesLogic->create($request);
    }
    
    /**
     * Retrieve all categories.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAll(Request $request)
    {
        return $this->categoriesLogic->getAll($request);
    }

    /**
     * Get list of categories.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getList(Request $request)
    {
        return $this->categoriesLogic->getList($request);
    }

    /**
     * Find a specific category by ID.
     *
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function findOne(Request $request, $id)
    {
        return $this->categoriesLogic->findOne($request, $id);
    }

    /**
     * Update a category.
     *
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        return $this->categoriesLogic->update($request, $id);
    }

    /**
     * Update a category status.
     *
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateStatus(Request $request, $id)
    {
        return $this->categoriesLogic->updateStatus($request, $id);
    }

    /**
     * Delete a category.
     *
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete(Request $request, $id)
    {
        return $this->categoriesLogic->delete($request, $id);
    }
}
