<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\JsonResponse;

class EventController extends Controller
{
    public function activeEvent(): JsonResponse
    {
        $event = Event::with(['categories' => function ($query) {
            $query->where('is_active', true)->orderBy('price', 'asc');
        }])
        ->where('status', 'active')
        ->first();

        if (! $event) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada event aktif saat ini.',
            ], 404);
        }

        // Attach remaining quota calculation
        $categoriesData = $event->categories->map(function ($cat) {
            return [
                'id' => $cat->id,
                'name' => $cat->name,
                'distance_km' => $cat->distance_km,
                'price' => (float) $cat->price,
                'quota' => $cat->quota,
                'sold_count' => $cat->sold_tickets_count,
                'remaining_quota' => $cat->remaining_quota,
                'bib_prefix' => $cat->bib_prefix,
                'description' => $cat->description,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $event->id,
                'title' => $event->title,
                'slug' => $event->slug,
                'description' => $event->description,
                'event_date' => $event->event_date->format('Y-m-d'),
                'event_date_formatted' => $event->event_date->isoFormat('dddd, D MMMM Y'),
                'start_time' => $event->start_time,
                'location' => $event->location,
                'location_map_url' => $event->location_map_url,
                'banner_image' => $event->banner_image,
                'route_image' => $event->route_image,
                'registration_start' => $event->registration_start->format('Y-m-d'),
                'registration_end' => $event->registration_end->format('Y-m-d'),
                'rpc_start_date' => $event->rpc_start_date ? $event->rpc_start_date->format('Y-m-d') : null,
                'rpc_end_date' => $event->rpc_end_date ? $event->rpc_end_date->format('Y-m-d') : null,
                'rpc_location' => $event->rpc_location,
                'rpc_rules' => $event->rpc_rules,
                'status' => $event->status,
                'categories' => $categoriesData,
            ],
        ]);
    }
}
