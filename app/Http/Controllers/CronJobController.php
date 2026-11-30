<?php

namespace App\Http\Controllers;

use App\Models\UserAutoPoolTree;
use Illuminate\Http\Response;

class CronJobController extends Controller
{
    /**
     * Seat qualified members. cPanel calls this with curl.
     */
    public function autopool(): Response
    {
        $entered = UserAutoPoolTree::placeNextQualified();

        return response('Entered '.$entered.' qualified member into the auto pool.', 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
