<?php

namespace App\Http\Requests;

use App\Enums\Priority;
use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum as EnumRule;

class ChangeTicketPriorityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ticket = $this->route('ticket');

        return $ticket instanceof Ticket
            && ($this->user()?->can('changePriority', $ticket) ?? false);
    }

    public function rules(): array
    {
        return [
            'priority' => ['required', new EnumRule(Priority::class)],
        ];
    }
}
