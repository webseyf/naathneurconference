@extends('layouts.admin')

@section('title', 'Edit Conference: ' . $conference->title)
@section('header_title', 'Update General Conference Details')

@section('content')

<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-serif font-bold text-gray-900">Edit Conference Record</h2>
        <a href="{{ route('admin.conferences.index') }}" class="btn-secondary !text-xs font-semibold">&larr; Back to Conferences</a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-8 shadow-sm">
        <form action="{{ route('admin.conferences.update', $conference) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Conference Official Title *</label>
                <input type="text" name="title" required value="{{ old('title', $conference->title) }}"
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Edition / Label</label>
                    <input type="text" name="edition" value="{{ old('edition', $conference->edition) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Theme</label>
                    <input type="text" name="theme" value="{{ old('theme', $conference->theme) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Start Date *</label>
                    <input type="date" name="start_date" required value="{{ old('start_date', $conference->start_date ? $conference->start_date->format('Y-m-d') : '') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">End Date (Optional)</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $conference->end_date ? $conference->end_date->format('Y-m-d') : '') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Location *</label>
                    <input type="text" name="location" required value="{{ old('location', $conference->location) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Venue Placeholder / Address</label>
                    <input type="text" name="venue" value="{{ old('venue', $conference->venue) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Description & Scope</label>
                <textarea name="description" rows="4"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">{{ old('description', $conference->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-2">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Status *</label>
                    <select name="status" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm">
                        <option value="upcoming" {{ old('status', $conference->status) == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="ongoing" {{ old('status', $conference->status) == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                        <option value="completed" {{ old('status', $conference->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="postponed" {{ old('status', $conference->status) == 'postponed' ? 'selected' : '' }}>Postponed</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 pt-6">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold">
                        <input type="checkbox" name="registration_open" value="1" {{ old('registration_open', $conference->registration_open) ? 'checked' : '' }} class="rounded border-gray-300 text-primary-600">
                        <span>Registration Open</span>
                    </label>
                </div>

                <div class="flex items-center gap-2 pt-6">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $conference->is_featured) ? 'checked' : '' }} class="rounded border-gray-300 text-primary-600">
                        <span>Feature on Homepage</span>
                    </label>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-200">
                <button type="submit" class="btn-primary-blue !py-2.5 !px-6 text-xs font-bold uppercase tracking-wider">
                    Update Conference Record
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

