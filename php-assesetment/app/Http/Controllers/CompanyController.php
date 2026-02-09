<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    //
      public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'industry' => 'nullable|string',
            'location' => 'nullable|string',
        ]);

        $company = Company::create([
            'user_id' => $request->user()->id, // link to authenticated user
            'name' => $request->name,
            'industry' => $request->industry,
            'location' => $request->location,
        ]);

        return response()->json([
            'status' => true,
            'data' => $company
        ], 201);
    }
}
