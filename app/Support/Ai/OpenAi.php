<?php

namespace App\Support\Ai;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

/**
 * Cliente mínimo de la API de OpenAI (Chat Completions).
 * La clave se toma del back office (guardada cifrada) o de OPENAI_API_KEY en .env.
 */
class OpenAi
{
    public const MODELS = [
        'gpt-5-mini' => 'GPT-5 mini (rápido y económico — recomendado)',
        'gpt-5' => 'GPT-5 (máxima calidad)',
        'gpt-5-nano' => 'GPT-5 nano (el más barato)',
        'gpt-4.1-mini' => 'GPT-4.1 mini',
        'gpt-4o-mini' => 'GPT-4o mini',
    ];

    public static function apiKey(): ?string
    {
        $stored = setting('ai.api_key');

        if (filled($stored)) {
            try {
                return Crypt::decryptString($stored);
            } catch (Throwable) {
                return null;
            }
        }

        return config('services.openai.key');
    }

    public static function isConfigured(): bool
    {
        return filled(self::apiKey());
    }

    public static function model(): string
    {
        return setting('ai.model') ?: config('services.openai.model', 'gpt-5-mini');
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     * @return array{content: string, tokens: ?int}
     */
    public function chat(array $messages, bool $json = false, ?string $model = null): array
    {
        $key = self::apiKey();

        if (blank($key)) {
            throw new RuntimeException('Falta la clave de la API de OpenAI. Cargala en Ajustes › Inteligencia artificial.');
        }

        $payload = [
            'model' => $model ?? self::model(),
            'messages' => $messages,
        ];

        if ($json) {
            $payload['response_format'] = ['type' => 'json_object'];
        }

        try {
            $response = Http::withToken($key)
                ->acceptJson()
                ->timeout(120)
                ->retry(2, 1500, throw: false)
                ->post(rtrim(config('services.openai.base_url', 'https://api.openai.com/v1'), '/') . '/chat/completions', $payload);
        } catch (ConnectionException) {
            throw new RuntimeException('No se pudo conectar con OpenAI. Probá de nuevo en unos segundos.');
        }

        if ($response->failed()) {
            $message = $response->json('error.message') ?? $response->body();
            throw new RuntimeException('OpenAI respondió con un error: ' . mb_strimwidth((string) $message, 0, 300, '…'));
        }

        return [
            'content' => (string) $response->json('choices.0.message.content'),
            'tokens' => $response->json('usage.total_tokens'),
        ];
    }

    /** Pide una respuesta JSON y la decodifica. */
    public function json(string $system, string $user): array
    {
        $result = $this->chat([
            ['role' => 'system', 'content' => $system],
            ['role' => 'user', 'content' => $user],
        ], json: true);

        $data = json_decode($result['content'], true);

        if (! is_array($data)) {
            throw new RuntimeException('La IA devolvió una respuesta que no se pudo leer. Probá de nuevo.');
        }

        return $data;
    }
}
