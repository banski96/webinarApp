<?php

namespace App\Http\Controllers;

use App\Models\Webinar;
use Illuminate\Http\Request;

class WebinarController extends Controller
{
    public function index()
    {
        $webinars = Webinar::with('event')->get();
        return view('webinars.index', compact('webinars'));
    }

    /**
     * Show the form for creating a new webinar.
     */
    public function create()
    {
        return view('webinars.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(  // This validate the request
            [
                'name' => 'required|string',
                'description' => 'required|string',
                'start_time' => 'required|date',
                'end_time' => 'required|date'
            ]
        );
        $webinar = Webinar::create(  // This creates the validated request
            [
                'name' => $validated['name'],
                'description' => $validated['description'],
            ]
        );
        $webinar->event()->create(
            [
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
            ]
        );

        return redirect()->route('webinars.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the webinar.
     */
    public function edit(Webinar $webinar)
    {
        $webinar->load('event');
        return view('webinars.edit', compact('webinar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Webinar $webinar)
    {
        $validated = $request->validate(
            [
                'name' => 'required|string',
                'description' => 'required|string',
                'start_time' => 'required|date',
                'end_time' => 'required|date',
            ]
        );
        $webinar->update(
            [
                'name' => $validated['name'],
                'description' => $validated['description'],
            ]
        );
        $webinar->event()->update(
            [
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
            ]
        );

        return redirect()->route('webinars.index');
    }

    /**
     * Remove the webinar.
     */
    public function destroy(Webinar $webinar)
    {
        $webinar->delete();
        return redirect()->route('webinar.index');
    }
}
