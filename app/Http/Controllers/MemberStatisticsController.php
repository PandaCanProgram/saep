<?php

namespace App\Http\Controllers;

use App\Models\MemberSector;
use Illuminate\View\View;

class MemberStatisticsController extends Controller
{
    public function __invoke(): View
    {
        $sectors = MemberSector::query()->orderBy('sort_order')->orderBy('name')->get();

        return view('members', ['sectors' => $sectors, 'totalActiveMembers' => (int) $sectors->sum('active_count')]);
    }
}
