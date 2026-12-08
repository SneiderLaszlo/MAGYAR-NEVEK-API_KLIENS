<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NameController extends Controller
{
    public function index(Request $request)
    {
        $params = [
    'fields' => 'sex,description,phonetic,certificate,group',
    'limit'  => 20,
];
        if ($request->filled('search')) {
            $params['search']   = $request->search;
            $params['searchIn'] = $request->input('searchIn', 'name');
        }
        if ($request->filled('pageToken')) {
            $params['pageToken'] = $request->pageToken;
        }

        $response = Http::api()->get('/names', $params);

        if ($response->failed()) {
            return view('names.index', [
                'names'     => [],
                'nextToken' => null,
                'search'    => $request->search,
            ])->withErrors([
                'api' => 'Az API hibát adott (HTTP ' . $response->status() . '): ' . $response->body(),
            ]);
        }

        return view('names.index', [
            'names'     => $response->json('data', []),
            'nextToken' => $response->json('nextPageToken'),
            'search'    => $request->search,
        ]);
    }

    public function show($name)
    {
        $detail   = Http::api()->get('/names/' . rawurlencode($name), ['fields' => '*']);
        $nameDays = Http::api()->get('/namedays/' . rawurlencode($name));
        $stats    = Http::api()->get('/stats', ['name' => $name]);

        if ($detail->failed()) {
            return redirect()->route('names.index')
                ->withErrors(['api' => 'A név nem található (HTTP ' . $detail->status() . ').']);
        }

        return view('names.show', [
            'name'     => $detail->json(),
            'nameDays' => $nameDays->json('dates', []),
            'stats'    => $stats->json('data', []),
        ]);
    }
}