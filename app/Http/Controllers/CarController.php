<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    // Afficher toutes les voitures
    public function index()
    {
        return Car::with(['category', 'tags'])->get();
    }

    // Créer une nouvelle voiture
    public function store(Request $request)
    {
        $request->validate([
            'marque' => 'required|string',
            'modele' => 'required|string',
            'annee' => 'required|integer',
            'prix' => 'required|numeric',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'array'
        ]);

        $car = Car::create($request->only([
            'marque', 'modele', 'annee', 'prix', 'description', 'category_id'
        ]));

        if ($request->has('tags')) {
            $car->tags()->sync($request->tags);
        }

        return response()->json($car->load('category', 'tags'), 201);
    }

    // Afficher une voiture spécifique
    public function show($id)
    {
        return Car::with(['category', 'tags'])->findOrFail($id);
    }

    // Mettre à jour une voiture
    public function update(Request $request, $id)
    {
        $car = Car::findOrFail($id);

        $car->update($request->only([
            'marque', 'modele', 'annee', 'prix', 'description', 'category_id'
        ]));

        if ($request->has('tags')) {
            $car->tags()->sync($request->tags);
        }

        return response()->json($car->load('category', 'tags'));
    }

    // Supprimer une voiture
    public function destroy($id)
    {
        $car = Car::findOrFail($id);
        $car->delete();

        return response()->json(null, 204);
    }
}
