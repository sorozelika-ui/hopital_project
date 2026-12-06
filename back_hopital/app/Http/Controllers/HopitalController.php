<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Hopital;

class HopitalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Hopital::query();
        //recherche par nom ou code
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%$search%")
                    ->orWhere('code', 'like', "%$search%");
            });
        }
        //tri acendant
        $hopitaux = $query->orderBy('nom', 'asc')->get();
        return response()->json(['message' => 'Liste des établissements sanitaires', 'data' => $hopitaux], 200);
    }


    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:10|unique:hopitaux,code',
            'nom' => 'required|string|max:150',
            'adresse' => 'required|string',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'ville' => 'required|string|max:100',
            'commune' => 'nullable|string|max:100',
            'pays' => 'nullable|string|max:100',
            'actif' => 'boolean'
        ]);

        $hopital = Hopital::create($request->all());

        return response()->json(['message' => 'Établissement sanitaire créé avec succès', 
        'data' => $hopital], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $hopital = Hopital::find($id);

        if (!$hopital) {
            return response()->json(['message' => 'Établissement sanitaire non trouvé'], 404);
        }

        return response()->json(['message' => 'Détails de l\'établissement sanitaire', 'data' => $hopital], 200);
    }


    public function update(Request $request, string $id)
    {
        $hopital = Hopital::find($id);

        if (!$hopital) {
            return response()->json(['message' => 'Établissement sanitaire non trouvé'], 404);
        }

        $request->validate([
            'code' => 'required|string|max:10|unique:hopitaux,code,' . $hopital->id,
            'nom' => 'required|string|max:150',
            'adresse' => 'required|string',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'ville' => 'required|string|max:100',
            'commune' => 'nullable|string|max:100',
            'pays' => 'nullable|string|max:100',
            'actif' => 'boolean'
        ]);

        $hopital->update($request->all());

        return response()->json(['message' => 'Établissement sanitaire mis à jour avec succès', 
        'data' => $hopital], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $hopital = Hopital::find($id);

        if (!$hopital) {
            return response()->json(['message' => 'Établissement sanitaire non trouvé'], 404);
        }

        $hopital->update(['actif' => false]);

        return response()->json(['message' => 'Établissement sanitaire désactivé avec succès'], 200);
    }
}
