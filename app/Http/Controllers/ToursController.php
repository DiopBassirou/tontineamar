<?php

namespace App\Http\Controllers;

use App\Models\Tours;
use App\Http\Requests\StoreToursRequest;
use App\Http\Requests\UpdateToursRequest;
use App\Models\Membres;

class ToursController extends Controller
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

    public function validerTour($id_tour){
        //je update le statut tout en faisant execute
        $tour=Tours::find($id_tour);
        $tour->statut='execute';
        $tour->save();
        return response()->json($tour,201);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreToursRequest $request)
    {
        //
        $id_user= $request->id_utilisateur;
        $membre= Membres::where(['id_utilisateur'=>$id_user,'id_tontine'=>$request->id_tontine])->first();
        if($membre){
            $is_membre_tour_exist= Tours::where(['id_utilisateur'=>$id_user,'id_tontine'=>$request->id_tontine,'periode'=>$membre->position])->first();
            if($is_membre_tour_exist){
                return response()->json([
                    'message' => 'Le tour pour ce membre existe déjà dans cette tontine'
                ], 409); // 409 Conflict
            }
            $postion_membre= $membre->position;
            $tour=new Tours();
            $tour->id_tontine=$request->id_tontine;
            $tour->id_utilisateur=$request->id_utilisateur;
            $tour->periode=$postion_membre;
            $tour->date_prevue=$request->date_prevue;
            $tour->montant_recu=0;
            $tour->date_reception=null;
            $tour->statut='planifie';
            $tour->save();
            return response()->json(
                [
                    'message' => 'Tour créé avec succès',
                    $tour], 201);
        }else{
            return response()->json([
                'message' => "L'utilisateur n'est pas membre de cette tontine"
            ], 404); // 404 Not Found
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Tours $tours)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tours $tours)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateToursRequest $request, Tours $tours)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tours $tours)
    {
        //
    }
}
