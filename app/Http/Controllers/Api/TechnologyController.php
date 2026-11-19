<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TechnologyResource;
use App\Models\Technology;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TechnologyController extends Controller
{
    /**
     * Latihan 2: semua technology urut nama, tanpa pagination.
     */
    public function index(): AnonymousResourceCollection
    {
        return TechnologyResource::collection(Technology::orderBy('name')->get());
    }
}
