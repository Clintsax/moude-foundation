<?php

namespace App\Http\Controllers;

use App\Models\Cause;
use App\Models\Event;
use App\Models\GalleryPhoto;
use App\Models\HeroSlide;

class PageController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'slides' => HeroSlide::active()->get(),
            'featuredCauses' => Cause::active()->where('featured', true)->take(3)->get(),
            'events' => Event::active()->take(3)->get(),
            'teaserPhotos' => GalleryPhoto::active()->inRandomOrder()->take(6)->get(),
        ]);
    }

    public function about()
    {
        return view('public.about');
    }

    public function causes()
    {
        return view('public.causes', [
            'causes' => Cause::active()->get(),
        ]);
    }

    public function causeDetail(string $slug)
    {
        $cause = Cause::active()->where('slug', $slug)->firstOrFail();

        return view('public.cause-detail', [
            'cause' => $cause,
            'others' => Cause::active()->where('id', '!=', $cause->id)->take(2)->get(),
        ]);
    }

    public function gallery()
    {
        return view('public.gallery', [
            'photos' => GalleryPhoto::active()->get(),
            'categories' => GalleryPhoto::CATEGORIES,
        ]);
    }

    public function events()
    {
        $events = Event::active()->get();

        return view('public.events', [
            'upcoming' => $events->where('status', 'upcoming')->sortBy('event_date'),
            'past' => $events->where('status', 'past')->sortByDesc('event_date'),
        ]);
    }

    public function eventDetail(string $slug)
    {
        $event = Event::active()->where('slug', $slug)->firstOrFail();

        return view('public.event-detail', [
            'event' => $event,
            'others' => Event::active()->where('id', '!=', $event->id)->take(2)->get(),
        ]);
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function donate()
    {
        return view('public.donate', [
            'causes' => Cause::active()->get(),
        ]);
    }
}
