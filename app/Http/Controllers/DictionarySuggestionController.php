<?php

namespace App\Http\Controllers;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DictionarySuggestionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'uuid'],
            'tseltal' => ['required', 'string', 'max:150'],
            'espanol' => ['required', 'string', 'max:150'],
        ]);

        $existingSubmission = DB::table('diccionario')
            ->where('client_submission_id', $validated['id'])
            ->first();

        if ($existingSubmission) {
            return $this->createdResponse($existingSubmission, false);
        }

        $existingWord = DB::table('diccionario')
            ->where('tseltal', $validated['tseltal'])
            ->first();

        if ($existingWord) {
            if (mb_strtolower($existingWord->espanol) !== mb_strtolower($validated['espanol'])) {
                return response()->json([
                    'message' => 'Esa palabra en tzeltal ya existe con otra traducción. Revisa la sugerencia antes de enviarla.',
                ], 409);
            }

            return $this->createdResponse($existingWord, false);
        }

        try {
            $entryId = DB::table('diccionario')->insertGetId([
                'tseltal' => $validated['tseltal'],
                'espanol' => $validated['espanol'],
                'client_submission_id' => $validated['id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (UniqueConstraintViolationException $exception) {
            $existingSubmission = DB::table('diccionario')
                ->where('client_submission_id', $validated['id'])
                ->first();

            if ($existingSubmission) {
                return $this->createdResponse($existingSubmission, false);
            }

            $existingWord = DB::table('diccionario')
                ->where('tseltal', $validated['tseltal'])
                ->first();

            if (!$existingWord) {
                throw $exception;
            }

            if (mb_strtolower($existingWord->espanol) !== mb_strtolower($validated['espanol'])) {
                return response()->json([
                    'message' => 'Esa palabra en tzeltal ya existe con otra traducción. Revisa la sugerencia antes de enviarla.',
                ], 409);
            }

            return $this->createdResponse($existingWord, false);
        }

        $entry = DB::table('diccionario')->find($entryId);

        return $this->createdResponse($entry, true, 201);
    }

    private function createdResponse(object $entry, bool $created, int $status = 200): JsonResponse
    {
        return response()->json([
            'message' => $created
                ? 'Gracias. Tu sugerencia se agregó al diccionario.'
                : 'Esa palabra ya estaba registrada en el diccionario.',
            'created' => $created,
            'entry' => [
                'id' => $entry->id,
                'tseltal' => $entry->tseltal,
                'espanol' => $entry->espanol,
            ],
        ], $status);
    }
}
