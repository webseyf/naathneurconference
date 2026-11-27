@extends('layouts.admin')

@section('title', 'Create Programme')
@section('header_title', 'New Programme Pillar')

@section('content')

<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-serif font-bold text-gray-900">New Programme Focus Area</h2>
        <a href="{{ route('admin.programmes.index') }}" class="btn-secondary !text-xs font-semibold">&larr; Back to Programmes</a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-8 shadow-sm">
        <form action="{{ route('admin.programmes.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Programme Title *</label>
                    <input type="text" name="title" required value="{{ old('title') }}" placeholder="e.g. Leadership and Good Governance"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Focus Area Pillar *</label>
                    <input type="text" name="focus_area" required value="{{ old('focus_area') }}" placeholder="e.g. Governance, Heritage, Youth"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Brief Summary *</label>
                <textarea name="summary" rows="2" required
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">{{ old('summary') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Detailed Description</label>
                <textarea name="description" rows="5"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Strategic Objectives (Bulleted or Lines)</label>
                <textarea name="strategic_objectives" rows="4"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                          placeholder="- Objective 1&#10;- Objective 2">{{ old('strategic_objectives') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Publication Status *</label>
                    <select name="status" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs">
                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published (Active)</option>
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="pending_review" {{ old('status') == 'pending_review' ? 'selected' : '' }}>Pending Review</option>
                        <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Display Order</label>
                    <input type="number" name="display_order" value="{{ old('display_order', 1) }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 text-xs">
                </div>
            </div>

            <div class="pt-6 border-t border-gray-200">
                <button type="submit" class="btn-primary-blue !py-2.5 !px-6 text-xs font-bold uppercase tracking-wider">
                    Save Programme Pillar
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

