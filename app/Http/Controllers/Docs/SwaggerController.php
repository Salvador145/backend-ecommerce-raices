<?php

namespace App\Http\Controllers\Docs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class SwaggerController extends Controller
{
    public function index(): Response
    {
        return response()->view('docs.swagger');
    }

    public function spec(): Response
    {
        $path = base_path('docs/swagger/openapi.yaml');

        if (! file_exists($path)) {
            abort(404, 'No se encontro el archivo OpenAPI.');
        }

        return response(file_get_contents($path), 200)
            ->header('Content-Type', 'application/yaml; charset=utf-8');
    }
}
