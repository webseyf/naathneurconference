@extends('layouts.admin')

@section('title', 'Document Management')
@section('header_title', 'Assembly Document Repository')

@section('content')

<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Official Document Library</h2>
            <p class="text-xs text-gray-500">Upload official resolutions, policies, conference forms, and Assembly reports.</p>
        </div>
        <a href="{{ route('admin.documents.create') }}" class="btn-primary-blue !text-xs font-bold uppercase tracking-wider">
            + Upload New Document
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 uppercase tracking-wider border-b border-gray-200 text-[10px]">
                    <tr>
                        <th class="py-3 px-4">Title & Filename</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Size</th>
                        <th class="py-3 px-4">Visibility</th>
                        <th class="py-3 px-4">Downloads</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($documents as $doc)
                    <tr class="hover:bg-gray-50/80">
                        <td class="py-4 px-4">
                            <strong class="font-serif font-bold text-sm text-primary-950 block">{{ $doc->title }}</strong>
                            <span class="text-gray-400 font-mono text-[11px]">{{ $doc->file_name }}</span>
                        </td>
                        <td class="py-4 px-4 text-gray-700 font-semibold">{{ $doc->category }}</td>
                        <td class="py-4 px-4 text-gray-500">{{ $doc->formatted_size }}</td>
                        <td class="py-4 px-4">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $doc->is_public ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $doc->is_public ? 'Public' : 'Restricted' }}
                            </span>
                        </td>
                        <td class="py-4 px-4 font-mono text-gray-700 font-semibold">{{ $doc->download_count }}</td>
                        <td class="py-4 px-4 text-right space-x-2">
                            <a href="{{ route('documents.download', $doc->slug) }}" target="_blank" class="inline-flex items-center px-2 py-1 rounded bg-gray-100 hover:bg-gray-200 text-gray-800 text-[11px] font-semibold">
                                View
                            </a>
                            <form action="{{ route('admin.documents.destroy', $doc) }}" method="POST" class="inline" onsubmit="return confirm('Remove this document?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-2 py-1 rounded bg-red-50 hover:bg-red-100 text-red-700 text-[11px] font-semibold">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-gray-400">No documents uploaded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $documents->links() }}
        </div>
    </div>

</div>

@endsection

