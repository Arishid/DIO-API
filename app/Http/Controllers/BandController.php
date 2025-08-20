<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BandController extends Controller
{
    //
    public function getAll()
    {
        $bands = $this->getBand();
        return  $bands;
    }

    protected function getBand()
    {
        $bandas [] = [
            'id' => 1,
            'name' => 'Hello World',
        ];
        $bandas [] = [
            'id' => 2,
            'name' => 'FIM World',
        ];
        return  $bandas;
    }

    public function getBandById($id)
    {

        $bands = $this->getBand();

        foreach ($bands as $band) {
            if ($band['id'] == intval($id)) 
            {
                return $band;
            }
        }
        return [
            'message' => 'Band not found',
        ];
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required'
        ]);
        return response()->json($validated);
    }
}
