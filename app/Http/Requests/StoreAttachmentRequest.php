<?php

namespace App\Http\Requests;

use App\Models\Attachment;
use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;

class StoreAttachmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ticket = $this->route('ticket');

        return $ticket instanceof Ticket
            && ($this->user()?->can('create', [Attachment::class, $ticket]) ?? false);
    }

    public function rules(): array
    {
        return [
            'attachment' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ];
    }
}
