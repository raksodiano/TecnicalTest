<?php

namespace App\Services\User;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserServices
{
    private $user;

    public function __construct(User $user) {
        $this->user = $user;
    }

    public function findOne(Request $request, $id) {
        try {
            if (!Str::isUuid($id)) {
                throw new ModelNotFoundException();
            }
            return $this->user->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'User not found'], 404)
            );
        } catch (\Exception $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error finding user', 'error' => $e->getMessage()], 500)
            );
        }
    }

    public function getAll(Request $request)
    {
        try {
            return $this->user->where(function ($query) use ($request) {
                if ($request->search) {
                    $term = '%' . $request->search . '%';
                    $query->where('name', 'like', $term)
                          ->orWhere('email', 'like', $term);
                }
            })
            ->where('role', $request->role)
            ->paginate($request->per_page ?? 10);
        } catch (\Exception $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error retrieving users', 'error' => $e->getMessage()], 500)
            );
        }
    }

    public function getList(Request $request)
    {
        try {
            return $this->user->where('role', $request->role)->get(['id', 'name']);
        } catch (\Exception $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error retrieving users', 'error' => $e->getMessage()], 500)
            );
        }
    }

    public function create(Request $request)
    {
        try {
            return $this->user->create([
                'name' => $request->get('name'),
                'email' => $request->get('email'),
                'password' => Hash::make($request->get('password')),
            ]);
        } catch (QueryException $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error creating user', 'error' => $e->getMessage()], 422)
            );
        } catch (\Exception $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error creating user', 'error' => $e->getMessage()], 500)
            );
        }
    }

    public function update(Request $request, $id)
    {
        try {
            if (!Str::isUuid($id)) {
                throw new ModelNotFoundException();
            }
            return $this->user->findOrFail($id)->update($request->all());
        } catch (ModelNotFoundException $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'User not found'], 404)
            );
        } catch (QueryException $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error updating user', 'error' => $e->getMessage()], 422)
            );
        } catch (\Exception $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error updating user', 'error' => $e->getMessage()], 500)
            );
        }
    }

    public function delete(Request $request, $id)
    {
        try {
            if (!Str::isUuid($id)) {
                throw new ModelNotFoundException();
            }
            return $this->user->findOrFail($id)->delete();
        } catch (ModelNotFoundException $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'User not found'], 404)
            );
        } catch (\Exception $e) {
            throw new HttpResponseException(
                response()->json(['message' => 'Error deleting user', 'error' => $e->getMessage()], 500)
            );
        }
    }

}
