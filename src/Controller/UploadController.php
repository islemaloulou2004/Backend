<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class UploadController
{
    #[Route(
        '/api/upload',
        name: 'upload_image',
        methods: ['POST']
    )]

    public function upload(
        Request $request
    ): JsonResponse
    {
        try {

            // =====================================
            // FILE
            // =====================================

            $file =
                $request
                    ->files
                    ->get('file');

            if (!$file)
            {
                return new JsonResponse([

                    'error' =>
                        'Aucun fichier reçu'

                ], 400);
            }

            // =====================================
            // TYPE
            // =====================================

            $type =
                $request->get(
                    'type',
                    'products'
                );

            // =====================================
            // UPLOAD DIR
            // =====================================

            $uploadDir =

                dirname(__DIR__, 2)

                . '/public/uploads/'

                . $type;

            // =====================================
            // CREATE DIR
            // =====================================

            if (!is_dir($uploadDir))
            {
                mkdir(
                    $uploadDir,
                    0777,
                    true
                );
            }

            // =====================================
            // FILE EXTENSION
            // =====================================

            $extension =
                $file
                    ->getClientOriginalExtension();

            // =====================================
            // UNIQUE FILE NAME
            // =====================================

            $filename =

                uniqid('img_')

                . '.'

                . $extension;

            // =====================================
            // MOVE FILE
            // =====================================

            $file->move(
                $uploadDir,
                $filename
            );

            // =====================================
            // RESPONSE
            // =====================================

            return new JsonResponse([

                'success' => true,

                'imageUrl' => $filename,

                'type' => $type

            ]);

        }
        catch (\Exception $e)
        {
            return new JsonResponse([

                'success' => false,

                'error' =>
                    $e->getMessage()

            ], 500);
        }
    }
}