<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// NOTE: We need to import the Request class to use it as a type hint.

abstract class QueryController extends Controller
{
    /**
     * Handles the submission of a user query, validating the input fields.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function submitQuery(Request $request)
    {
       // The validate method will automatically handle sending a response
       // back to the user with error messages if validation fails.
       $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
            'mobileNumber'=>'required|number|max:20',
            'studentId'=>'required|number|max:20',
       ]);

       // --- Placeholder for business logic ---
       // In a concrete (non-abstract) controller, you would typically save 
       // the $validatedData to the database here or trigger an email.
       // E.g., Query::create($validatedData);
       // -------------------------------------

       // Return a successful JSON response
       return response()->json([
           'message' => 'Query submitted and validated successfully.',
           'data' => $validatedData
       ], 200);
    }
}