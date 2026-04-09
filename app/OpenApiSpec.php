<?php

namespace App;

use OpenApi\Attributes as OA;

#[OA\OpenApi(
    info: new OA\Info(
        title: "Blogify API",
        version: "1.0.0",
        description: "API documentation for Blogify"
    ),
    servers: [
        new OA\Server(
            url: "http://127.0.0.1:8000",
            description: "Local server"
        )
    ]
)]
class OpenApiSpec
{
}