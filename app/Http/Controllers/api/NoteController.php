<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use  App\Models\Note;
use App\Http\Resources\NoteResource;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    //

    public function index(){

        $notes = Note::select('note','id', 'title','user_id')->get();

        if ($notes->count() > 0) {
            
            return response()->json([
                 'status' => 200,
                'notes' => NoteResource::collection($notes)
            ]);
        }

    }


    public function store(Request $request){

        $CurrentUser = Auth::user();

        if (!$CurrentUser) {
            return response()->json(['message' => 'Unauthorized']);
        }

        $request->validate([
            'title' => 'required',
            'note' => 'required|string',
        ]);


         Note::create([
            'title' => $request->title,
            'note' => $request->note,
            'user_id' => $CurrentUser->id
        ]);


        return response()->json([
             'message' => "successfully create new note",
        ]);
    }


    public function show($id){


        try {

        $note = Note::findOrFail($id);


         return response()->json([
              'note' => new NoteResource($note)
            ],200);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

            return response()->json([
             'message' => 'No Record Found',
         ],404); 
        }
    }   



    public function update(Request $request,$id){   

        $request->validate([
         
            'title' => 'required',
             'note' => 'required'
        ]);


        $note = Note::findOrFail($id);

        $note->update([
             'title' => $request->title,
             'note' => $request->note
        ]);

        return response()->json([
           'message' => "successfully updated the $note->title",
        ],200);
    }





}
