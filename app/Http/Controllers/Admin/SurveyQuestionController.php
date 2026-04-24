<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SurveyQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class SurveyQuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $questions = SurveyQuestion::all();
        $programs = ['LEAD', 'CLP', 'HOL']; // Assuming these are the fixed program types
        return view('admin.survey_questions.index', compact('questions', 'programs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $programs = ['LEAD', 'CLP', 'HOL'];
        
        // Debug: Check if view exists
        if (!View::exists('admin.survey_questions.create')) {
            dd('View file not found: admin.survey_questions.create');
        }
        
        return view('admin.survey_questions.create', compact('programs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'question_text' => 'required|string|max:255',
            'program_type' => 'required|string|in:LEAD,CLP,HOL',
        ]);

        SurveyQuestion::create($validated);

        return redirect()->route('admin.survey-questions.index')->with('success', 'Question added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SurveyQuestion $surveyQuestion)
    {
        // We might not need a dedicated show page, but keep it for resource routing consistency
        return view('admin.survey_questions.show', compact('surveyQuestion'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SurveyQuestion $surveyQuestion)
    {
        $programs = ['LEAD', 'CLP', 'HOL'];
        return view('admin.survey_questions.edit', compact('surveyQuestion', 'programs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SurveyQuestion $surveyQuestion)
    {
        $validated = $request->validate([
            'question_text' => 'required|string|max:255',
            'program_type' => 'required|string|in:LEAD,CLP,HOL',
        ]);

        $surveyQuestion->update($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.survey-questions.index')->with('success', 'Question updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SurveyQuestion $surveyQuestion)
    {
        $surveyQuestion->delete();

        return redirect()->route('admin.survey-questions.index')->with('success', 'Question deleted successfully.');
    }
}
