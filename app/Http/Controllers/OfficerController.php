<?php

namespace App\Http\Controllers;

use App\Models\Officer;
use App\Models\SubOrganization;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfficerController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate(['term' => ['sometimes', 'string', 'regex:/^\d{4}-\d{4}$/']]);
        $terms = Officer::visible()->select('term_start', 'term_end')->distinct()->orderByDesc('term_end')->orderByDesc('term_start')->get();
        $selectedTerm = isset($filters['term']) ? $terms->first(fn (Officer $term): bool => $term->termKey() === $filters['term']) : $terms->first();
        abort_if(isset($filters['term']) && $selectedTerm === null, 404);
        $officers = $selectedTerm ? Officer::visible()->where('term_start', $selectedTerm->term_start)->where('term_end', $selectedTerm->term_end)->orderBy('sort_order')->orderBy('id')->get() : collect();

        [$schoolOrganizations, $organizations] = SubOrganization::visible()->ordered()->with(['officers' => fn (HasMany $query) => $query->visible()])->get()->partition(fn (SubOrganization $organization): bool => $organization->type === 'School organization');

        return view('about', compact('officers', 'terms', 'selectedTerm', 'organizations', 'schoolOrganizations'));
    }
}
