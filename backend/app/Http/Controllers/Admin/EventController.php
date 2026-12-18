<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function edit()
    {
        $event = Event::with('categories')->firstOrFail();

        return view('admin.event.edit', compact('event'));
    }

    public function update(Request $request)
    {
        $event = Event::firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'event_date' => 'required|date',
            'start_time' => 'required|string',
            'location' => 'required|string',
            'location_map_url' => 'nullable|url',
            'registration_start' => 'required|date',
            'registration_end' => 'required|date',
            'rpc_start_date' => 'nullable|date',
            'rpc_end_date' => 'nullable|date',
            'rpc_location' => 'nullable|string',
            'rpc_rules' => 'nullable|string',
            'description' => 'nullable|string',
            'categories' => 'required|array',
            'categories.*.id' => 'required|exists:categories,id',
            'categories.*.price' => 'required|numeric|min:0',
            'categories.*.quota' => 'required|integer|min:1',
            'categories.*.bib_prefix' => 'required|string|max:10',
        ]);

        $event->update([
            'title' => $validated['title'],
            'event_date' => $validated['event_date'],
            'start_time' => $validated['start_time'],
            'location' => $validated['location'],
            'location_map_url' => $validated['location_map_url'],
            'registration_start' => $validated['registration_start'],
            'registration_end' => $validated['registration_end'],
            'rpc_start_date' => $validated['rpc_start_date'],
            'rpc_end_date' => $validated['rpc_end_date'],
            'rpc_location' => $validated['rpc_location'],
            'rpc_rules' => $validated['rpc_rules'],
            'description' => $validated['description'],
        ]);

        foreach ($validated['categories'] as $catData) {
            Category::where('id', $catData['id'])->update([
                'price' => $catData['price'],
                'quota' => $catData['quota'],
                'bib_prefix' => strtoupper($catData['bib_prefix']),
            ]);
        }

        return redirect()->route('admin.event.edit')->with('success', 'Pengaturan event dan kategori berhasil disimpan.');
    }
}
