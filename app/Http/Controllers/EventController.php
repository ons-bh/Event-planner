<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::all();
        $categories = Category::all();

        return view('events.index', compact('events', 'categories'));
    }

    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'place' => 'required|string|max:255',
            'is_free' => 'required|boolean',
            'price' => 'nullable|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:active,archived',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // max 2MB
        ]);

        $data = $request->all();

        // Gérer l'upload de l'image
        // Upload via storage
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('events', 'public');
            // Cela crée : storage/app/public/events/xxxx.jpg

            $data['image'] = $path; // Ex: 'events/xxxx.jpg'
        }

        // Créer l'événement
        Event::create($data);

        return redirect()->route('admin.events.index')->with('success', 'Event created successfully!');
    }
}
