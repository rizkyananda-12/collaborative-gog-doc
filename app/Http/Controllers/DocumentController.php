<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{

    public function store(Request $request)
    {
        $document = Document::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'yjs_document_id' => Str::uuid(),
        ]);
        
        // Create initial version
        DocumentVersion::create([
            'document_id' => $document->id,
            'user_id' => Auth::id(),
            'content' => '',
            'version_label' => 'v1.0',
        ]);
        
        return $document;
    }

    public function show(Document $document)
    {
        abort_if($document->user_id !== Auth::id(), 403);
        return $document;
    }

    public function versions(Document $document)
    {
        return $document->versions()->orderByDesc('created_at')->get();
    }

    public function createVersion(Request $request, $id)
{
    $document = Document::findOrFail($id);
    abort_if($document->user_id !== Auth::id(), 403);

    $version = DocumentVersion::create([
        'document_id' => $document->id,  // ← perbaiki: document_id (tanpa spasi)
        'user_id' => Auth::id(),
        'content' => $request->content,
        'version_number' => ($document->versions()->max('version_number') ?? 0) + 1
    ]);

    return response()->json(['success' => true, 'version' => $version]);
}
    public function restoreVersion(Document $document, $versionId)
    {
        $version = $document->versions()->findOrFail($versionId);
        // Broadcast ke semua user untuk load versi ini
        // Implementasi: simpan versiID di document, broadcast via WebSocket
        return $version;
    }
}