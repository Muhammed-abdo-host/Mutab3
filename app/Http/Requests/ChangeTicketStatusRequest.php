<?php

namespace App\Http\Requests;

use App\Enums\Status;
use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum as EnumRule;

class ChangeTicketStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ticket = $this->route('ticket');

        if (! $ticket instanceof Ticket) {
            return false;
        }

        $targetStatus = Status::tryFrom((string) $this->input('status'));

        $ability = $targetStatus === Status::Closed
            ? 'close'
            : 'changeStatus';

        return $this->user()?->can($ability, $ticket) ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', new EnumRule(Status::class)],
            'closing_note' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
