<?php

namespace App\Http\Controllers;

use App\Models\CourtRoom;
use Illuminate\Http\Request;

class CourtRoomController extends Controller
{
    // Show all rooms
    public function index()
    {
        $filters = session('courtrooms_filters', []);
        $q = isset($filters['q']) ? substr(trim((string) $filters['q']), 0, 200) : '';
        $room_name = isset($filters['room_name']) ? substr(trim((string) $filters['room_name']), 0, 200) : '';
        $location = isset($filters['location']) ? substr(trim((string) $filters['location']), 0, 200) : '';

        $query = CourtRoom::query();
        if ($q) {
            $query->where(function($q2) use ($q) {
                $q2->where('room_name', 'like', "%{$q}%")
                   ->orWhere('location', 'like', "%{$q}%")
                   ->orWhere('description', 'like', "%{$q}%");
            });
        }
        if ($room_name) {
            $query->where('room_name', 'like', "%{$room_name}%");
        }
        if ($location) {
            $query->where('location', 'like', "%{$location}%");
        }

    // Use the actual DB primary key 'id' for ordering (model provides room_id accessor)
    $rooms = $query->orderBy('id', 'asc')->paginate(15);
        return view('courtrooms.index', compact('rooms'));
    }

    /**
     * Handle POST search to keep terms out of the URL.
     */
    public function search(Request $request)
    {
        $data = $request->validate([
            'q' => 'nullable|string|max:200',
            'room_name' => 'nullable|string|max:200',
            'location' => 'nullable|string|max:200',
        ]);

        $filters = [
            'q' => isset($data['q']) ? strip_tags($data['q']) : null,
            'room_name' => isset($data['room_name']) ? strip_tags($data['room_name']) : null,
            'location' => isset($data['location']) ? strip_tags($data['location']) : null,
        ];

        session(['courtrooms_filters' => $filters]);
        return redirect()->route('courtrooms.index');
    }

    public function clearFilters(Request $request)
    {
        session()->forget('courtrooms_filters');
        return redirect()->route('courtrooms.index');
    }

    // Store a new room
    public function store(Request $request)
    {
        $request->validate([
            'room_name' => 'required',
            // location will be derived server-side from room_name
        ]);

        // server-side mapping to ensure trusted location value
        $mapping = [
            'room1' => 'first_door',
            'room2' => 'second_door',
            'room3' => 'third_door',
        ];
        $roomName = $request->room_name;
        $location = $mapping[$roomName] ?? ($request->location ?? null);

        CourtRoom::create([
            'room_name' => $request->room_name,
            'location' => $location,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->back()->with('success', 'Court room added successfully!');
    }

    // Show a single room
    public function show($id)
    {
        $room = CourtRoom::findOrFail($id);
        return response()->json($room);
    }

    // Update a room
    public function update(Request $request, $id)
    {
        $room = CourtRoom::findOrFail($id);

        $request->validate([
            'room_name' => 'required',
        ]);

        // server-side mapping to ensure trusted location value
        $mapping = [
            'room1' => 'first_door',
            'room2' => 'second_door',
            'room3' => 'third_door',
        ];
        $roomName = $request->room_name;
        $location = $mapping[$roomName] ?? ($request->location ?? null);

        $room->update([
            'room_name' => $request->room_name,
            'location' => $location,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

    // Redirect to the index page after successful update
    return redirect()->route('courtrooms.index')->with('success', 'Court room updated successfully!');
    }

    // Delete a room
    public function destroy($id)
    {
        $room = CourtRoom::findOrFail($id);
        $room->delete();

        return redirect()->back()->with('success', 'Court room deleted successfully!');
    }
}
