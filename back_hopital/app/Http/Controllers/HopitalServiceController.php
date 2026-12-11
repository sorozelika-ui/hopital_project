<?php

namespace App\Http\Controllers;

use App\Models\HopitalService;
use App\Models\Hopital;
use App\Models\Service;
use Illuminate\Http\Request;

class HopitalServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $hopitalServices = HopitalService::with(['hopital', 'service'])->get();
        return response()->json(['message' => 'Liste des services des établissements
        sanitaires', 'data' => $hopitalServices], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'hopital_id' => 'required|exists:hopitaux,id',
            'service_id' => 'required|exists:services,id',
            'tarif' => 'required|integer|min:0',
            'actif' => 'boolean'
        ]);

        //verifie s'il existe déjà un service pour l'hopital
        $existe = HopitalService::where('hopital_id', $request->hopital_id)
            ->where('service_id', $request->service_id)
            ->exists();

            if($existe){
                return response()->json(['message' => 'Ce service existe déjà pour cet établissement sanitaire'], 409);
            }
            $hopitalService = HopitalService::create($request->all());
            return response()->json(['message' => 'Service créé avec succès', 'data' => $hopitalService], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $hopitalService = HopitalService::with(['hopital', 'service'])->find($id);

        if (!$hopitalService) {
            return response()->json(['message' => 'Service non trouvé'], 404);
        }

        return response()->json(['message' => 'Détails du service', 'data' => $hopitalService], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $hopitalService = HopitalService::find($id);
        if (!$hopitalService) {
            return response()->json(['message' => 'Service non trouvé'], 404);
        }

        $request->validate([
            'hopital_id' => 'required|exists:hopitaux,id',
            'service_id' => 'required|exists:services,id',
            'tarif' => 'required|integer|min:0',
            'actif' => 'boolean'
        ]);

        $hopitalService->update($request->all());
        return response()->json(['message' => 'Service mis à jour avec succès', 'data' => $hopitalService], 200);

        if(empty($request->all())){
            return response()->json(['message' => 'Aucune donnée fournie pour la mise à jour'], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $hopitalService = HopitalService::find($id);

        if (!$hopitalService) {
            return response()->json(['message' => 'Service non trouvé'], 404);
        }

        $hopitalService->update(['actif' => false]);
        return response()->json(['message' => 'Service désactivé avec succès'], 200);
    }
}
