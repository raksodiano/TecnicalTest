<?php

namespace App\Services\Categories;

use Illuminate\Http\Request;
use App\Models\Categories;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;

class CategoriesServices
{

    private $categories;

    public function __construct(Categories $categories) {
        $this->categories = $categories;
    }

    public function findOne(Request $request, $id) {
        try {
            if (!Str::isUuid($id)) {
                throw new ModelNotFoundException();
            }
            return $this->categories->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Category not found'], 404)
            );
        } catch (\Exception $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error finding category', 'error' => $e->getMessage()], 500)
            );
        }
    }

    public function getAll(Request $request)
    {
        try {
            return $this->categories->where(function ($query) use ($request) {
                if ($request->search) {
                    $term = '%' . $request->search . '%';
                    $query->where('name', 'like', $term)
                          ->orWhere('label', 'like', $term)
                          ->orWhere('slug', 'like', $term)
                          ->orWhere('description', 'like', $term);
                } else if ($request->status) {
                    $query->where('status', $request->status);
                }
            })->paginate($request->per_page ?? 10);
        } catch (\Exception $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error retrieving categories', 'error' => $e->getMessage()], 500)
            );
        }
    }


    public function getList(Request $request)
    {
        try {
            return $this->categories->where('status', 'ENABLED')->get(['id','label']);
        } catch (\Exception $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error retrieving categories list', 'error' => $e->getMessage()], 500)
            );
        }
    }

    public function create(Request $request)
    {
        try {
            return $this->categories->create([
                'name' => $request->get('name'),
                'label' => $request->get('label'),
                'slug' => Str::slug($request->get('name'), '-'),
                'description' => $request->get('description')
            ]);
        } catch (QueryException $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error creating category', 'error' => $e->getMessage()], 422)
            );
        } catch (\Exception $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error creating category', 'error' => $e->getMessage()], 500)
            );
        }
    }

    public function update(Request $request, $id)
    {
        try {
            if (!Str::isUuid($id)) {
                throw new ModelNotFoundException();
            }
            return $this->categories->findOrFail($id)->update($request->all());
        } catch (ModelNotFoundException $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Category not found'], 404)
            );
        } catch (QueryException $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error updating category', 'error' => $e->getMessage()], 422)
            );
        } catch (\Exception $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error updating category', 'error' => $e->getMessage()], 500)
            );
        }
    }

    public function delete(Request $request, $id)
    {
        try {
            if (!Str::isUuid($id)) {
                throw new ModelNotFoundException();
            }
            return $this->categories->findOrFail($id)->delete();
        } catch (ModelNotFoundException $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Category not found'], 404)
            );
        } catch (\Exception $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error deleting category', 'error' => $e->getMessage()], 500)
            );
        }
    }

}
