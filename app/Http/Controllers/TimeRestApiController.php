<?php

namespace App\Http\Controllers;

use App\Services\TimeService;

class TimeRestApiController extends Controller
{

    public function index(TimeService $timeService)
    {
        $time = $timeService->getCurrentTime();

        return response()->json(['current_time' => $time]);

    }
}
