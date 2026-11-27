@extends('layouts.admin')

@section('title', 'Upload Document')
@section('header_title', 'Upload Institutional Document')

@section('content')

<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-serif font-bold text-gray-900">Upload New Document</h2>
        <a href="{{ route('admin.documents.index') }}" class="btn-secondary !text-xs font-semibold">&larr; Back to Documents</a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-8 shadow-sm">
        <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Document Title *</label>
                <input type="text" name="title" required value="{{ old('title') }}" placeholder="e.g. General Assembly Founding Resolutions"
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Document Category *</label>
                <select name="category" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm">
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ old('category') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Document Description</label>
                <textarea name="description" rows="3"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                          placeholder="Brief description of the document contents...">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Select File (PDF, DOCX, XLSX, ZIP) *</label>
                <input type="file" name="file" required accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip"
                       class="w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                <span class="text-[11px] text-gray-400 mt-1 block">Maximum file size: 20MB. Executable files are strictly blocked.</span>
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold">
                    <input type="checkbox" name="is_public" value="1" checked class="rounded border-gray-300 text-primary-600">
                    <span>Public Document (Allow unauthenticated download)</span>
                </label>
            </div>

            <div class="pt-6 border-t border-gray-200">
                <button type="submit" class="btn-primary-blue !py-2.5 !px-6 text-xs font-bold uppercase tracking-wider">
                    Upload & Archive Document
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

