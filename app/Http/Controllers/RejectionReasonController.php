<?php

namespace App\Http\Controllers;

use App\Models\RejectionReason;
use Illuminate\Http\Request;

class RejectionReasonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reasons = RejectionReason::orderBy('id', 'ASC')->paginate(25);
        return view('reasons.list', compact('reasons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('reasons.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $validatedData = $request->validate(
            [
                'reason'     => 'required|string|max:255',
            ],
            [
                'reason.required' => 'Reason is required.',
            ]
        );

        // Insert Data
        RejectionReason::create([
            'reason'      => strip_tags($request->reason)
        ]);

        return redirect()
            ->route('rejection-reasons.index')
            ->withSuccess('Rejection reason created successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(RejectionReason $rejectionReason)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $reason = RejectionReason::findOrFail($id);

        return view('reasons.edit', compact('reason'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validation
        $validatedData = $request->validate(
            [
                'reason'     => 'required|string|max:255',
            ],
            [
                'reason.required' => 'Reason is required.',
            ]
        );

        try {
            $reason = RejectionReason::findOrFail($id);

            $reason->reason     = strip_tags($request->input('reason'));

            $reason->save();

            return redirect()
                ->route('rejection-reasons.index')
                ->withSuccess('Rejection reason updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors($e->getMessage());
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        RejectionReason::where('id', $id)->firstOrFail()->delete();

        return redirect()
            ->route('rejection-reasons.index')
            ->with('success', 'Rejection Reason deleted successfully.');
    }
}
