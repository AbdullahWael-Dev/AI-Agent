<?php

namespace App\Http\Controllers;

use App\Services\AgentService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct(
        private AgentService $agentService
    ) {}

    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string',
            'conversation_id' => 'required|string',
        ]);

        $reply = $this->agentService->run($validated['message'], $validated['conversation_id']);

        return response()->json([
            'message' => $validated['message'],
            'reply' => $reply,
        ]);
    }
}
