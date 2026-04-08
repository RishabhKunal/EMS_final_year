<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.chat.index', [
            'messages' => $request->session()->get('chat.messages', []),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:4000'],
        ]);

        if (! config('services.openai.api_key')) {
            return back()->withErrors([
                'message' => 'Set OPENAI_API_KEY in your .env file to use the AI chatbot.',
            ])->withInput();
        }

        $messages = $request->session()->get('chat.messages', []);
        $messages[] = [
            'role' => 'user',
            'content' => $validated['message'],
        ];

        $payload = [
            'model' => config('services.openai.model', 'gpt-5.2'),
            'instructions' => 'You are a helpful general AI assistant inside a Laravel employee management app. Answer clearly and concisely.',
            'input' => $validated['message'],
        ];

        $previousResponseId = $request->session()->get('chat.previous_response_id');

        if ($previousResponseId) {
            $payload['previous_response_id'] = $previousResponseId;
        }

        $response = Http::withToken(config('services.openai.api_key'))
            ->acceptJson()
            ->post('https://api.openai.com/v1/responses', $payload);

        if ($response->failed()) {
            $errorMessage = $response->json('error.message') ?? 'Unable to reach OpenAI right now.';

            return back()->withErrors([
                'message' => $errorMessage,
            ])->withInput();
        }

        $data = $response->json();
        $assistantMessage = $this->extractOutputText($data) ?? 'No response text was returned.';

        $messages[] = [
            'role' => 'assistant',
            'content' => $assistantMessage,
        ];

        $request->session()->put('chat.messages', $messages);
        $request->session()->put('chat.previous_response_id', $data['id'] ?? null);

        return redirect()->route('chat.index');
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget('chat.messages');
        $request->session()->forget('chat.previous_response_id');

        return redirect()->route('chat.index')->with('success', 'Chat cleared successfully.');
    }

    private function extractOutputText(array $data): ?string
    {
        $output = $data['output'] ?? [];

        foreach ($output as $item) {
            if (($item['type'] ?? null) !== 'message') {
                continue;
            }

            foreach (($item['content'] ?? []) as $content) {
                if (($content['type'] ?? null) === 'output_text' && ! empty($content['text'])) {
                    return $content['text'];
                }
            }
        }

        return null;
    }
}
