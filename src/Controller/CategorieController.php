<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use App\Service\CategorieService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/categories')]
class CategorieController extends AbstractController
{
    public function __construct(
        private CategorieRepository $repo,
        private CategorieService $service,
        private EntityManagerInterface $em
    ) {}
   #[Route('', methods: ['GET'])]
   public function index(): JsonResponse
   {
    $categories = $this->repo->findAll();

    $data = [];

    foreach ($categories as $cat) {
        $data[] = [
            'id' => $cat->getId(),
            'nom' => $cat->getNom(),
            'description' => $cat->getDescription()
        ];
    }

    return $this->json($data);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $cat = $this->repo->find($id);

        if (!$cat) {
            return $this->json(['error' => 'Not found'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (!empty($data['nom'])) {
            $cat->setNom($data['nom']);
        }

        if (isset($data['description'])) {
            $cat->setDescription($data['description']);
        }

        $this->em->flush();

        return $this->json(['success' => true]);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $cat = $this->repo->find($id);

        if (!$cat) {
            return $this->json(['error' => 'Not found'], 404);
        }

        $this->em->remove($cat);
        $this->em->flush();

        return $this->json(['success' => true]);
    }
}