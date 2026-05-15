# API Concepts Guide

This document explains how APIs work in the context of the InterviewPrep Laravel application.

---

## 1. What is an API?

An API (Application Programming Interface) allows two applications to communicate with each other. In this project, your Laravel app acts as the "client" that sends requests to an external service.

```
Your Laravel App  ──POST──▶  Groq's Servers  ──▶  Returns JSON with questions
```

No magic involved — you're simply making an HTTP request from PHP instead of from a browser.

---

## 2. HTTP Verbs + Headers

Every HTTP request has three key parts:

### The Verb
- Tells the server what you want to do
- **POST** is used for the Groq API because you're sending data (your prompt) and expecting a response back

### The URL
- The exact address of the resource:
```
https://api.groq.com/openai/v1/chat/completions
```

### The Headers
- Metadata sent alongside the request
- Two important headers:
  - `Content-Type: application/json` — "I'm sending JSON"
  - `Authorization: Bearer YOUR_KEY` — "here's my identity proof"

The Authorization header lets the API know who you are. "Bearer" is a convention meaning "the token that follows is a bearer token."

---

## 3. JSON — the Language of APIs

APIs communicate using JSON (JavaScript Object Notation). It resembles a PHP array but is actually a string:

```json
{
  "model": "llama3-8b-8192",
  "messages": [
    { "role": "user", "content": "Give me 5 interview questions about Eloquent" }
  ]
}
```

**PHP functions:**
- `json_encode()` — converts PHP array to JSON string
- `json_decode($string, true)` — converts JSON string to PHP array

Laravel's Http:: facade handles encoding automatically when you pass an array — you never call `json_encode()` manually.

---

## 4. API Keys

An API key is a secret password that identifies your account. Every request costs credits. If your key leaks, someone else can spend your credits.

### The Rule
The key lives in `.env`, gets read via `config()`, and never appears in any PHP file or git commit.

```php
// .env (never committed)
GROQ_API_KEY=gsk_abc123...

// .env.example (committed — shows the key name but no value)
GROQ_API_KEY=
```

```php
// config/services.php
'groq' => [
    'key' => env('GROQ_API_KEY'),
],
```

```php
// Anywhere in PHP — read it like this, never env() directly in app code
$key = config('services.groq.key');
```

---

## 5. Laravel's Http:: Facade

Laravel ships with a built-in HTTP client. Zero packages needed. It wraps PHP's cURL and provides a clean fluent API.

### Anatomy of Every Call

```php
use Illuminate\Support\Facades\Http;

$response = Http::withHeaders([           // ← set headers
        'Authorization' => 'Bearer ' . config('services.groq.key'),
        'Content-Type'  => 'application/json',
    ])
    ->timeout(15)                         // ← fail after 15s (don't hang forever)
    ->post(                               // ← HTTP verb
        'https://api.groq.com/openai/v1/chat/completions',  // ← URL
        [...]                             // ← body (auto-encoded to JSON)
    );
```

### Key Response Methods

```php
$response->ok();                     // true if status 200–299
$response->failed();                 // true if status 400+
$response->status();                // e.g. 401, 429, 200
$response->json();                   // decode body to PHP array
$response->json('choices.0.message.content'); // dot-notation access
$response->body();                  // raw string body (for logging)
```

---

## 6. The Groq API Call — Full Payload

The Groq API follows the OpenAI format. This is the exact array you'll pass as the body:

```php
[
    'model'      => 'llama3-8b-8192',   // which LLM to use
    'max_tokens' => 800,                 // cap the response length
    'messages'   => [
        [
            'role'    => 'system',       // tells the AI how to behave
            'content' => 'You are a senior technical interviewer. Return ONLY a JSON array of exactly 5 interview questions. No intro, no markdown, just the raw JSON array.',
        ],
        [
            'role'    => 'user',         // the actual prompt
            'content' => "Concept: {$concept->title}\nLevel: {$concept->difficultyLabel}\nExplanation: {$concept->explanation}\n\nGenerate 5 technical interview questions. Return ONLY a JSON array of 5 strings.",
        ],
    ],
]
```

### Why Two Messages?

- **System message** — sets the AI's persona and output format
- **User message** — the actual input

This two-message pattern is standard across all chat APIs.

### Why "Return ONLY a JSON array"?

Without that instruction, the AI might respond with:
> "Sure! Here are 5 great questions: ```json ["Q1", "Q2"...]```"

That markdown wrapping breaks your `json_decode()`. The system prompt forces the model to return raw JSON you can parse directly.

---

## 7. Parsing the Response + Saving to DB

The API returns something like this:

```json
{
  "choices": [
    {
      "message": {
        "role": "assistant",
        "content": "[\"What is the N+1 problem in Eloquent?\", \"How do you use eager loading?\", \"...\", \"...\", \"...\"]"
      }
    }
  ]
}
```

Notice: `content` is a **string** that contains JSON, not JSON itself. You need two steps:

```php
// Step 1 — get the text content from the response
$content = $response->json('choices.0.message.content');
// $content = '["What is the N+1 problem?", "How do you use eager loading?", ...]'

// Step 2 — decode that string into a PHP array
$questions = json_decode($content, true);
// $questions = ["What is the N+1 problem?", "How do you use eager loading?", ...]
```

Then save to the database:

```php
// The 'questions' column is cast to 'array' in the model
// Laravel automatically runs json_encode() when saving
$generation = GeneratedQuestion::create([
    'concept_id' => $concept->id,
    'questions'  => $questions,   // PHP array → stored as JSON string in DB
]);
```

When you read it back, Laravel automatically runs `json_decode()` — so `$generation->questions` is always a PHP array in your Blade views.

---

## 8. Error Handling — The Non-Negotiable Part

Three things can go wrong. Handle all three:

```php
try {
    $response = Http::withHeaders([...])
        ->timeout(15)
        ->post($this->endpoint, $payload);

    // ❶ API returned an error status (401 wrong key, 429 rate limit, 500 server error)
    if ($response->failed()) {
        Log::error('Groq API error', [
            'status' => $response->status(),
            'body'   => $response->body(),
        ]);
        return null;
    }

    $content   = $response->json('choices.0.message.content');
    $questions = json_decode($content, true);

    // ❷ The model returned something but it wasn't valid JSON or wasn't 5 questions
    if (!is_array($questions) || count($questions) !== 5) {
        Log::error('Groq malformed response', ['content' => $content]);
        return null;
    }

    return GeneratedQuestion::create([
        'concept_id' => $concept->id,
        'questions'  => $questions,
    ]);

// ❸ Network is down, DNS failure, timeout — the request never reached Groq
} catch (\Exception $e) {
    Log::error('GroqService exception', ['message' => $e->getMessage()]);
    return null;
}
```

### Controller Handling

```php
$generation = $groqService->generateInterviewQuestions($concept);

if (!$generation) {
    // Service returned null → one of the 3 failures above happened
    return back()->with('error', 'La génération a échoué. Réessaie dans quelques secondes.');
}

return back()->with('success', '5 questions générées avec succès.');
```

The user sees a clean flash message. Never a blank page, never a stack trace.