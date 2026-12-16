<?php

namespace App\Http\Controllers\Admin;

use App\ContentImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SubOrganizationOfficerRequest;
use App\Models\SubOrganization;
use App\Models\SubOrganizationOfficer;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class SubOrganizationOfficerController extends Controller
{
    public function index(SubOrganization $subOrganization): View
    {
        return view('admin.sub-organizations.officers.index', ['subOrganization' => $subOrganization, 'officers' => $subOrganization->officers()->paginate(16)]);
    }

    public function create(SubOrganization $subOrganization): View
    {
        return view('admin.sub-organizations.officers.form', ['subOrganization' => $subOrganization, 'officer' => $subOrganization->officers()->make(['sort_order' => 0, 'is_visible' => true])]);
    }

    public function store(SubOrganizationOfficerRequest $request, SubOrganization $subOrganization, ContentImages $images): RedirectResponse
    {
        $officer = $subOrganization->officers()->make();
        $this->save($request, $officer, $images);

        return redirect()->route('admin.sub-organizations.officers.edit', [$subOrganization, $officer])->with('status', 'Organization officer added.');
    }

    public function edit(SubOrganization $subOrganization, SubOrganizationOfficer $officer): View
    {
        return view('admin.sub-organizations.officers.form', compact('subOrganization', 'officer'));
    }

    public function update(SubOrganizationOfficerRequest $request, SubOrganization $subOrganization, SubOrganizationOfficer $officer, ContentImages $images): RedirectResponse
    {
        $this->save($request, $officer, $images);

        return redirect()->route('admin.sub-organizations.officers.edit', [$subOrganization, $officer])->with('status', 'Organization officer updated.');
    }

    public function destroy(SubOrganization $subOrganization, SubOrganizationOfficer $officer, ContentImages $images): RedirectResponse
    {
        $image = $officer->image;
        $officer->delete();
        $images->delete($image);

        return redirect()->route('admin.sub-organizations.officers.index', $subOrganization)->with('status', 'Organization officer deleted.');
    }

    private function save(SubOrganizationOfficerRequest $request, SubOrganizationOfficer $officer, ContentImages $images): void
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $previousImage = $officer->image;
        $newImage = $request->hasFile('image') ? $images->store($request->file('image'), 'officers') : null;
        if ($newImage !== null || $request->boolean('remove_image')) {
            $data['image'] = $newImage;
        }

        try {
            $officer->fill($data)->save();
        } catch (Throwable $exception) {
            $images->delete($newImage);
            throw $exception;
        }

        if ($officer->image !== $previousImage) {
            $images->delete($previousImage);
        }
    }
}
