<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $conversations = Conversation::query()
            ->where('user_id', $user->id)
            ->orderByDesc(DB::raw('COALESCE(last_message_at, updated_at)'))
            ->get();

        // If a conversation is open
        $activeId = $request->query('c');
        $activeConversation = null;
        $messages = collect();

        if ($activeId) {
            $activeConversation = Conversation::where('user_id', $user->id)->findOrFail($activeId);
            $messages = $activeConversation->messages()->orderBy('created_at')->get();
        }

        return view('chat.index', [
            'conversations' => $conversations,
            'activeConversation' => $activeConversation,
            'messages' => $messages,
        ]);
    }

    public function create(Request $request)
    {
        $user = $request->user();

        $conv = Conversation::create([
            'user_id' => $user->id,
            'title' => 'New chat',
            'subtitle' => 'Start a conversation with Yasmin',
            'last_message_at' => null,
        ]);

        return response()->json([
            'conversation' => $conv,
        ]);
    }

    public function show(Request $request, Conversation $conversation)
    {
        abort_unless($conversation->user_id === $request->user()->id, 403);

        $messages = $conversation->messages()->orderBy('created_at')->get();

        return response()->json([
            'conversation' => $conversation,
            'messages' => $messages,
        ]);
    }

    public function destroy(Request $request, Conversation $conversation)
    {
        abort_unless($conversation->user_id === $request->user()->id, 403);

        $conversation->delete();

        return response()->json(['ok' => true]);
    }

    public function send(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'conversation_id' => ['nullable', 'integer'],
            'message' => ['nullable', 'string', 'max:20000'],
            'deepthink' => ['nullable', 'in:0,1'],
            'websearch' => ['nullable', 'in:0,1'],
            'files.*' => ['nullable', 'file', 'max:10240'], // 10MB each
        ]);

        $text = trim((string)($validated['message'] ?? ''));
        $files = $request->file('files', []);

        if ($text === '' && empty($files)) {
            return response()->json(['message' => 'Message or files are required.'], 422);
        }

        // Ensure conversation exists or create new automatically
        $conversation = null;
        if (!empty($validated['conversation_id'])) {
            $conversation = Conversation::where('user_id', $user->id)->findOrFail((int)$validated['conversation_id']);
        } else {
            $conversation = Conversation::create([
                'user_id' => $user->id,
                'title' => null,
                'subtitle' => null,
                'last_message_at' => null,
            ]);
        }

        // Store attachments
        $attachments = [];
        foreach ($files as $file) {
            $path = $file->store('yasmin_uploads/' . $user->id, 'public');
            $attachments[] = [
                'name' => $file->getClientOriginalName(),
                'path' => $path,
                'mime' => $file->getMimeType(),
                'size' => $file->getSize(),
                'url'  => Storage::url($path),
            ];
        }

        // Save user message
        $userMsg = Message::create([
            'conversation_id' => $conversation->id,
            'role' => 'user',
            'content' => $text === '' ? null : $text,
            'attachments' => $attachments ?: null,
            'status' => 'sent',
        ]);

        // Update title/subtitle if first user message and no title yet
        if (!$conversation->title) {
            [$title, $subtitle] = $this->makeTitleSubtitle($text, $attachments);
            $conversation->title = $title;
            $conversation->subtitle = $subtitle;
        }

        $conversation->last_message_at = Carbon::now();
        $conversation->save();

        // ✅ For now we return a placeholder reply.
        // Next step: connect your Python/Ollama pipeline here.
        $replyText = $this->mockAssistantReply($text, (bool)($validated['deepthink'] ?? false), (bool)($validated['websearch'] ?? false));

        $assistantMsg = Message::create([
            'conversation_id' => $conversation->id,
            'role' => 'assistant',
            'content' => $replyText,
            'attachments' => null,
            'status' => 'sent',
        ]);

        return response()->json([
            'conversation' => $conversation,
            'user_message' => $userMsg,
            'assistant_message' => $assistantMsg,
        ]);
    }

    private function makeTitleSubtitle(string $text, array $attachments): array
    {
        $clean = trim(preg_replace('/\s+/', ' ', $text));
        $clean = mb_substr($clean, 0, 140);

        // Title: short first phrase
        $title = $clean !== '' ? $clean : 'Files';
        $title = preg_split('/[.?!\n]/u', $title)[0] ?? $title;
        $title = trim($title);
        if (mb_strlen($title) > 44) $title = mb_substr($title, 0, 44) . '…';

        // Subtitle: hint + attachments count
        $subtitle = '';
        if (!empty($attachments)) {
            $subtitle = count($attachments) . ' attachment' . (count($attachments) > 1 ? 's' : '');
            if ($clean !== '') $subtitle .= ' · ' . mb_substr($clean, 0, 60) . (mb_strlen($clean) > 60 ? '…' : '');
        } else {
            $subtitle = mb_substr($clean, 0, 70) . (mb_strlen($clean) > 70 ? '…' : '');
        }

        if ($subtitle === '') $subtitle = 'Conversation with Yasmin';

        return [$title ?: 'New chat', $subtitle];
    }

    private function mockAssistantReply(string $text, bool $deepthink, bool $websearch): string
    {
        $flags = [];
        if ($deepthink) $flags[] = 'DeepThink';
        if ($websearch) $flags[] = 'Search';
        $mode = $flags ? (' (' . implode(' + ', $flags) . ')') : '';

        return "I got you{$mode}. Tell me what outcome you want, and I’ll guide you step-by-step.";
    }
}