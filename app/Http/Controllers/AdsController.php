<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use App\Models\Ads;
use App\Models\AdsEvents;

use App\Http\Requests\CreateAddRequest;
use App\Http\Requests\CreateAddEventRequest;

use App\Http\Services\AdGeneratorService;

class AdsController extends Controller
{
    /**
     * Get list of advertisements.
     */
    public function index()
    {
        return response()->json([
            'ads' => Ads::withCount([
                'adsEvents as clicks_count' => function ($query) {
                    $query->where('event_type', 'click');
                },
                'adsEvents as impression_count' => function ($query) {
                    $query->where('event_type', 'impression');
                },
            ])->get(),
        ]);
    }

    /**
     * Get single advertisement.
     */
    public function show($id)
    {
/*         $ad = Ads::withCount([
                'adsEvents as clicks_count' => function ($query) {
                    $query->where('event_type', 'click');
                },
                'adsEvents as impression_count' => function ($query) {
                    $query->where('event_type', 'impression');
                },
            ])->find($id);
 */
        $filePath = "storage/ads/{$id}/index.html";

        if (!file_exists(public_path($filePath))) {
            abort(404, 'Ad File does not Exist :(');
        }

        return redirect(asset($filePath));
    }

    /**
     * Add advertisement.
     */
    public function store(CreateAddRequest $request)
    {
        $request->validated();
        $data = $request->post();

        $ad = Ads::create($data);

        $request->file('file')->storeAs(
            $ad->id."/",
            'image.jpg',
            'ads'
        );

        AdGeneratorService::generate($ad->id,$ad->text);

        return response()->json([
            'message' => 'Ad Created successfully!',
        ]);
    }

    /**
     * Add event to advertisement.
     */
    public function store_event(CreateAddEventRequest $request)
    {
        $request->validated();
        $data = $request->post();

        AdsEvents::create($data);

        return response()->json([
            'message' => 'Ad Event Created successfully!',
        ]);
    }
}
