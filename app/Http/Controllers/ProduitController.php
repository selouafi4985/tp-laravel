<?php

namespace App\Http\Controllers;

use App\DTOs\Produit\CreateProduitDTO;
use App\Http\Requests\Produit\StoreProduitRequest;
use App\Http\Resources\ProduitResource;

use App\Models\Produit;

class ProduitController extends Controller
{
    public function index()
    {
        $produits = Produit::all();

        return view('produits.index', ['produits' => $produits]);
    }
    public function __construct(private ProduitService $produitService) {}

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
              ->response()->setStatusCode(201);
    }

    public function update(
        UpdateProduitRequest $request,
        Produit $produit,
        ProduitService $produitService
     ): ProduitResource {
       $dto = UpdateProduitDTO::fromArray($request->validated());
       $updatedProduit = $produitService->update($produit, $dto);

       return new ProduitResource($updatedProduit);
    }
}