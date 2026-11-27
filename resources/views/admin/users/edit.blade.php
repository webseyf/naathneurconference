@extends('layouts.admin')

@section('title', 'Edit User: ' . $user->name)
@section('header_title', 'Update Administrative Account')

@section('content')

<div class="max-w-2xl space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-serif font-bold text-gray-900">Edit User: {{ $user->name }}</h2>
        <a href="{{ route('admin.users.index') }}" class="btn-secondary !text-xs font-semibold">&larr; Back to Users</a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-8 shadow-sm">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Full Name *</label>
                <input type="text" name="name" required value="{{ old('name', $user->name) }}"
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Email Address *</label>
                    <input type="email" name="email" required value="{{ old('email', $user->email) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">New Password (Leave blank to keep)</label>
                    <input type="password" name="password" minlength="8" placeholder="Leave blank if unchanged"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Role Permission *</label>
                    <select name="role" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm">
                        @foreach($roles as $key => $label)
                            <option value="{{ $key }}" {{ old('role', $user->role) == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Assigned Department</label>
                    <input type="text" name="department" value="{{ old('department', $user->department) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Phone Number (Optional)</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-primary-600">
                    <span>Active Account (Permit Login)</span>
                </label>
            </div>

            <div class="pt-6 border-t border-gray-200">
                <button type="submit" class="btn-primary-blue !py-2.5 !px-6 text-xs font-bold uppercase tracking-wider">
                    Update User Account
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

