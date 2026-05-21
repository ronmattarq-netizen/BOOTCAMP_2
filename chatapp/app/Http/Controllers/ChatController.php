<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class ChatController extends Controller
{
    public function index()
    {
        if (!session('user')) {
            return redirect('/');
        }

        return view('chat');
    }

    public function send(Request $request)
    {
        $user = session('user');

        Message::create([
            'user_id' => $user->id,
            'message' => $request->message
        ]);

        return redirect('/chat');
    }

    public function fetch()
    {
        $messages = Message::with('user')
                    ->orderBy('id', 'asc')
                    ->get();

        return response()->json($messages);
    }

        public function deleteAll()
    {
        // Double-check authorization on the backend
        if (!session()->has('user') || session('user')->role !== 'admin') {
            return redirect('/chat')->with('error', 'Unauthorized action.');
        }

        // Assuming your model is named Message, this will empty the table.
        // Make sure to import the Model at the top of your controller (e.g., use App\Models\Message;)
        Message::truncate();
        
        // Alternatively, if truncate() causes issues with foreign keys, use:
        // \App\Models\Message::query()->delete();

        return redirect('/chat');
    }


}