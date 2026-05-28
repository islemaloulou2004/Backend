<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

use Symfony\Component\HttpFoundation\JsonResponse;

use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/attachments')]

class AttachmentController
extends AbstractController
{
    #[Route(
        '',
        methods: ['GET']
    )]

    public function index(): JsonResponse
    {
        return $this->json([

            'data' => [],

            'total' => 0

        ]);
    }
}