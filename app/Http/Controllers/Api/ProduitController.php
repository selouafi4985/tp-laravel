<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Produit\CreateProduitDTO;
use App\DTOs\Produit\UpdateProduitDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Produit\StoreProduitRequest;
use App\Http\Requests\Produit\UpdateProduitRequest;
use App\Http\Resources\ProduitResource;
use App\Services\ProduitService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProduitController extends Controller
{
    public function __construct(
        private readonly ProduitService $produitService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return ProduitResource::collection($this->produitService->getAll());
    }

    public function show(int $id): ProduitResource
    {
        return new ProduitResource($this->produitService->getById($id));
    }

    public function store(StoreProduitRequest $request): JsonResponse
    {
        $data = $request->validated();

        $dto = new CreateProduitDTO(
            nom: $data['nom'],
            prix: (float) $data['prix'],
            quantite: (int) $data['quantite']
        );

        $produit = $this->produitService->create($dto);

        return (new ProduitResource($produit))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateProduitRequest $request, int $id): JsonResponse
    {
        $data = $request->validated();

        $dto = new UpdateProduitDTO(
            nom: $data['nom'] ?? null,
            prix: isset($data['prix']) ? (float) $data['prix'] : null,
            quantite: isset($data['quantite']) ? (int) $data['quantite'] : null
        );

        $produit = $this->produitService->update($id, $dto);

        return (new ProduitResource($produit))->response();
    }

    public function destroy(int $id): Response
    {
        $this->produitService->delete($id);

        return response()->noContent();
    }
}