<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Board;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;

class ListingController extends Controller
{
    public function index()
    {
        // If the listings table hasn't been migrated yet, return an empty paginator
        if (!Schema::hasTable('listings')) {
            $listings = new LengthAwarePaginator([], 0, 10, 1, [
                'path' => request()->url(),
                'query' => request()->query(),
            ]);

            return view('listings.index', compact('listings'));
        }

        $listings = Listing::with(['board','user'])->latest()->paginate(10);
        return view('listings.index', compact('listings'));
    }

    public function create()
    {
        // handle case where boards table doesn't exist yet
        if (!Schema::hasTable('boards')) {
            $boards = collect();
            return view('listings.create', compact('boards'));
        }

        $boards = Board::orderBy('name')->get();
        return view('listings.create', compact('boards'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'condition' => 'required|string',
            'board_id' => 'required|exists:boards,id',
        ]);

        $data['user_id'] = auth()->id() ?? 1; // use test user if not logged in

        Listing::create($data);

        return redirect()->route('listings.index')->with('success', 'Listing created');
    }

    public function show(Listing $listing)
    {
        $listing->load(['board','user']);
        return view('listings.show', compact('listing'));
    }

    public function edit(Listing $listing)
    {
        $boards = Board::orderBy('name')->get();
        return view('listings.edit', compact('listing','boards'));
    }

    public function update(Request $request, Listing $listing)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'condition' => 'required|string',
            'board_id' => 'required|exists:boards,id',
        ]);

        $listing->update($data);

        return redirect()->route('listings.show', $listing)->with('success', 'Listing updated');
    }

    public function destroy(Listing $listing)
    {
        $listing->delete();
        return redirect()->route('listings.index')->with('success','Listing deleted');
    }
}
