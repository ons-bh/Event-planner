<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminEventController extends Controller
{
    public function index()
    {
        $events = Event::with('category')->latest()->get();

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.events.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'place' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'is_free' => 'required|in:0,1',
            'price' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,archived',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);
        $validated['created_by'] = Auth::id();

        // Convert is_free to boolean
        $validated['is_free'] = (bool) $request->is_free;

        // Set price to 0 if free
        if ($validated['is_free']) {
            $validated['price'] = 0;
        }

        // Upload via storage
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('events', 'public');
            // Cela crée : storage/app/public/events/xxxx.jpg

            $data['image'] = $path; // Ex: 'events/xxxx.jpg'
        }
        // Create event
        Event::create($validated);

        return redirect()->route('admin.events.index')
            ->with('success', 'Événement créé avec succès.');
    }

    public function show(Event $event)
    {
        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $categories = Category::all();

        return view('admin.events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event)
    {
        // Validation
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'place' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'is_free' => 'required|in:0,1',
            'price' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,archived',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Convert is_free to boolean
        $validated['is_free'] = (bool) $request->is_free;

        // Set price to 0 if free
        if ($validated['is_free']) {
            $validated['price'] = 0;
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        // Update event
        $event->update($validated);

        return redirect()->route('admin.events.index')
            ->with('success', 'Événement mis à jour avec succès.');
    }

    public function destroy(Event $event)
    {
        // Delete image if exists
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Événement supprimé avec succès.');
    }
}
