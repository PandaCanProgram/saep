<?php

namespace App\Http\Controllers\Admin;

use App\ContentImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OfficerRequest;
use App\Models\Officer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class OfficerController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:120']]);
        $search = trim($filters['q'] ?? '');
        $officers = Officer::query()->when($search !== '', fn ($query) => $query->whereLike('name', '%'.$search.'%'))->orderByDesc('term_end')->orderByDesc('term_start')->orderBy('sort_order')->orderBy('id')->paginate(16)->withQueryString();

        return view('admin.officers.index', compact('officers', 'search'));
    }

    public function create(): View
    {
        $latest = Officer::query()->orderByDesc('term_end')->orderByDesc('term_start')->first();

        return view('admin.officers.form', ['officer' => new Officer(['term_start' => $latest?->term_start ?? now()->year, 'term_end' => $latest?->term_end ?? now()->year + 1, 'sort_order' => 0, 'is_visible' => true])]);
    }

    public function store(OfficerRequest $request, ContentImages $images): RedirectResponse
    {
        $officer = new Officer;
        $this->save($request, $officer, $images);

        return redirect()->route('admin.officers.edit', $officer)->with('status', 'Officer added.');
    }

    public function edit(Officer $officer): View
    {
        return view('admin.officers.form', compact('officer'));
    }

    public function update(OfficerRequest $request, Officer $officer, ContentImages $images): RedirectResponse
    {
        $this->save($request, $officer, $images);

        return redirect()->route('admin.officers.edit', $officer)->with('status', 'Officer updated.');
    }

    public function destroy(Officer $officer, ContentImages $images): RedirectResponse
    {
        $image = $officer->image;
        $officer->delete();
        $images->delete($image);

        return redirect()->route('admin.officers.index')->with('status', 'Officer deleted.');
    }

    private function save(OfficerRequest $request, Officer $officer, ContentImages $images): void
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $previousImage = $officer->image;
        $newImage = $request->hasFile('image') ? $images->store($request->file('image'), 'officers') : null;
        if ($newImage !== null || $request->boolean('remove_image')) {
            $data['image'] = $newImage;
            $officer->portrait_left = null;
            $officer->portrait_top = null;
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
