<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MemberSectorRequest;
use App\Models\MemberSector;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MemberSectorController extends Controller
{
    public function index(): View
    {
        return view('admin.member-sectors.index', [
            'sectors' => MemberSector::query()->orderBy('sort_order')->orderBy('name')->paginate(15),
            'totalActiveMembers' => (int) MemberSector::query()->sum('active_count'),
        ]);
    }

    public function create(): View
    {
        return view('admin.member-sectors.form', ['memberSector' => new MemberSector(['active_count' => 0, 'sort_order' => 0])]);
    }

    public function store(MemberSectorRequest $request): RedirectResponse
    {
        $memberSector = MemberSector::create($request->validated());

        return redirect()->route('admin.member-sectors.edit', $memberSector)->with('status', 'Work sector added.');
    }

    public function edit(MemberSector $memberSector): View
    {
        return view('admin.member-sectors.form', compact('memberSector'));
    }

    public function update(MemberSectorRequest $request, MemberSector $memberSector): RedirectResponse
    {
        $memberSector->update($request->validated());

        return redirect()->route('admin.member-sectors.edit', $memberSector)->with('status', 'Member statistics updated.');
    }

    public function destroy(MemberSector $memberSector): RedirectResponse
    {
        $memberSector->delete();

        return redirect()->route('admin.member-sectors.index')->with('status', 'Work sector deleted.');
    }
}
