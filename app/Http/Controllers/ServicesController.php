<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServicesController extends Controller
{
    private $travels = [
        [
            'name' => 'Parigi',
            'slug' => 'parigi',
            'during' => '5 giorni',
            'price' => '899€',
            'description' => 'Scopri la città dell\'amore'
        ],
        [
            'name' => 'Tokyo',
            'slug' => 'tokyo',
            'during' => '7 giorni',
            'price' => '1499€',
            'description' => 'Tradizione e modernità si incontrano'
        ],
        [
            'name' => 'New York',
            'slug' => 'new-york',
            'during' => '10 giorni',
            'price' => '1899€',
            'description' => 'La città che non dorme mai'
        ],
    ];

    // Lista destinazioni
    public function index()
    {
        return view('travels', [
            'travels' => $this->travels
        ]);
    }

    // Dettaglio destinazione
    public function show($slug)
    {
        $destination = null;

        foreach ($this->travels as $travel) {
            if ($travel['slug'] == $slug) {
                $destination = $travel;
                break;
            }
        }

        if (!$destination) {
            abort(404);
        }

        return view('travel', [
            'destination' => $destination
        ]);
    }
}
