<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $store = $request->user()->store;
        $alertDays = $store->alert_days;

        $batches = Batch::query()
            ->with(['product', 'store'])
            ->where('store_id', $store->id)
            ->active()
            ->orderBy('expires_at')
            ->limit(50)
            ->get();

        $summary = [
            'expired' => $batches->where('urgency', 'expired')->count(),
            'today' => $batches->where('urgency', 'today')->count(),
            'warning' => $batches->where('urgency', 'warning')->count(),
            'ok' => $batches->where('urgency', 'ok')->count(),
        ];

        return Inertia::render('Dashboard', [
            'store' => $store->only(['name', 'segment', 'alert_days']),
            'summary' => $summary,
            'criticalText' => $this->criticalText($batches->whereIn('urgency', ['expired', 'today', 'warning'])->values()),
            'batches' => $batches->map(fn (Batch $batch) => [
                'id' => $batch->id,
                'product' => $batch->product->name,
                'category' => $batch->product->category,
                'quantity' => $batch->quantity,
                'unit' => $batch->unit,
                'storage_location' => $batch->storage_location,
                'expires_at' => $batch->expires_at->format('Y-m-d'),
                'urgency' => $batch->urgency,
            ]),
            'alertDays' => $alertDays,
        ]);
    }

    private function criticalText($criticalBatches): string
    {
        if ($criticalBatches->isEmpty()) {
            return 'Nenhum item crítico para revisar hoje.';
        }

        $lines = $criticalBatches->map(function (Batch $batch): string {
            return sprintf(
                '- %s: %s %s vence em %s (%s)',
                $batch->product->name,
                number_format((float) $batch->quantity, 3, ',', '.'),
                $batch->unit,
                $batch->expires_at->format('d/m/Y'),
                $batch->storage_location ?: 'sem local informado'
            );
        });

        return "Itens para revisar hoje:\n".$lines->implode("\n");
    }
}
