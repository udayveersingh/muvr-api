<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrustStat;
use Illuminate\Http\Request;

class StatController extends Controller
{
    //
    public function index()
    {
        return TrustStat::orderBy('sort_order')
            ->get(['value', 'label']);
    }
}
