<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CorsController
{
    #[Route('/api/{req}', name: 'cors_preflight', methods: ['OPTIONS'], requirements: ['req' => '.+'])]
    public function preflight(): Response
    {
        $response = new Response();

        $response->headers->set('Access-Control-Allow-Origin', 'http://localhost:4200, http://localhost:57692');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization');

        return $response;
    }
}
