<?php

namespace App\Http\Controllers;

use App\Models\Tontines;
use App\Http\Requests\StoreTontinesRequest;
use App\Http\Requests\UpdateTontinesRequest;
use App\Models\Membres;
use App\Models\Utilisateurs;
use BcMath\Number;

class TontinesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTontinesRequest $request)
    {

        // je recupere l'id de user sur le url et  j'ajoute ca sur les donnes a inserer
        // $id_user_connecter = $request->route('id_user_connecter');
        // $request->merge(['id_utilisateur' => $id_user_connecter]);
        $tontines = Tontines::create($request->all());

        Membres::create([
            'id_tontine' => $tontines->id,
            'id_utilisateur' => $request->id_utilisateur,
            'role' => 'tresorier',
            'position' => 1,
            'date_adhesion' => now(),
            ]);
        return response()->json([
            'message' => 'Tontine créée avec succès',
            'id_tontine' => $tontines->id,
            'id_utilisateur' => $tontines->id_utilisateur,
            'nom' => $tontines->nom,
            'description' => $tontines->description,
            'montant' => $tontines->montant,
            'frequence' => $tontines->frequence,
            'date_debut' => $tontines->date_debut,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Tontines $tontines)
    {
        //je recupere tout les tontine ou cette utilisateur est tresorie ou gestionnaire
        return response()->json($tontines,200);
    }

    //je recupere tout les tontine ou cette utilisateur est  fait partie
    public function tontinesParUtilisateur($id_utilisateur)
    {
         $membre = Utilisateurs::with(['membres' => function($query) {
                $query->select('id', 'id_tontine', 'id_utilisateur','role') // champs de la table membres
                    ->with(['tontines' => function($q) {
                        $q->select('id', 'nom', 'montant_cotisation','frequence'); // champs de la table utilisateurs
                    }]);
            }])->select('id','nom')->where('id', $id_utilisateur)->get();
        return response()->json( $membre ,200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tontines $tontines)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTontinesRequest $request, Tontines $tontines)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tontines $tontines)
    {
        //
    }
}
