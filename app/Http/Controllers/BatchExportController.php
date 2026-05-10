<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BatchExportController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        $store = $request->user()->store;

        return response()->streamDownload(function () use ($store): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['produto', 'quantidade', 'unidade', 'local', 'validade', 'status']);

            Batch::with('product')
                ->where('store_id', $store->id)
                ->orderBy('expires_at')
                ->chunk(200, function ($batches) use ($output): void {
                    foreach ($batches as $batch) {
                        fputcsv($output, [
                            $batch->product->name,
                            $batch->quantity,
                            $batch->unit,
                            $batch->storage_location,
                            $batch->expires_at->format('Y-m-d'),
                            $batch->status,
                        ]);
                    }
                });

            fclose($output);
        }, 'lotes-validade.csv', ['Content-Type' => 'text/csv']);
    }
}
