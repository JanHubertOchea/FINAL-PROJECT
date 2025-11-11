<?php

namespace App\Http\Controllers;

use App\Models\AssistanceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssistanceRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            // Admin sees all requests
            $requests = AssistanceRequest::with('user')->latest()->paginate(10);
        } else {
            // Residents see only their own requests
            $requests = AssistanceRequest::where('user_id', $user->id)->latest()->paginate(10);
        }
        
        return view('assistance-requests.index', compact('requests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('assistance-requests.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'Pending';

        AssistanceRequest::create($validated);

        return redirect()->route('assistance-requests.index')
            ->with('success', 'Assistance request submitted successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AssistanceRequest $assistanceRequest)
    {
        // Check if user can view this request
        $user = Auth::user();
        if (!$user->isAdmin() && $assistanceRequest->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $assistanceRequest->load('user');
        return view('assistance-requests.show', compact('assistanceRequest'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AssistanceRequest $assistanceRequest)
    {
        // Only admin can edit requests
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        return view('assistance-requests.edit', compact('assistanceRequest'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AssistanceRequest $assistanceRequest)
    {
        // Only admin can update requests
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'status' => 'required|in:Pending,In Progress,Completed,Rejected',
            'admin_remarks' => 'nullable|string',
        ]);

        $assistanceRequest->update($validated);

        return redirect()->route('assistance-requests.show', $assistanceRequest)
            ->with('success', 'Request updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AssistanceRequest $assistanceRequest)
    {
        // Only admin can delete requests
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $assistanceRequest->delete();

        return redirect()->route('assistance-requests.index')
            ->with('success', 'Request deleted successfully.');
    }
}
