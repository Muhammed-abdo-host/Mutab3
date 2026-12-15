<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAttachmentRequest;
use App\Models\Attachment;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AttachmentController extends Controller
{
    public function store(
        StoreAttachmentRequest $request,
        Ticket $ticket
    ): RedirectResponse {
        $file = $request->file('attachment');
        $path = Storage::disk('local')->putFile('ticket-attachments', $file);

        if (! $path) {
            throw new RuntimeException('تعذر حفظ المرفق.');
        }

        try {
            $ticket->attachments()->create([
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
            ]);
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        return back()->with('success', 'تم رفع المرفق.');
    }

    public function download(
        Ticket $ticket,
        Attachment $attachment
    ): BinaryFileResponse {
        abort_unless($attachment->ticket_id === $ticket->id, 404);

        $this->authorize('view', $attachment);

        $filePath = Storage::disk('local')->path($attachment->path);

        abort_unless(is_file($filePath), 404);

        return response()->download(
            $filePath,
            $attachment->original_name
        );
    }
}
