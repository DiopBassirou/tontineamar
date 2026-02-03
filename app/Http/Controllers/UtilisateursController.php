<?php

namespace App\Http\Controllers;

use App\Models\Utilisateurs;
use App\Http\Requests\StoreUtilisateursRequest;
use App\Http\Requests\UpdateUtilisateursRequest;
use App\Models\Membres;
use App\Models\Paiements;
use App\Models\Tontines;
use App\Models\Tours;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UtilisateursController extends Controller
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
    public function login(Request $request)
    {
        //
        $credentials = $request->only('telephone', 'password');
        if (Auth::attempt($credentials)){
            $user=Auth::user();
            return response()->json($user, 200);
        }else{
            return response()->json(['message' => 'Telephone ou mot de passe incorrect'],401);
        }
    }

    public function dashbord(Request $request){
        $id_user_connecter = $request->route('id_user_connecter');
        $id_tontine_choisir = $request->route('id_tontine_choisir');

        $user=Utilisateurs::find($id_user_connecter);
        $tontine_exist=Tontines::find($id_tontine_choisir);
        if(!$tontine_exist){
            return response()->json(['success'=>false,'message' => 'tontine n\'existe pas'],401);
        }
        // if($user){
            // $membre=Membres::where(['id_utilisateur'=>$id_user_connecter,'id_tontine'=>$id_tontine_choisir])->first();
            // if($membre){
                    // $user_membre = $membre->id_utilisateur;
                    // $positons = $membre->position;
                    // $id_tontine = $membre->id_tontine;
                    $les_tours_prevues = Tours::with('utilisateur')->where(['id_tontine'=>$id_tontine_choisir,'statut'=>'planifie'])->get();
                    $les_tours_execute = Tours::with('utilisateur')->where(['id_tontine'=>$id_tontine_choisir,'statut'=>'execute'])->get();

                    // $historique_paiements =Paiements::with('tontines')->where(['id_tontine'=>$id_tontine_choisir])
                    // je veux recuperer les paiement concer une tontine avec ces users
                    $historique_paiements=Paiements::with('utilisateur')->where(['id_tontine'=>$id_tontine_choisir])->get();
                    $somme_verser = Paiements::where(['id_tontine'=>$id_tontine_choisir])->sum('montant');
                    $membre = Tontines::with(['membres' => function($query) {
                        $query->select('id', 'id_tontine', 'id_utilisateur','role','position','statut_paiement' ) // champs de la table membres
                            ->with(['utilisateur' => function($q) {
                                $q->select('id', 'nom', 'telephone'); // champs de la table utilisateurs
                            }]);
                    }])->select('id','nom','montant_cotisation','frequence','date_demarrage','date_fin','nombre_max_membres')->where('id', $id_tontine_choisir)->get();


                    return response()->json([
                        'somme_verser'=>$somme_verser,
                        'les_tours_prevues'=>$les_tours_prevues,
                        'les_tours_execute'=>$les_tours_execute,
                        'historique_paiements'=>$historique_paiements,
                        'tontine'=>$membre
                    ], 200);

            // }
        // }else{
        //     return response()->json(['message' => 'Utilisateur non trouve'],404);
        // }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUtilisateursRequest $request)
{
    $data = $request->validated();

    if (Utilisateurs::where('telephone', $data['telephone'])->exists()) {
        return response()->json([
            'success' => false,
        ], 409);
    }

    try {

        $data['password'] = bcrypt($data['password']);
        $data['is_active']=true;
        $utilisateur = Utilisateurs::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Utilisateur créé avec succès',
            'data' => $utilisateur
        ], 201);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la création de l\'utilisateur',
            'error' => config('app.debug') ? $e->getMessage() : null
        ], 500);
    }
}




    public function updatePassword(Request $request, $id){
        // je verifi est ce que l'encien password est correct si oui je veirife est ce que le new password et confirmer password sont meme si oui je update le password
        $utilisateurs= Utilisateurs::find($id);
        if($utilisateurs){
            $ancien_password = $request->input('ancien_password');
            $new_password = $request->input('new_password');
            $confirmer_password = $request->input('confirmer_password');
            if (password_verify($ancien_password, $utilisateurs->password)){
                if ($new_password == $confirmer_password){
                    $utilisateurs->password = bcrypt($new_password);
                    $utilisateurs->save();
                    return response()->json(['message' => 'Password mis a jour avec succes'],200);
                }else{
                    return response()->json(['message' => 'New password et confirmer password ne sont pas meme'],400);
                }
            }else{
                return response()->json(['message' => 'Ancien password est incorrect'],400);
            }
        }

    }
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        // return response()->json( $utilisateurs, 200);
         $utilisateur = Utilisateurs::find($id);

    if (!$utilisateur) {
        return response()->json([
            'success'=>false,
            'message' => 'Utilisateur non trouvé'
        ], 404);
    }

    return response()->json($utilisateur, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Utilisateurs $utilisateurs)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUtilisateursRequest $request, Utilisateurs $utilisateurs)
    {
        //
        $utilisateurs->update($request->all());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Utilisateurs $utilisateurs)
    {
        //
        $utilisateurs->delete();
    }
}
