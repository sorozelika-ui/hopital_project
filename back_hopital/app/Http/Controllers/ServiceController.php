<?php

namespace App\Http\Controllers;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
     /**
     * Afficher la liste des services.
     */
    public function index(Request $request)
    {
        $query = Service::query();

        // Recherche par nom ou par code
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%$search%")
                  ->orWhere('code', 'like', "%$search%");
            });
        }

        // Tri alphabétique
        $services = $query->orderBy('nom', 'asc')->get();

        return response()->json([
            'message' => 'Liste des services',
            'data' => $services
        ], 200);
    }

    /**
     * Créer un nouveau service.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:20|unique:services,code',
            'nom' => 'required|string|max:150',
            'description' => 'nullable|string',
            'actif' => 'sometimes|boolean'
        ]);

        $service = Service::create($data);

        return response()->json([
            'message' => 'Service créé avec succès',
            'data' => $service
        ], 201);
    }

    /**
     * Afficher un service précis.
     */
    public function show(string $id)
    {
        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'message' => 'Service non trouvé'
            ], 404);
        }

        return response()->json([
            'message' => 'Détails du service',
            'data' => $service
        ], 200);
    }

    /**
     * Modifier un service.
     */
    public function update(Request $request, string $id)
    {
        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'message' => 'Service non trouvé'
            ], 404);
        }

        $data = $request->validate([
            'code' => 'sometimes|required|string|max:20|unique:services,code,' . $service->id,
            'nom' => 'sometimes|required|string|max:150',
            'description' => 'sometimes|nullable|string',
            'actif' => 'sometimes|boolean'
        ]);

        if (empty($data)) {
            return response()->json([
                'message' => 'Aucune information à modifier'
            ], 422);
        }

        $service->update($data);

        return response()->json([
            'message' => 'Service mis à jour avec succès',
            'data' => $service
        ], 200);
    }

    /**
     * Désactiver un service.
     */
    public function destroy(string $id)
    {
        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'message' => 'Service non trouvé'
            ], 404);
        }

        $service->update(['actif' => false]);

        return response()->json([
            'message' => 'Service désactivé avec succès'
        ], 200);
    }
}
