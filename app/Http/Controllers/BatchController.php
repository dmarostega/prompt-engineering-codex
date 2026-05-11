<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBatchRequest;
use App\Models\ActivityLog;
use App\Models\Batch;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BatchController extends Controller
{
    public function index(Request $request): Response
    {
        $store = $request->user()->store;

        return Inertia::render('Batches/Index', [
            'products' => Product::where('store_id', $store->id)->orderBy('name')->get(['id', 'name', 'default_unit']),
            'batches' => Batch::with(['product', 'store'])
                ->where('store_id', $store->id)
                ->active()
                ->orderBy('expires_at')
                ->paginate(25)
                ->through(fn (Batch $batch) => [
                    'id' => $batch->id,
                    'product' => $batch->product->name,
                    'quantity' => $batch->quantity,
                    'unit' => $batch->unit,
                    'storage_location' => $batch->storage_location,
                    'expires_at' => $batch->expires_at->format('Y-m-d'),
                    'urgency' => $batch->urgency,
                ]),
        ]);
    }

    public function store(StoreBatchRequest $request): RedirectResponse
    {
        $store = $request->user()->store;
        $batch = $store->batches()->create($request->validated() + ['status' => Batch::STATUS_ACTIVE]);

        ActivityLog::create([
            'store_id' => $store->id,
            'user_id' => $request->user()->id,
            'batch_id' => $batch->id,
            'action' => 'batch_created',
        ]);

        return back()->with('success', 'Lote cadastrado.');
    }

    public function markSold(Request $request, Batch $batch): RedirectResponse
    {
        return $this->closeBatch($request, $batch, Batch::STATUS_SOLD, 'batch_sold', 'Lote marcado como vendido.');
    }

    public function discard(Request $request, Batch $batch): RedirectResponse
    {
        return $this->closeBatch($request, $batch, Batch::STATUS_DISCARDED, 'batch_discarded', 'Lote marcado como descartado.');
    }

    private function closeBatch(Request $request, Batch $batch, string $status, string $action, string $message): RedirectResponse
    {
        abort_unless($batch->store_id === $request->user()->store->id, 403);

        $batch->update(['status' => $status]);

        ActivityLog::create([
            'store_id' => $batch->store_id,
            'user_id' => $request->user()->id,
            'batch_id' => $batch->id,
            'action' => $action,
        ]);

        return back()->with('success', $message);
    }
}
