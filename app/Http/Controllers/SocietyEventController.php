<?php

namespace App\Http\Controllers;

use App\Models\SocietyEvent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SocietyEventController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['view' => ['nullable', 'string', Rule::in(['upcoming', 'past'])]]);
        $period = $filters['view'] ?? 'upcoming';

        return view('events.index', [
            'period' => $period,
            'events' => SocietyEvent::published()
                ->when($period === 'past', fn (Builder $query): Builder => $query->past()->orderByDesc('starts_at'))
                ->when($period === 'upcoming', fn (Builder $query): Builder => $query->upcoming()->orderBy('starts_at'))
                ->paginate(9)->withQueryString(),
        ]);
    }

    public function show(SocietyEvent $event): View
    {
        abort_unless($event->published_at !== null && $event->published_at->lte(now()), 404);

        return view('events.show', ['event' => $event]);
    }
}
