<?php

namespace App\Http\Controllers;

use App\Models\DoLog;
use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    public function createLog(String $deliveryOrderId, String $action)
    {
        DoLog::create([
            'delivery_order_id' => $deliveryOrderId,
            'user_id' => Auth::user()->id,
            'action' => $action
        ]);
    }
}
