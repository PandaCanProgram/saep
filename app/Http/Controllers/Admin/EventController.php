<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EventRequest;
use App\Models\SocietyEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:120']]);
        $search = trim($filters['q'] ?? '');
        $events = SocietyEvent::query()->when($search !== '', fn ($query) => $query->whereLike('title', '%'.$search.'%'))->latest('starts_at')->orderByDesc('id')->paginate(12)->withQueryString();

        return view('admin.events.index', compact('events', 'search'));
    }

    public function create(): View
    {
        return view('admin.events.form', ['event' => new SocietyEvent]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $event = new SocietyEvent;
        $this->save($request, $event);

        return redirect()->route('admin.events.edit', $event)->with('status', 'Event created.');
    }

    public function edit(SocietyEvent $event): View
    {
        return view('admin.events.form', compact('event'));
    }

    public function update(EventRequest $request, SocietyEvent $event): RedirectResponse
    {
        $this->save($request, $event);

        return redirect()->route('admin.events.edit', $event)->with('status', 'Event updated.');
    }

    public function destroy(SocietyEvent $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('admin.events.index')->with('status', 'Event deleted.');
    }

    public function preview(SocietyEvent $event): View
    {
        return view('events.show', ['event' => $event, 'previewMode' => true]);
    }

    private function save(EventRequest $request, SocietyEvent $event): void
    {
        $data = $request->safe()->except(['status']);
        foreach (['starts_at', 'ends_at', 'published_at'] as $field) {
            $data[$field] = filled($data[$field] ?? null) ? Carbon::parse($data[$field], 'Asia/Manila')->utc() : null;
        }
        $data['published_at'] = $request->validated('status') === 'draft' ? null : ($data['published_at'] ?? now());
        $data['is_demo'] = false;
        $event->fill($data)->save();
    }
}
