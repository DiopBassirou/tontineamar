<?php

namespace App\Http\Controllers;

use App\Models\Membres;
use App\Http\Requests\StoreMembresRequest;
use App\Http\Requests\UpdateMembresRequest;
use App\Models\Paiements;
use App\Models\Utilisateurs;
use Illuminate\Support\Facades\Hash;
use App\Models\Tontines;
use Carbon\Carbon;
use function Illuminate\Support\now;

class MembresController extends Controller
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
    public function store(StoreMembresRequest $request)
    {

        // $user = Utilisateurs::where('telephone', $request->telephone)
        //             ->orWhere('email', $request->email)
        //             ->first();

        // User n'existe pas → on le crée
        // if (!$user) {
            $user = Utilisateurs::create([
                'nom' => $request->nom,
                'telephone' => $request->telephone,
                'email' => $request->email,
                'password' => Hash::make('default1234'), // temporaire
            ]);

        //     $membre = Membres::create([
        //     'id_tontine' => $request->id_tontine,
        //     'id_utilisateur' => $user->id,
        //     'role' => $request->role,
        //     'position' => $request->position,
        //     'date_adhesion' => $request->date_adhesion,
        //     ]);

        // }else{

            // $existe = Membres::where([
            //     'id_tontine' => $request->id_tontine,
            //     'id_utilisateur' => $user->id
            // ])->exists();


            // if ($existe) {
            //     return response()->json([
            //         'message' => 'Cet utilisateur est déjà membre de cette tontine'
            //     ], 409); // 409 Conflict
            // }
                $membre = Membres::create([
                'id_tontine' => $request->id_tontine,
                'id_utilisateur' => $user->id,
                'role' => 'membre',
                'position' => $request->position,
                'date_adhesion' => now(),
                ]);
        // }



        return response()->json([
                'message' => 'Membre ajouté avec succès à la tontine',
                'id_utilisateur' => $user->id,
                'nom' => $user->nom,
        ], 201);

    }

    //je recupere les membre de la  tontine passer en parametre
    public function getMembreParTontine($id_tontine){
       
        $membre = Tontines::with(['membres' => function($query) {
                $query->select('id', 'id_tontine', 'id_utilisateur','role','position','statut_paiement' ) // champs de la table membres
                    ->with(['utilisateur' => function($q) {
                        $q->select('id', 'nom', 'telephone'); // champs de la table utilisateurs
                    }]);
            }])->select('id','nom','montant_cotisation')->where('id', $id_tontine)->get();

        return response()->json($membre,200);

    }

    public function suiviFinancement($id_tontine){
        // $membre=Tontines::with('paiements.utilisateur.membres')->find($id_tontine);
        // $membre = Tontines::with(['paiements' => function($query) {
        //         $query->select( 'id','id_tontine', 'id_utilisateur', 'date_versement', 'montant','mode_paiement') // champs de la table membres
        //             ->with(['utilisateur' => function($q) {
        //                 $q->select('id', 'nom', 'telephone')->with(['membres' => function($q) {
        //                 $q->select('id', 'id_tontine', 'id_utilisateur','role','position','statut_paiement');}]); // champs de la table utilisateurs
        //             }]);
        //     }])->select('id','nom','montant_cotisation')->where('id', $id_tontine)->get();
        // return response()->json($membre,200);

            $membre = Tontines::with(['paiements' => function($query) {
                    // Récupérer seulement les paiements avec l'ID maximum pour chaque utilisateur
                    $query->whereIn('id', function($subquery) {
                        $subquery->selectRaw('MAX(id)')
                                ->from('paiements')
                                ->groupBy('id_utilisateur');
                    })
                    ->select('id', 'id_tontine', 'id_utilisateur', 'date_versement', 'montant', 'mode_paiement')
                    ->with(['utilisateur' => function($q) {
                        $q->select('id', 'nom', 'telephone')
                        ->with(['membres' => function($q) {
                            $q->select('id', 'id_tontine', 'id_utilisateur', 'role', 'position', 'statut_paiement');
                        }]);
                    }]);
                }])
                ->select('id', 'nom', 'montant_cotisation')
                ->where('id', $id_tontine)
                ->get();
            $somme_paiement_recu = Paiements::where('id_tontine', $id_tontine)->sum('montant');
            $nombre_transaction = Paiements::where('id_tontine', $id_tontine)->count();
                 //je recupere le montant du a payer,la date de demarrage et la frequence de la tontine
            $infoTontine =Tontines::where('id',$id_tontine)->select('montant_cotisation','frequence','date_demarrage')->get();
            //je calcule le nombre de jour entre la date de demarrage et aujourd'hui
            if (is_string($infoTontine[0]->date_demarrage)) {
                $date_demarrage = Carbon::parse($infoTontine[0]->date_demarrage);
            } else {
                $date_demarrage = $infoTontine[0]->date_demarrage;
            }
            $nombre_jours=$date_demarrage ->diffInDays(now());
            if($infoTontine[0]->frequence === 'hebdomadaire'){
                $nombre_jours =floor($nombre_jours/7);
            }
            elseif($infoTontine[0]->frequence === 'mensuel'){
                $nombre_jours =floor($nombre_jours/30);
            }
            $nombre_membre = Membres::where('id_tontine', $id_tontine)->count();
            // return response()->json($nombre_jours,200);
            $montant_du=$nombre_membre * $nombre_jours * $infoTontine[0]->montant_cotisation;
            $retardement = $montant_du - $somme_paiement_recu;
            // $totalPayees_par_membre = Paiements::where('id_utilisateur', $id_utilisateur)
            // ->where('id_tontine', $id_tontine)
            // ->sum('montant');
                return response()->json([
                    'retardement' => $retardement,
                    'somme_paiement_recu' => $somme_paiement_recu,
                    'montant_du' => $montant_du,
                    'nombre_transaction' => $nombre_transaction,
                    'membre' => $membre
                ]);

    }

    /**
     * Display the specified resource.
     */
    public function show(Membres $membres)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Membres $membres)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMembresRequest $request, Membres $membres)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Membres $membres)
    {
        //
    }
}
