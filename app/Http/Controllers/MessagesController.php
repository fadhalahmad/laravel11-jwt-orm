<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Message;
use Tymon\JWTAuth\Facades\JWTAuth;

class MessagesController extends Controller
{
    public function store(Request $request){

        $user = JWTAuth::parseToken()->authenticate();

        $validator = Validator::make($request->all(), [
            'receiver_id' => 'required',
            'message_content' => 'required|string|max:225'
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $chat = Message::create([
            'sender_id' => $user->id,
            'receiver_id' => $request->receiver_id,
            'message_content' => $request->message_content
        ]);

        return response()->json([
            'success' => true,
            'message' => 'coment berhasil',
            'data' => $chat
        ], 201);

    }

    public function show($id){
        $data = Message::find($id);

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function getByUserId($user_id){
       $messages = Message::where('receiver_id', $user_id)->get();

       return response()->json([
        'success' => true,
        'message' => 'berhasil get data by id',
        'data' => $messages
    ]);

    }

    public function destroy($id){
        Message::destroy($id);
        return response()->json([
            'success' => true,
            'message' => 'berhasil Hapus'
        ]);
    }

}
