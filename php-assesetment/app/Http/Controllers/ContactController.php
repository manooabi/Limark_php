<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    //
     // Add a contact to a company
    public function store(Request $request, Company $company)
    {
        
        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'nullable|string',
            'email' => 'required|email',
            'title' => 'nullable|string',
        ]);

        $contact = $company->contacts()->create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'title' => $request->title,
        ]);

        return response()->json([
            'status' => true,
            'data' => $contact
        ], 201);
    }

    // List contacts with filters, search, pagination
    public function index(Request $request, Company $company)
    {
            // 🔒 Ensure the authenticated user owns this company
        if ($company->user_id !== $request->user()->id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized access to this company'
            ], 403);
        }
        $query = $company->contacts();

        // Filters
        if ($request->has('title')) {
            $query->where('title', $request->title);
        }

        if ($request->has('seniority')) {
            $query->where('title', 'LIKE', '%' . $request->seniority . '%');
        }

        // Search
        if ($request->has('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%$search%")
                  ->orWhere('last_name', 'LIKE', "%$search%")
                  ->orWhere('email', 'LIKE', "%$search%");
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 10);
        $contacts = $query->paginate($perPage);

        return response()->json([
            'status' => true,
            'data' => $contacts
        ], 200);
    }
}
