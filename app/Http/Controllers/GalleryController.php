<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function home()
    {
       $categories = [
    ['title' => 'Sports',    'slug' => 'sports',    'image' => '/images/gallery/home-sport.jpeg'],
    ['title' => 'Weddings',  'slug' => 'weddings',  'image' => '/images/gallery/home-wedding.webp'],
    ['title' => 'Portraits', 'slug' => 'portraits', 'image' => '/images/gallery/home-potrait.jpg'],
    ['title' => 'Events',    'slug' => 'events',    'image' => '/images/gallery/home-event.jpg'],
];

        $stats = [
            ['icon' => 'camera',  'value' => '500+', 'label' => 'Shoots Completed'],
            ['icon' => 'users',   'value' => '300+', 'label' => 'Happy Clients'],
            ['icon' => 'award',   'value' => '15+',  'label' => 'Awards Won'],
            ['icon' => 'heart',   'value' => '8+',   'label' => 'Years Experience'],
        ];

        return view('home', compact('categories', 'stats'));
    }

 public function gallery()
{
    $categories = ['all', 'sports', 'events', 'weddings', 'portraits', 'studio', 'products'];

$photos = [
    // Sports
    ['category' => 'sports', 'label' => 'Sports 1', 'src' => '/images/gallery/sports-1.webp'],
    ['category' => 'sports', 'label' => 'Sports 2', 'src' => '/images/gallery/sports-2.webp'],
    ['category' => 'sports', 'label' => 'Sports 3', 'src' => '/images/gallery/sports-3.webp'],
    ['category' => 'sports', 'label' => 'Sports 4', 'src' => '/images/gallery/sports-4.webp'],
    ['category' => 'sports', 'label' => 'Sports 5', 'src' => '/images/gallery/sports-5.webp'],

    // Weddings (placeholders for now)
    ['category' => 'weddings',  'label' => 'Wedding 1',        'src' => null],
    ['category' => 'weddings',  'label' => 'Wedding 2',        'src' => null],
    ['category' => 'weddings',  'label' => 'Wedding Moment',   'src' => null],
    ['category' => 'weddings',  'label' => 'Wedding Bliss',    'src' => null],
    ['category' => 'weddings',  'label' => 'Wedding Joy',      'src' => null],
    // Events
    ['category' => 'events',    'label' => 'Corporate Event 1','src' => null],
    ['category' => 'events',    'label' => 'Corporate Event 2','src' => null],
    ['category' => 'events',    'label' => 'Corporate Event 3','src' => null],
    ['category' => 'events',    'label' => 'Corporate Event 4','src' => null],
    ['category' => 'events',    'label' => 'Corporate Event 5','src' => null],
    // Portraits
    ['category' => 'portraits', 'label' => 'Portrait 1',       'src' => null],
    ['category' => 'portraits', 'label' => 'Portrait 2',       'src' => null],
    ['category' => 'portraits', 'label' => 'Portrait 3',       'src' => null],
    // Studio
    ['category' => 'studio',    'label' => 'Studio Session 1', 'src' => null],
    ['category' => 'studio',    'label' => 'Studio Session 2', 'src' => null],
    ['category' => 'studio',    'label' => 'Studio Session 3', 'src' => null],
    ['category' => 'studio',    'label' => 'Studio Session 4', 'src' => null],
    // Products
    ['category' => 'products',  'label' => 'Street Photography 1', 'src' => null],
    ['category' => 'products',  'label' => 'Street Photography 2', 'src' => null],
];

    return view('gallery', compact('categories', 'photos'));
}
public function quote()
{
    $shootTypes = ['Sports', 'Events', 'Weddings', 'Portraits', 'Commercial', 'Other'];
    return view('quote', compact('shootTypes'));
}

public function submitQuote(Request $request)
{
    $request->validate([
        'name'       => 'required|max:100',
        'email'      => 'required|email|max:255',
        'phone'      => 'nullable|max:20',
        'shoot_type' => 'required',
        'budget'     => 'nullable|max:100',
        'details'    => 'required|max:2000',
    ]);

    // Mail logic will go here later
    // Mail::to('your@email.com')->send(new QuoteRequest($request->all()));

    return back()->with('success', 'Quote request submitted! Check your email within 24 hours.');
}

public function book()
{
    $shootTypes = ['Sports', 'Events', 'Weddings', 'Portraits', 'Other'];
    return view('book', compact('shootTypes'));
}

public function submitBook(Request $request)
{
    $request->validate([
        'name'       => 'required|max:100',
        'email'      => 'required|email|max:255',
        'phone'      => 'nullable|max:20',
        'shoot_type' => 'required',
        'date'       => 'required|date|after:today',
        'location'   => 'nullable|max:200',
        'notes'      => 'nullable|max:1000',
    ]);

    // Mail logic will go here later

    return back()->with('success', "Booking request submitted! We'll be in touch soon.");
}
public function about()
{
    return view('about');
}

}
