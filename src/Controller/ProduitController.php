<?php

namespace App\Controller;

use App\Entity\Produit;
use App\Entity\Categorie;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class ProduitController extends AbstractController
{
    public function __construct(
        private LoggerInterface $logger
    ) {}

    // =====================================================
    // GET ALL PRODUCTS
    // =====================================================

    #[Route('/api/products', name: 'api_products', methods: ['GET'])]
    public function getProducts(
        EntityManagerInterface $em
    ): JsonResponse
    {

        $produits =
            $em->getRepository(Produit::class)->findAll();

        $data = [];

        foreach ($produits as $produit) {

            // =========================
            // CALCUL PROMOTION
            // =========================

            $prix = (float) $produit->getPrix();

            $promotion =
                $produit->getTauxPromotion()
                ? (float) $produit->getTauxPromotion()
                : 0;

            $salePrice =
                $prix - (($prix * $promotion) / 100);

            $data[] = [

                'id' => $produit->getId(),

                'name' => $produit->getNom(),

                'slug' => $produit->getSlug() ?: strtolower(
                    str_replace(
                        ' ',
                        '-',
                        trim($produit->getNom())
                    )
                ),

                // =========================
                // PRIX
                // =========================

                'price' => $prix,

                'sale_price' => $salePrice,

                'discount' => $promotion,

                'taux_promotion' => $promotion,

                // =========================
                // PROMOTION
                // =========================

                'is_sale_enable' =>
                    $promotion > 0,

                // =========================
                // FLAGS MULTIKART
                // =========================

                'is_featured' =>
                    $promotion > 0,

                'is_trending' =>
                    $promotion > 0,

                'stock_status' =>
                    $produit->getStock() > 0
                    ? 'in_stock'
                    : 'out_of_stock',

                'quantity' =>
                    $produit->getStock(),

                'status' =>
                    (bool) $produit->getStatus(),

                'requiresPrescription' =>
                    (bool) $produit->getRequiresPrescription(),

                // =========================
                // IMAGE
                // =========================

                'product_thumbnail' => [

                    'id' => $produit->getId(),

                    'original_url' =>
                        $produit->getImageUrl()
                        ? 'http://127.0.0.1:8000/uploads/products/' . $produit->getImageUrl()
                        : 'assets/images/pro/1.jpg',

                    'thumbnail_url' =>
                        $produit->getImageUrl()
                        ? 'http://127.0.0.1:8000/uploads/products/' . $produit->getImageUrl()
                        : 'assets/images/pro/1.jpg',

                    'mime_type' => 'image/jpeg'
                ],

                // =========================
                // GALLERY
                // =========================

                'product_galleries' => [

                    'id' => $produit->getId(),

                    'original_url' =>
                        $produit->getImageUrl()
                        ? 'http://127.0.0.1:8000/uploads/products/' . $produit->getImageUrl()
                        : 'assets/images/pro/1.jpg',

                    'thumbnail_url' =>
                        $produit->getImageUrl()
                        ? 'http://127.0.0.1:8000/uploads/products/' . $produit->getImageUrl()
                        : 'assets/images/pro/1.jpg',

                    'mime_type' => 'image/jpeg'
                ],

                // =========================
                // BRAND
                // =========================

                'brand' => [

                    'id' => 1,

                    'name' =>
                        $produit->getMarque()
                        ? $produit->getMarque()
                        : 'Brand',

                    'slug' => strtolower(
                        str_replace(
                            ' ',
                            '-',
                            trim(
                                $produit->getMarque()
                                ? $produit->getMarque()
                                : 'brand'
                            )
                        )
                    )
                ],

                // =========================
                // CATEGORY
                // =========================

                'categories' => [[

                    'id' =>
                        $produit->getCategorie()
                        ? $produit->getCategorie()->getId()
                        : 1,

                    'name' =>
                        $produit->getCategorie()
                        ? $produit->getCategorie()->getNom()
                        : 'Categorie',

                    'slug' =>
                        $produit->getCategorie()
                        ? $produit->getCategorie()->getSlug()
                        : 'categorie'
                ]],

                // =========================
                // DESCRIPTION
                // =========================

                'description' =>
                    $produit->getDescription(),

                'short_description' =>
                    $produit->getDescription(),

                // =========================
                // EMPTY MULTIKART FIELDS
                // =========================

                'attributes' => [],

                'variation' => [],

                'variations' => [],

                'variation_galleries' => [],

                'selected_variant' => null,

                'wholesales' => [],

                'reviews_count' => 5,

                'rating_count' => 5,

                'sku' =>
                    'SKU-' . $produit->getId(),

                'is_return' => false,

                'is_free_shipping' => false,

                'is_external' => false,

                'is_random_related_products' => false
            ];
        }

        return $this->json([

            'data' => $data,

            'total' => count($data)

        ]);
    }

    // =====================================================
    // GET PRODUCTS WITH FILTERS (for frontend)
    // =====================================================

    #[Route('/api/produits', name: 'api_produits_filtered', methods: ['GET'])]
    public function getProduitsWithFilters(
        EntityManagerInterface $em,
        Request $request
    ): JsonResponse
    {
        $categoryIds = $request->query->get('category');
        $brand = $request->query->get('brand');
        $status = $request->query->get('status');
        $page = $request->query->get('page', 1);
        $paginate = $request->query->get('paginate', 12);
        $price = $request->query->get('price');

        $this->logger->info('Filter params received:', [
            'category' => $categoryIds,
            'brand' => $brand,
            'status' => $status,
            'page' => $page,
            'paginate' => $paginate,
            'price' => $price
        ]);

        $qb = $em->getRepository(Produit::class)->createQueryBuilder('p');
        
        // Join categorie relation to load it
        $qb->leftJoin('p.categorie', 'c')
           ->addSelect('c');

        // Filter by category slugs, names, or IDs
        if ($categoryIds) {
            $categoryArray = explode(',', $categoryIds);
            // Check if we're filtering by slugs/names (strings) or IDs (numbers)
            $isStringFilter = false;
            foreach ($categoryArray as $cat) {
                if (!is_numeric($cat)) {
                    $isStringFilter = true;
                    break;
                }
            }

            if ($isStringFilter) {
                // Try to filter by slug first, then by name as fallback
                $qb->andWhere('(c.slug IN (:categorySlugs) OR c.nom IN (:categoryNames))')
                   ->setParameter('categorySlugs', $categoryArray)
                   ->setParameter('categoryNames', $categoryArray);
            } else {
                // Filter by category IDs
                $qb->andWhere('p.categorie IN (:categories)')
                   ->setParameter('categories', $categoryArray);
            }
        }

        // Filter by brand
        if ($brand) {
            $qb->andWhere('p.marque LIKE :brand')
               ->setParameter('brand', '%' . $brand . '%');
        }

        // Filter by status
        if ($status !== null) {
            $qb->andWhere('p.status = :status')
               ->setParameter('status', (bool) $status);
        }

        // Filter by price range
        if ($price) {
            $priceRange = explode('-', $price);
            if (count($priceRange) === 2) {
                $qb->andWhere('p.prix >= :minPrice')
                   ->andWhere('p.prix <= :maxPrice')
                   ->setParameter('minPrice', $priceRange[0])
                   ->setParameter('maxPrice', $priceRange[1]);
            }
        }

        $produits = $qb->getQuery()->getResult();

        $this->logger->info('Nombre de produits: ' . count($produits));

        $data = [];

        foreach ($produits as $produit) {

            // =========================
            // LOG CATEGORY
            // =========================

            $categorie = $produit->getCategorie();
            $this->logger->info('Produit ID: ' . $produit->getId() . ', Categorie: ' . ($categorie ? $categorie->getNom() : 'NULL'));

            // =========================
            // CALCUL PROMOTION
            // =========================

            $prix = (float) $produit->getPrix();

            $promotion =
                $produit->getTauxPromotion()
                ? (float) $produit->getTauxPromotion()
                : 0;

            $salePrice =
                $prix - (($prix * $promotion) / 100);

            $data[] = [

                'id' => $produit->getId(),

                'nom' => $produit->getNom(),

                'name' => $produit->getNom(),

                'slug' => $produit->getSlug() ?: strtolower(
                    str_replace(
                        ' ',
                        '-',
                        trim($produit->getNom())
                    )
                ),

                // =========================
                // PRIX
                // =========================

                'prix' => $prix,

                'price' => $prix,

                'sale_price' => $salePrice,

                'discount' => $promotion,

                'taux_promotion' => $promotion,

                // =========================
                // PROMOTION
                // =========================

                'is_sale_enable' =>
                    $promotion > 0,

                // =========================
                // FLAGS MULTIKART
                // =========================

                'is_featured' =>
                    $promotion > 0,

                'is_trending' =>
                    $promotion > 0,

                'stock_status' =>
                    $produit->getStock() > 0
                    ? 'in_stock'
                    : 'out_of_stock',

                'quantity' =>
                    $produit->getStock(),

                'stock' => $produit->getStock(),

                'status' =>
                    (bool) $produit->getStatus(),

                // =========================
                // IMAGE
                // =========================

                'imageUrl' => $produit->getImageUrl(),

                'image' =>
                    $produit->getImageUrl()
                    ? 'http://127.0.0.1:8000/uploads/products/' . $produit->getImageUrl()
                    : 'assets/images/pro/1.jpg',

                'product_thumbnail' => [

                    'id' => $produit->getId(),

                    'original_url' =>
                        $produit->getImageUrl()
                        ? 'http://127.0.0.1:8000/uploads/products/' . $produit->getImageUrl()
                        : 'assets/images/pro/1.jpg',

                    'thumbnail_url' =>
                        $produit->getImageUrl()
                        ? 'http://127.0.0.1:8000/uploads/products/' . $produit->getImageUrl()
                        : 'assets/images/pro/1.jpg',

                    'mime_type' => 'image/jpeg'
                ],

                // =========================
                // GALLERY
                // =========================

                'images' => [[

                    'id' => $produit->getId(),

                    'original_url' =>
                        $produit->getImageUrl()
                        ? 'http://127.0.0.1:8000/uploads/products/' . $produit->getImageUrl()
                        : 'assets/images/pro/1.jpg',

                    'thumbnail_url' =>
                        $produit->getImageUrl()
                        ? 'http://127.0.0.1:8000/uploads/products/' . $produit->getImageUrl()
                        : 'assets/images/pro/1.jpg',

                    'mime_type' => 'image/jpeg'
                ]],

                'product_galleries' => [

                    'id' => $produit->getId(),

                    'original_url' =>
                        $produit->getImageUrl()
                        ? 'http://127.0.0.1:8000/uploads/products/' . $produit->getImageUrl()
                        : 'assets/images/pro/1.jpg',

                    'thumbnail_url' =>
                        $produit->getImageUrl()
                        ? 'http://127.0.0.1:8000/uploads/products/' . $produit->getImageUrl()
                        : 'assets/images/pro/1.jpg',

                    'mime_type' => 'image/jpeg'
                ],

                // =========================
                // BRAND
                // =========================

                'marque' => $produit->getMarque(),

                'brand' => [

                    'id' => 1,

                    'name' =>
                        $produit->getMarque()
                        ? $produit->getMarque()
                        : 'Brand',

                    'slug' => strtolower(
                        str_replace(
                            ' ',
                            '-',
                            trim(
                                $produit->getMarque()
                                ? $produit->getMarque()
                                : 'brand'
                            )
                        )
                    )
                ],

                // =========================
                // CATEGORY
                // =========================

                'categorie' =>
                    $produit->getCategorie()
                    ? [
                        'id' => $produit->getCategorie()->getId(),
                        'nom' => $produit->getCategorie()->getNom(),
                        'name' => $produit->getCategorie()->getNom(),
                        'slug' => $produit->getCategorie()->getSlug()
                    ]
                    : null,

                'categories' => $produit->getCategorie()
                    ? [[
                        'id' => $produit->getCategorie()->getId(),
                        'name' => $produit->getCategorie()->getNom(),
                        'slug' => $produit->getCategorie()->getSlug()
                    ]]
                    : [],

                // =========================
                // DESCRIPTION
                // =========================

                'description' =>
                    $produit->getDescription(),

                'short_description' =>
                    $produit->getDescription(),

                // =========================
                // EMPTY MULTIKART FIELDS
                // =========================

                'attributes' => [],

                'variation' => [],

                'variations' => [],

                'variation_galleries' => [],

                'selected_variant' => null,

                'wholesales' => [],

                'reviews_count' => 5,

                'rating_count' => 5,

                'sku' =>
                    'SKU-' . $produit->getId(),

                'is_return' => false,

                'is_free_shipping' => false,

                'is_external' => false,

                'is_random_related_products' => false
            ];
        }

        // Pagination
        $offset = ($page - 1) * $paginate;
        $paginatedData = array_slice($data, $offset, $paginate);

        return $this->json([

            'member' => $paginatedData,
            'data' => $paginatedData,
            'totalItems' => count($data),
            'total' => count($data)

        ]);
    }

    // =====================================================
    // GET ALL BRANDS
    // =====================================================

    #[Route('/api/marques', name: 'api_marques', methods: ['GET'])]
    public function getMarques(
        EntityManagerInterface $em
    ): JsonResponse
    {

        $produits =
            $em->getRepository(Produit::class)->findAll();

        $uniqueBrands = [];

        foreach ($produits as $produit) {

            if ($produit->getMarque()) {

                $brandName =
                    trim($produit->getMarque());

                $slug = strtolower(
                    str_replace(
                        ' ',
                        '-',
                        $brandName
                    )
                );

                $uniqueBrands[$slug] = [

                    'id' => $produit->getId(),

                    'name' => $brandName,

                    'slug' => $slug,

                    'brand_image' => [

                        'original_url' =>
                            'assets/images/logos/1.png'
                    ]
                ];
            }
        }

        return $this->json([

            'data' => array_values($uniqueBrands),

            'total' => count($uniqueBrands)

        ]);
    }

    // =====================================================
    // GET BRAND BY SLUG
    // =====================================================

    #[Route('/api/marques/{slug}', name: 'api_marque_slug', methods: ['GET'])]
    public function getMarqueBySlug(

        string $slug,

        EntityManagerInterface $em

    ): JsonResponse
    {

        $produits =
            $em->getRepository(Produit::class)->findAll();

        foreach ($produits as $produit) {

            if ($produit->getMarque()) {

                $generatedSlug = strtolower(

                    str_replace(
                        ' ',
                        '-',
                        trim($produit->getMarque())
                    )

                );

                if ($generatedSlug === $slug) {

                    return $this->json([

                        'id' => $produit->getId(),

                        'name' => $produit->getMarque(),

                        'slug' => $generatedSlug,

                        'brand_image' => [

                            'original_url' =>
                                'assets/images/logos/1.png'
                        ]
                    ]);
                }
            }
        }

        return $this->json([

            'message' => 'Marque introuvable'

        ], 404);
    }

    // =====================================================
    // GET SINGLE PRODUCT BY ID
    // =====================================================

    #[Route('/api/products/{id}', name: 'api_product_detail', methods: ['GET'])]
    public function getProductById(
        int $id,
        EntityManagerInterface $em
    ): JsonResponse
    {
        $produit = $em->getRepository(Produit::class)->find($id);

        if (!$produit) {
            return $this->json([
                'message' => 'Produit introuvable'
            ], 404);
        }

        // =========================
        // CALCUL PROMOTION
        // =========================

        $prix = (float) $produit->getPrix();

        $promotion =
            $produit->getTauxPromotion()
            ? (float) $produit->getTauxPromotion()
            : 0;

        $salePrice =
            $prix - (($prix * $promotion) / 100);

        $data = [

            'id' => $produit->getId(),

            'name' => $produit->getNom(),

            'slug' => $produit->getSlug() ?: strtolower(
                str_replace(
                    ' ',
                    '-',
                    trim($produit->getNom())
                )
            ),

            // =========================
            // PRIX
            // =========================

            'price' => $prix,

            'sale_price' => $salePrice,

            'discount' => $promotion,

            'taux_promotion' => $promotion,

            // =========================
            // PROMOTION
            // =========================

            'is_sale_enable' =>
                $promotion > 0,

            // =========================
            // FLAGS MULTIKART
            // =========================

            'is_featured' =>
                $promotion > 0,

            'is_trending' =>
                $promotion > 0,

            'stock_status' =>
                $produit->getStock() > 0
                ? 'in_stock'
                : 'out_of_stock',

            'quantity' =>
                $produit->getStock(),

            'status' =>
                (bool) $produit->getStatus(),

            'requiresPrescription' =>
                (bool) $produit->getRequiresPrescription(),

            // =========================
            // IMAGE
            // =========================

            'product_thumbnail' => [

                'id' => $produit->getId(),

                'original_url' =>
                    $produit->getImageUrl()
                    ? 'http://127.0.0.1:8000/uploads/products/' . $produit->getImageUrl()
                    : 'assets/images/pro/1.jpg',

                'thumbnail_url' =>
                    $produit->getImageUrl()
                    ? 'http://127.0.0.1:8000/uploads/products/' . $produit->getImageUrl()
                    : 'assets/images/pro/1.jpg',

                'mime_type' => 'image/jpeg'
            ],

            // =========================
            // GALLERY
            // =========================

            'product_galleries' => [

                'id' => $produit->getId(),

                'original_url' =>
                    $produit->getImageUrl()
                    ? 'http://127.0.0.1:8000/uploads/products/' . $produit->getImageUrl()
                    : 'assets/images/pro/1.jpg',

                'thumbnail_url' =>
                    $produit->getImageUrl()
                    ? 'http://127.0.0.1:8000/uploads/products/' . $produit->getImageUrl()
                    : 'assets/images/pro/1.jpg',

                'mime_type' => 'image/jpeg'
            ],

            // =========================
            // BRAND
            // =========================

            'brand' => [

                'id' => 1,

                'name' =>
                    $produit->getMarque()
                    ? $produit->getMarque()
                    : 'Brand',

                'slug' => strtolower(
                    str_replace(
                        ' ',
                        '-',
                        trim(
                            $produit->getMarque()
                            ? $produit->getMarque()
                            : 'brand'
                        )
                    )
                )
            ],

            // =========================
            // CATEGORY
            // =========================

            'categories' => [[

                'id' =>
                    $produit->getCategorie()
                    ? $produit->getCategorie()->getId()
                    : 1,

                'name' =>
                    $produit->getCategorie()
                    ? $produit->getCategorie()->getNom()
                    : 'Categorie',

                'slug' =>
                    $produit->getCategorie()
                    ? $produit->getCategorie()->getSlug()
                    : 'categorie'
            ]],

            // =========================
            // DESCRIPTION
            // =========================

            'description' =>
                $produit->getDescription(),

            'short_description' =>
                $produit->getDescription(),

            // =========================
            // EMPTY MULTIKART FIELDS
            // =========================

            'attributes' => [],

            'variation' => [],

            'variations' => [],

            'variation_galleries' => [],

            'selected_variant' => null,

            'reviews_count' => 5,

            'rating_count' => 5,

            'sku' =>
                'SKU-' . $produit->getId(),

            'is_return' => false,

            'is_free_shipping' => false,

            'is_external' => false,

            'is_random_related_products' => false
        ];

        return $this->json($data);
    }

    // =====================================================
    // CREATE PRODUCT
    // =====================================================

    #[Route('/api/produits', name: 'api_produit_create', methods: ['POST'])]
    public function createProduct(
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $produit = new Produit();
        $produit->setNom($data['nom'] ?? '');
        $produit->setPrix($data['prix'] ?? 0);
        $produit->setStock($data['stock'] ?? 0);
        $produit->setDescription($data['description'] ?? '');
        $produit->setMarque($data['marque'] ?? '');

        // Sanitize imageUrl
        $imageUrlData = $data['imageUrl'] ?? $data['image_url'] ?? '';
        if ($imageUrlData !== '') {
            if (str_contains($imageUrlData, '/uploads/')) {
                $parts = explode('/uploads/', $imageUrlData);
                $imageUrlData = end($parts);
                if (str_contains($imageUrlData, '/')) {
                    $subParts = explode('/', $imageUrlData);
                    $imageUrlData = end($subParts);
                }
            }
        }
        $produit->setImageUrl($imageUrlData);

        $produit->setTauxPromotion($data['taux_promotion'] ?? $data['tauxPromotion'] ?? 0);
        $produit->setStatus($data['status'] ?? true);

        $categorieData = $data['categorie'] ?? $data['categorie_id'] ?? $data['categorieId'] ?? null;
        if ($categorieData !== null) {
            $catId = $categorieData;
            if (is_string($categorieData) && str_contains($categorieData, '/')) {
                $parts = explode('/', $categorieData);
                $catId = end($parts);
            }
            $categorie = $em->getRepository(Categorie::class)->find($catId);
            if ($categorie) {
                $produit->setCategorie($categorie);
            }
        }

        $em->persist($produit);
        $em->flush();

        return $this->json([
            'id' => $produit->getId(),
            'message' => 'Produit créé avec succès'
        ], 201);
    }

    // =====================================================
    // UPDATE PRODUCT
    // =====================================================

    #[Route('/api/produits/{id}', name: 'api_produit_update', methods: ['PUT'])]
    public function updateProduct(
        int $id,
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse
    {
        $produit = $em->getRepository(Produit::class)->find($id);

        if (!$produit) {
            return $this->json([
                'message' => 'Produit introuvable'
            ], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['nom'])) $produit->setNom($data['nom']);
        if (isset($data['prix'])) $produit->setPrix($data['prix']);
        if (isset($data['stock'])) $produit->setStock($data['stock']);
        if (isset($data['description'])) $produit->setDescription($data['description']);
        if (isset($data['marque'])) $produit->setMarque($data['marque']);

        // Sanitize imageUrl on update
        $imageUrlData = $data['imageUrl'] ?? $data['image_url'] ?? null;
        if ($imageUrlData !== null) {
            if (str_contains($imageUrlData, '/uploads/')) {
                $parts = explode('/uploads/', $imageUrlData);
                $imageUrlData = end($parts);
                if (str_contains($imageUrlData, '/')) {
                    $subParts = explode('/', $imageUrlData);
                    $imageUrlData = end($subParts);
                }
            }
            $produit->setImageUrl($imageUrlData);
        }

        if (isset($data['taux_promotion'])) $produit->setTauxPromotion($data['taux_promotion']);
        if (isset($data['tauxPromotion'])) $produit->setTauxPromotion($data['tauxPromotion']);
        if (isset($data['status'])) $produit->setStatus($data['status']);

        $categorieData = $data['categorie'] ?? $data['categorie_id'] ?? $data['categorieId'] ?? null;
        if ($categorieData !== null) {
            $catId = $categorieData;
            if (is_string($categorieData) && str_contains($categorieData, '/')) {
                $parts = explode('/', $categorieData);
                $catId = end($parts);
            }
            $categorie = $em->getRepository(Categorie::class)->find($catId);
            if ($categorie) {
                $produit->setCategorie($categorie);
            }
        }

        $em->flush();

        return $this->json([
            'message' => 'Produit mis à jour avec succès'
        ]);
    }

    // =====================================================
    // DELETE PRODUCT
    // =====================================================

    #[Route('/api/produits/{id}', name: 'api_produit_delete', methods: ['DELETE'])]
    public function deleteProduct(
        int $id,
        EntityManagerInterface $em
    ): JsonResponse
    {
        $produit = $em->getRepository(Produit::class)->find($id);

        if (!$produit) {
            return $this->json([
                'message' => 'Produit introuvable'
            ], 404);
        }

        $em->remove($produit);
        $em->flush();

        return $this->json([
            'message' => 'Produit supprimé avec succès'
        ]);
    }
}