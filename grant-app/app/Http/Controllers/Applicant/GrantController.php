<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Grant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GrantController extends Controller
{
    /**
     * Display a listing of available grants.
     */
    public function index(): View
    {
        $grants = Grant::active()
            ->orderBy('deadline', 'asc')
            ->paginate(12);

        return view('applicant.grants.index', compact('grants'));
    }

    /**
     * Display the specified grant.
     */
    public function show(Grant $grant): View
    {
        // Check if grant is active and within deadline
        if (!$grant->isActive()) {
            abort(404, 'This grant is no longer available');
        }

        return view('applicant.grants.show', compact('grant'));
    }
}