@extends('layouts.admin')

@section('title', 'Edit Programme: ' . $programme->title)
@section('header_title', 'Update Programme Focus Area')

@section('content')

<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-serif font-bold text-gray-900">Edit Programme Record</h2>
        <a href="{{ route('admin.programmes.index') }}" class="btn-secondary !text-xs font-semibold">&larr; Back to Programmes</a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-8 shadow-sm">
        <form action="{{ route('admin.programmes.update', $programme) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Programme Title *</label>
                    <input type="text" name="title" required value="{{ old('title', $programme->title) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Focus Area Pillar *</label>
                    <input type="text" name="focus_area" required value="{{ old('focus_area', $programme->focus_area) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Brief Summary *</label>
                <textarea name="summary" rows="2" required
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">{{ old('summary', $programme->summary) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Detailed Description</label>
                <textarea name="description" rows="5"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">{{ old('description', $programme->description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Strategic Objectives (Bulleted or Lines)</label>
                <textarea name="strategic_objectives" rows="4"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">{{ old('strategic_objectives', $programme->strategic_objectives) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Publication Status *</label>
                    <select name="status" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs">
                        <option value="published" {{ old('status', $programme->status) == 'published' ? 'selected' : '' }}>Published (Active)</option>
                        <option value="draft" {{ old('status', $programme->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="pending_review" {{ old('status', $programme->status) == 'pending_review' ? 'selected' : '' }}>Pending Review</option>
                        <option value="archived" {{ old('status', $programme->status) == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Display Order</label>
                    <input type="number" name="display_order" value="{{ old('display_order', $programme->display_order) }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 text-xs">
                </div>
            </div>

            <div class="pt-6 border-t border-gray-200">
                <button type="submit" class="btn-primary-blue !py-2.5 !px-6 text-xs font-bold uppercase tracking-wider">
                    Update Programme Pillar
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

