<?php

namespace App\Http\Controllers;

use OpenApi\Annotations as OA;

/**
 * @OA\OpenApi(
 *     @OA\Info(
 *         title="Blog API",
 *         version="1.0.0",
 *         description="RESTful API untuk sistem manajemen blog"
 *     ),
 *     @OA\Server(
 *         url="http://127.0.0.1:8000",
 *         description="Local Server"
 *     )
 * )
 */
class SwaggerController extends Controller
{
}