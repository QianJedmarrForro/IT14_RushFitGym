<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function __invoke(Request $request): Response
    {
        // Search and paging use form bodies to keep contact details out of access logs.
        $data = Validator::make($request->post(), [
            'search' => ['nullable', 'string', 'max:255'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ])->validate();
        $search = $data['search'] ?? '';
        $directory = User::query()
            ->select(['name', 'role', 'email', 'phone'])
            ->whereIn('role', ['coach', 'member'])
            ->orderBy('name')->orderBy('id');

        if ($search !== '') {
            $directory->where(function ($query) use ($search) {
                $query->whereLike('name', "%{$search}%")
                    ->orWhereLike('email', "%{$search}%")
                    ->orWhereLike('phone', "%{$search}%");
            });
        }

        try {
            $contacts = $directory->paginate(20, page: $data['page'] ?? 1);
        } catch (QueryException) {
            // Query exception messages can contain the supplied email or phone number.
            abort(503, 'The contact directory is temporarily unavailable.');
        }

        return response()->view('admin.contact', compact('contacts', 'search'))
            ->header('Cache-Control', 'private, no-store');
    }
}
