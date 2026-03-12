<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InteractionController extends Controller
{
    public function index(Request $request)
    {
        $nom = $request->get('nom');
        $famille = $request->get('famille');

        $familles = DB::table('famille')->get();

        $medicaments = DB::table('medicament')
            ->join('famille', 'medicament.id_famille', '=', 'famille.id_famille')
            ->select('medicament.*', 'famille.lib_famille');

        if (!empty($nom)) {
            $medicaments->where('medicament.nom_commercial', 'like', '%' . $nom . '%');
        }

        if (!empty($famille)) {
            $medicaments->where('medicament.id_famille', '=', $famille);
        }

        $medicaments = $medicaments->get();

        $interactions = DB::table('interagir')
            ->join('medicament as m1', 'interagir.id_medicament', '=', 'm1.id_medicament')
            ->join('medicament as m2', 'interagir.med_id_medicament', '=', 'm2.id_medicament')
            ->select(
                'interagir.id_medicament',
                'interagir.med_id_medicament',
                'm1.nom_commercial as medicament1',
                'm2.nom_commercial as medicament2'
            )
            ->get();

        return view('listeInteractions', compact('medicaments', 'familles', 'nom', 'famille', 'interactions'));
    }

    public function create($id)
    {
        $medicaments = DB::table('medicament')->get();

        $medicamentSelectionne = DB::table('medicament')
            ->where('id_medicament', $id)
            ->first();

        $interactionsBrutes = DB::table('interagir')
            ->join('medicament as m1', 'interagir.id_medicament', '=', 'm1.id_medicament')
            ->join('medicament as m2', 'interagir.med_id_medicament', '=', 'm2.id_medicament')
            ->select(
                'interagir.id_medicament',
                'interagir.med_id_medicament',
                'm1.nom_commercial as medicament1',
                'm2.nom_commercial as medicament2'
            )
            ->where('interagir.id_medicament', $id)
            ->orWhere('interagir.med_id_medicament', $id)
            ->get();

        $interactions = [];

        foreach ($interactionsBrutes as $interaction) {
            if ($interaction->id_medicament == $id) {
                $autreMedicament = $interaction->medicament2;
            } else {
                $autreMedicament = $interaction->medicament1;
            }

            $interactions[] = (object) [
                'medicamentSelectionne' => $medicamentSelectionne->nom_commercial,
                'autreMedicament' => $autreMedicament
            ];
        }

        return view('ajoutInteraction', compact(
            'medicaments',
            'medicamentSelectionne',
            'interactions'
        ));
    }

    public function store(Request $request)
    {
        if ($request->medicament1 == $request->medicament2) {
            return redirect('/interactions/ajouter/' . $request->medicament1)
                ->with('erreur', 'Vous ne pouvez pas sélectionner le même médicament deux fois.');
        }

        $existe = DB::table('interagir')
            ->where('id_medicament', $request->medicament1)
            ->where('med_id_medicament', $request->medicament2)
            ->exists();

        if ($existe) {
            return redirect('/interactions/ajouter/' . $request->medicament1)
                ->with('erreur', 'Cette interaction existe déjà.');
        }

        DB::table('interagir')->insert([
            'id_medicament' => $request->medicament1,
            'med_id_medicament' => $request->medicament2
        ]);

        return redirect('/interactions/ajouter/' . $request->medicament1)
            ->with('success', 'Interaction ajoutée avec succès.');
    }

    public function liste()
    {
        $interactions = DB::table('interagir')
            ->join('medicament as m1', 'interagir.id_medicament', '=', 'm1.id_medicament')
            ->join('medicament as m2', 'interagir.med_id_medicament', '=', 'm2.id_medicament')
            ->select(
                'interagir.id_medicament',
                'interagir.med_id_medicament',
                'm1.nom_commercial as medicament1',
                'm2.nom_commercial as medicament2'
            )
            ->get();

        return view('listeInteractionsEnregistrees', compact('interactions'));
    }
}
