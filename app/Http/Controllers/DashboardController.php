<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\ISP;
use App\Models\Resource;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'countries_count' => Country::count(),
            'isps_count' => ISP::count(),
            'active_isps_count' => ISP::where('is_active', true)->count(),
            'resources_count' => Resource::count(),
            'headers_count' => Resource::where('type', 'header')->count(),
            'bodies_count' => Resource::where('type', 'body')->count(),
            'return_paths_count' => Resource::where('type', 'return_path')->count(),
            'notes_count' => Resource::where('type', 'note')->count(),
            'users_count' => User::count(),
        ];

        $recentResources = Resource::with('isp.country')
            ->latest()
            ->take(6)
            ->get();

        $countries = Country::withCount('isps')->get()->map(function ($country) {
            try {
                $nowInTz = Carbon::now($country->timezone);
                $hour = (int) $nowInTz->format('G');
                $isPeak = ($hour >= $country->peak_start_hour && $hour < $country->peak_end_hour);

                $country->current_time_formatted = $nowInTz->format('H:i:s (T)');
                $country->current_hour = $hour;
                $country->is_peak = $isPeak;
            } catch (\Exception $e) {
                $country->current_time_formatted = Carbon::now()->format('H:i:s UTC');
                $country->is_peak = false;
            }
            return $country;
        });

        $topISPs = ISP::withCount('resources')
            ->with('country')
            ->orderBy('resources_count', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.index', compact('stats', 'recentResources', 'countries', 'topISPs'));
    }

    public function spintaxParse(Request $request)
    {
        $request->validate([
            'text' => ['required', 'string'],
            'count' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        $text = $request->input('text');
        $count = (int) $request->input('count', 3);
        $results = [];

        for ($i = 0; $i < $count; $i++) {
            $results[] = $this->parseSingleSpintax($text);
        }

        return response()->json([
            'success' => true,
            'original' => $text,
            'variations' => array_unique($results),
        ]);
    }

    private function parseSingleSpintax($text)
    {
        return preg_replace_callback('/\{([^{}]+)\}/', function ($matches) {
            $options = explode('|', $matches[1]);
            return $options[array_rand($options)];
        }, $text);
    }
}
