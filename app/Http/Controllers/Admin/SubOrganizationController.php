<?php

namespace App\Http\Controllers\Admin;

use App\ContentImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SubOrganizationRequest;
use App\Models\SubOrganization;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubOrganizationController extends Controller
{
    public function index(): View
    {
        return view('admin.sub-organizations.index', ['organizations' => SubOrganization::ordered()->withCount('officers')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.sub-organizations.form', ['subOrganization' => new SubOrganization(['type' => 'Overseas organization', 'sort_order' => 0, 'is_visible' => true, 'social_links' => []])]);
    }

    public function store(SubOrganizationRequest $request): RedirectResponse
    {
        $subOrganization = SubOrganization::create($request->organizationData());

        return redirect()->route('admin.sub-organizations.edit', $subOrganization)->with('status', 'Sub-organization added.');
    }

    public function edit(SubOrganization $subOrganization): View
    {
        return view('admin.sub-organizations.form', compact('subOrganization'));
    }

    public function update(SubOrganizationRequest $request, SubOrganization $subOrganization): RedirectResponse
    {
        $subOrganization->update($request->organizationData());

        return redirect()->route('admin.sub-organizations.edit', $subOrganization)->with('status', 'Sub-organization updated.');
    }

    public function destroy(SubOrganization $subOrganization, ContentImages $images): RedirectResponse
    {
        $portraits = $subOrganization->officers()->pluck('image');
        $subOrganization->delete();
        foreach ($portraits as $portrait) {
            $images->delete($portrait);
        }

        return redirect()->route('admin.sub-organizations.index')->with('status', 'Sub-organization deleted.');
    }
}
