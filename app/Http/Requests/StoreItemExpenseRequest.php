<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StoreItemExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $eventId = $this->input('event_id');

        return [
            'event_id' => ['required', 'integer', 'exists:events,id'],
            'item_id'  => [
                'required',
                'integer',
                Rule::exists('items', 'id')->where('event_id', $eventId),
            ],
            'user_id'  => [
                'required',
                'integer',
                'exists:users,id',
                function (string $attribute, mixed $value, \Closure $fail) use ($eventId) {
                    if (! $eventId) {
                        return;
                    }

                    $event = \App\Models\Event::find($eventId);
                    $isHost = $event && (int) $event->host_id === (int) $value;
                    $isParticipant = DB::table('participants')
                        ->where('event_id', $eventId)
                        ->where('user_id', $value)
                        ->exists();

                    if (! $isHost && ! $isParticipant) {
                        $fail('Pengguna tidak terdaftar sebagai peserta pada acara ini.');
                    }
                },
            ],
            'qty'      => ['required', 'integer', 'min:1'],
        ];
    }
}