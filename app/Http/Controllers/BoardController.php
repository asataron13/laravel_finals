<?php

namespace App\Http\Controllers;

use App\Models\Board;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    public function index()
    {
        $boards = Board::latest()->get();
        return view('boards.index', compact('boards'));
    }

    public function show(Board $board)
    {
        $board->load('listings.user');
        return view('boards.show', compact('board'));
    }
}
