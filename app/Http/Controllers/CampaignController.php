<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Seuls les utilisateurs connectés gèrent les campagnes
    }

    public function index()
    {
        $campaigns = Campaign::all();
        return view('campaigns.index', compact('campaigns'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required',
        'description' => 'required',
        'goal' => 'required|numeric'
    ]);

    Campaign::create($validated);

    // Redirection vers la liste principale avec le message de succès
    return redirect()->route('campaigns.index')->with('success', 'Campagne ajoutée avec succès !');
}

    public function destroy($id)
    {
        $campaign = Campaign::findOrFail($id);
        $campaign->delete();

        return redirect()->route('campaigns.index')
            ->with('success', 'La campagne a été supprimée avec succès.');
    }

    public function create()
    {
        return view('campaigns.create');
    }
}
