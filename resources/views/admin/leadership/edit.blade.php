@extends('layouts.admin')

@section('title', 'Edit Leader: ' . $leader->name)
@section('header_title', 'Update Leadership Profile')

@section('content')

<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-serif font-bold text-gray-900">Edit Profile: {{ $leader->name }}</h2>
        <a href="{{ route('admin.leadership.index') }}" class="btn-secondary !text-xs font-semibold">&larr; Back to Leadership</a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-8 shadow-sm">
        <form action="{{ route('admin.leadership.update', $leader) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Full Name *</label>
                    <input type="text" name="name" required value="{{ old('name', $leader->name) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Official Position / Office *</label>
                    <input type="text" name="position" required value="{{ old('position', $leader->position) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Office Category *</label>
                    <select name="office_category" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm">
                        <option value="presidency" {{ old('office_category', $leader->office_category) == 'presidency' ? 'selected' : '' }}>Presidency</option>
                        <option value="secretariat" {{ old('office_category', $leader->office_category) == 'secretariat' ? 'selected' : '' }}>General Secretariat</option>
                        <option value="executive" {{ old('office_category', $leader->office_category) == 'executive' ? 'selected' : '' }}>Executive Committee</option>
                        <option value="advisory" {{ old('office_category', $leader->office_category) == 'advisory' ? 'selected' : '' }}>Advisory Council</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Display Order</label>
                    <input type="number" name="display_order" value="{{ old('display_order', $leader->display_order) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Public Email (Optional)</label>
                    <input type="email" name="public_email" value="{{ old('public_email', $leader->public_email) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Public Phone (Optional)</label>
                    <input type="text" name="public_phone" value="{{ old('public_phone', $leader->public_phone) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Replace Photograph (Optional)</label>
                @if($leader->photo_path)
                    <div class="mb-3 flex items-center gap-3">
                        <img src="{{ str_starts_with($leader->photo_path, 'images/') ? asset($leader->photo_path) : asset('storage/' . $leader->photo_path) }}" class="w-12 h-12 rounded-full object-cover border border-gold-400">
                        <span class="text-xs text-gray-500">Current photograph uploaded</span>
                    </div>
                @endif
                <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                       class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Biography</label>
                <textarea name="biography" rows="4"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">{{ old('biography', $leader->biography) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Key Responsibilities</label>
                <textarea name="responsibilities" rows="3"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">{{ old('responsibilities', $leader->responsibilities) }}</textarea>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $leader->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-primary-600">
                    <span>Active Profile (Visible Publicly)</span>
                </label>
            </div>

            <div class="pt-6 border-t border-gray-200">
                <button type="submit" class="btn-primary-blue !py-2.5 !px-6 text-xs font-bold uppercase tracking-wider">
                    Update Leadership Profile
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

