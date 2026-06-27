<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-800 text-xl leading-tight">
            Edit User: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto sm:px-6 lg:px-8 max-w-2xl">
            <div class="bg-white shadow-sm p-6 sm:rounded-lg overflow-hidden">

                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    {{-- Nama --}}
                    <div class="mb-4">
                        <label class="block font-medium text-gray-700 text-sm">Nama</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="block mt-1 px-3 py-2 border rounded w-full">
                        @error('name')
                            <p class="mt-1 text-red-500 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <label class="block font-medium text-gray-700 text-sm">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            class="block mt-1 px-3 py-2 border rounded w-full">
                        @error('email')
                            <p class="mt-1 text-red-500 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Role --}}
                    <div class="mb-4">
                        <label class="block font-medium text-gray-700 text-sm">Role</label>
                        <select name="role" class="block mt-1 px-3 py-2 border rounded w-full">
                            @foreach ($roles as $role)
                                <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded text-white">
                            Simpan
                        </button>
                        <a href="{{ route('admin.users.index') }}"
                            class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded text-gray-700">
                            Batal
                        </a>
                    </div>


                </form>
            </div>
        </div>
    </div>
</x-app-layout>
