<?php

namespace App\Http\Controllers;

use App\JobCategoryCard;
use Illuminate\Http\Request;

class JobBoardController extends Controller
{
    public function index()
    {
        $cards = JobCategoryCard::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('jobs.index', compact('cards'));
    }
}
