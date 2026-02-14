<?php

namespace App\Services\Post;

use App\Http\Requests\Post\CreateFormRequest;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;

class PostServices
{

    private $post;

    public function __construct(Post $post) {
        $this->post = $post;
    }

    public function findOne(Request $request, $id) {
        try {
            if (!Str::isUuid($id)) {
                throw new ModelNotFoundException();
            }
            return $this->post->with(['categories', 'user'])->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Post not found'], 404)
            );
        } catch (\Exception $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error finding post', 'error' => $e->getMessage()], 500)
            );
        }
    }

    public function getAll(Request $request)
    {
        try {

            $user = $request->user();

            return $this->post->with(['categories', 'user'])
            ->where(function ($query) use ($request) {
                $request->search ? $query->where('title', 'like', '%' . $request->search . '%')
                          ->orWhere('content', 'like', '%' . $request->search . '%')
                          ->orWhere('slug', 'like', '%' . $request->search . '%') : $query;
            })
            ->where(function ($query) use ($request) {
                $request->category_id ? $query->where('category_id', $request->category_id) : $query;
            })
            ->where(function ($query) use ($request) {
                $request->user_id ? $query->where('user_id', $request->user_id) : $query;
            })
            ->where(function ($query) use ($request) {
                $request->status ? $query->where('status', $request->status) : $query;
            })
            ->where(function ($query) use ($user) {
                $user->role !== 'ADMIN' ? $query->where('status', '!=', 'DRAFT')->orWhere('user_id', $user->id) : $query;
            })
            ->paginate($request->per_page ?? 10);
        } catch (\Exception $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error retrieving posts', 'error' => $e->getMessage()], 500)
            );
        }
    }

    public function create(CreateFormRequest $request)
    {
        try {
            return $this->post->create([
                'title' => $request->get('title'),
                'content' => $request->get('content'),
                'status' => $request->get('status'),
                'slug' => Str::slug($request->get('title'), '-'),
                'category_id' => $request->get('category_id'),
                'user_id' => $request->user()->id,
            ]);
        } catch (QueryException $e) {
             throw new HttpResponseException(
                response()->json(['message' => 'Error creating post', 'error' => $e->getMessage()], 422)
            );
        } catch (\Exception $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error creating post', 'error' => $e->getMessage()], 500)
            );
        }
    }

    public function update(Request $request, $id)
    {
        try {
            if (!Str::isUuid($id)) {
                throw new ModelNotFoundException();
            }
            return $this->post->findOrFail($id)->update($request->all());
        } catch (ModelNotFoundException $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Post not found'], 404)
            );
        } catch (QueryException $e) {
             throw new HttpResponseException(
                response()->json(['message' => 'Error updating post', 'error' => $e->getMessage()], 422)
            );
        } catch (\Exception $e) {
             throw new HttpResponseException(
                response()->json(['message' => 'Error updating post', 'error' => $e->getMessage()], 500)
            );
        }
    }

    public function delete(Request $request, $id)
    {
        try {
            if (!Str::isUuid($id)) {
                throw new ModelNotFoundException();
            }
            return $this->post->findOrFail($id)->delete();
        } catch (ModelNotFoundException $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Post not found'], 404)
            );
        } catch (\Exception $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error deleting post', 'error' => $e->getMessage()], 500)
            );
        }
    }

}
