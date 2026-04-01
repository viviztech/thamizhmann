<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Http\Request;

class AdTrackingController extends Controller
{
    public function impression(Advertisement $advertisement)
    {
        $advertisement->increment('impressions');

        return response()->json(['ok' => true]);
    }

    public function click(Advertisement $advertisement)
    {
        $advertisement->increment('clicks');

        if (!$advertisement->url) {
            abort(404);
        }

        return redirect()->away($advertisement->url);
    }
}
