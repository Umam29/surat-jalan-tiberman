<?php

namespace App\Http\Controllers;

use App\Models\DeliveryOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DeliveryOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $delivery_orders = DeliveryOrder::with(['creator.departement'])->get();

        return view('delivery-order.index', compact('delivery_orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Auth::user()->can('create delivery order')) {
            return view('delivery-order.create');
        }

        abort(403, 'Unauthorized action.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'receiver' => 'required|string|max:255',
                'address' => 'required|string'
            ]);

            if (Auth::user()->can('create delivery order')) {
                $countDeliveryOrder = DeliveryOrder::whereDate('created_at', now()->toDateString())->get()->count();
                $number_plus = 1;
                $number = '';
                $is_loop_no = true;

                while ($is_loop_no) {
                    $countDeliveryOrderNo = $countDeliveryOrder + $number_plus;
                    $number = 'DO-' . now()->format('Ymd') . '-' . sprintf("%03d", $countDeliveryOrderNo);

                    $deliveryOrderCheck = DeliveryOrder::whereDate('number', $number)->get()->count();

                    $number_plus++;

                    if ($deliveryOrderCheck == 0) $is_loop_no = false;
                }

                $deliveryOrder = DeliveryOrder::create([
                    'number' => $number,
                    'receiver' => $request->receiver,
                    'address' => $request->address,
                    'description' => $request->description,
                    'created_by' => Auth::user()->id
                ]);

                $this->createLog($deliveryOrder->id, 'create');

                DB::commit();

                return redirect()->route('delivery-order.index')->with('success', 'Berhasil menyimpan data');
            }

            abort(403, 'Unauthorized action.');
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error("{$th->getMessage()}");
            $error = $th->getMessage();

            return redirect()->route('delivery-order.index')->with('error', $error);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $deliveryOrder = DeliveryOrder::with(['logs.user', 'pods', 'details', 'creator.departement'])->find($id);
        $url = route('delivery-order.scan', ['number' => $deliveryOrder->number]);
        $qr = QrCode::size(150)->generate($url);
        return view('delivery-order.show', compact('deliveryOrder', 'qr'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (Auth::user()->can('edit delivery order')) {
            $deliveryOrder = DeliveryOrder::find($id);
            return view('delivery-order.edit', compact('deliveryOrder'));
        }

        abort(403, 'Unauthorized action.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'receiver' => 'required|string|max:255',
                'address' => 'required|string'
            ]);

            if (Auth::user()->can('edit delivery order')) {
                $deliveryOrder = DeliveryOrder::find($id);

                $deliveryOrder->update([
                    'receiver' => $request->receiver,
                    'address' => $request->address,
                    'description' => $request->description,
                ]);

                $this->createLog($deliveryOrder->id, 'edit');

                $success = 'Berhasil update data';

                DB::commit();

                return redirect()->route('delivery-order.index')->with('success', $success);
            }

            abort(403, 'Unauthorized action.');
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error("{$th->getMessage()}");
            $error = $th->getMessage();

            return redirect()->route('delivery-order.index')->with('error', $error);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function viewScan()
    {
        if (Auth::user()->can('scan delivery order')) {
            return view('delivery-order.scan');
        }

        abort(403, 'Unauthorized action.');
    }

    public function scan(Request $request)
    {
        $request->validate([
            'number' => 'required|string',
        ]);

        $surat = DeliveryOrder::where('number', $request->number)->firstOrFail();

        // role check: only Admin or Super User (or allow via policy)
        if (!Auth::user()->can('scan delivery order')) {
            return response()->json(['message' => 'Unauthorized to scan'], 403);
        }

        $lat = $request->lat;
        $lng = $request->lng;
        $source = 'scan';

        // basic IP geolocation check (server-side) - optional and simple
        $ipGeo = null;
        try {
            $resp = Http::timeout(3)->get('https://ipapi.co/json');
            if ($resp->ok()) $ipGeo = $resp->json();
        } catch (\Exception $e) {
        }

        $ipLat = $ipGeo['latitude'] ?? ($ipGeo['lat'] ?? null);
        $ipLng = $ipGeo['longitude'] ?? ($ipGeo['lon'] ?? null);

        $surat->logs()->create(['user_id' => Auth::user()->id(), 'action' => 'scanned_no_gps', 'detail' => json_encode(['source' => $source])]);
        return response()->json(['ok' => true, 'message' => 'Scanned without GPS']);
    }
}
