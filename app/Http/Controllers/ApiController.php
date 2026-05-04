<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Website;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function clients()
    {
        return Client::select('id', 'email')->get();
    }

    public function websites(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
        ]);

        return Website::where('client_id', $request->client_id)
            ->select('id', 'url')
            ->get();
    }

    public function createClient(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:clients,email',
        ]);

        $client = Client::create([
            'email' => $request->email,
        ]);

        return response()->json($client, 201);
    }

    public function createWebsite(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'url' => 'required|url|unique:websites,url',
        ]);

        $website = Website::create([
            'client_id' => $request->client_id,
            'url' => $request->url,
        ]);

        return response()->json($website, 201);
    }

    public function clientsWithWebsites()
    {
        return Client::with(['websites.checks' => function($query) {
            $query->latest('checked_at')->take(1);
        }])->get()->map(function($client) {
            return [
                'id' => $client->id,
                'email' => $client->email,
                'websites' => $client->websites->map(function($website) {
                    $latestCheck = $website->checks->first();
                    return [
                        'id' => $website->id,
                        'url' => $website->url,
                        'status' => $latestCheck ? ($latestCheck->is_up ? 'up' : 'down') : 'unknown',
                        'last_checked' => $latestCheck ? $latestCheck->checked_at : null,
                        'response_time' => $latestCheck ? $latestCheck->response_time : null,
                    ];
                }),
            ];
        });
    }
}
