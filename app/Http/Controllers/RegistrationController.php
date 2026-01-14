<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class RegistrationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Personal Info
            'firstname' => 'required|string|max:255',
            'middlename' => 'nullable|string|max:255',
            'lastname' => 'required|string|max:255',
            'suffix' => 'nullable|string|max:50',
            'birthdate' => 'required|date',
            'gender' => 'required|string',
            'civilstatus' => 'required|string',

            // Address
            'country' => 'required|string',
            'regionOfOrigin' => 'required|string',
            'municipalityCity' => 'required|string',

            // Highschool
            'highschool' => 'required|string',
            'yearGraduatedHS' => 'required|integer',

            // Undergraduate
            'department' => 'required|string',
            'degree' => 'required|string',
            'major' => 'required|string',
            'otherMajor' => 'nullable|string',
            'yearGraduated' => 'required|integer',

            // Master
            'master' => 'nullable|string',
            'mastmajor' => 'nullable|string',
            'othermastMajor' => 'nullable|string',
            'mastyearGraduated' => 'nullable|integer',

            // Doctorate
            'doctorate' => 'nullable|string',
            'doctmajor' => 'nullable|string',
            'otherdoctMajor' => 'nullable|string',
            'doctyearGraduated' => 'nullable|integer',

            // Non-degree
            'nondegree' => 'nullable|string',
            'nondegreeyearGraduated' => 'nullable|integer',

            // Educational background
            'honorORaward' => 'nullable|string',
            'proExam' => 'nullable|string',
            'proExamyear' => 'nullable|integer',
            'proExamreason' => 'nullable|string',
            'trainingcount' => 'nullable|integer',

            // Comments & suggestions
            'curriculum' => 'nullable|string',
            'employability' => 'nullable|string',
            'facilities_experience' => 'nullable|string',
            'facilities_comments' => 'nullable|string',
        ]);


        // Redirect to login with success message
        return redirect()->route('login')->with('success', 'Registration successful! Please login.');
    }
}
