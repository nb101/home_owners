<?php

namespace App\Http\Controllers;

use App\Services\HomeownerParserService;
use App\Http\Requests\UploadHomeownersRequest;
use Illuminate\Http\JsonResponse;

class UploadHomeownersController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __construct(
        private readonly HomeownerParserService $parserService
    ) {}

    public function __invoke(UploadHomeownersRequest $request): JsonResponse
    {
        $csv = $request->file('csv_file');

        return response()->json($this->parserService->parseCSV($csv->getRealPath()));
    }


}
