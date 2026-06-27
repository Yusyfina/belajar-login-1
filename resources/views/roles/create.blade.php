{{-- ==========================================
     Challenge 1  Tambah Role 
     ========================================== --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-800 text-xl leading-tight">
            Tambah Role Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto sm:px-6 lg:px-8 max-w-3xl">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">

                {{-- Header kartu --}}
                <div class="px-6 py-4 border-gray-200 border-b">
                    <h3 class="font-semibold text-gray-800 text-base">Add New Role</h3>
                </div>

                <form method="POST" action="{{ route('admin.roles.store') }}" class="p-6">
                    @csrf

                    <div class="mb-6">
                        <x-input-label for="name" :value="__('Role Name')" />
                        <x-text-input id="name" name="name" type="text" class="block mt-1 w-full"
                            :value="old('name')" autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    @if ($permissions->isNotEmpty())
                        @php

                            $groupOrder = ['USER MANAGEMENT', 'ROLE MANAGEMENT', 'DASHBOARD'];

                            $grouped = [];
                            foreach ($permissions as $permission) {
                                $name = $permission->name;
                                if (str_contains($name, 'user')) {
                                    $grouped['USER MANAGEMENT'][] = $permission;
                                } elseif (str_contains($name, 'role')) {
                                    $grouped['ROLE MANAGEMENT'][] = $permission;
                                } elseif (str_contains($name, 'dashboard')) {
                                    $grouped['DASHBOARD'][] = $permission;
                                } else {
                                    $grouped['LAINNYA'][] = $permission;
                                }
                            }

                            $sortedGrouped = [];
                            foreach ($groupOrder as $key) {
                                if (isset($grouped[$key])) {
                                    $sortedGrouped[$key] = $grouped[$key];
                                }
                            }
                            foreach ($grouped as $key => $val) {
                                if (!in_array($key, $groupOrder)) {
                                    $sortedGrouped[$key] = $val;
                                }
                            }
                        @endphp

                        <div class="space-y-8 mb-6">
                            @foreach ($sortedGrouped as $groupName => $groupPermissions)
                                <div class="{{ !$loop->first ? 'mt-6' : '' }}">
                                    {{-- Label nama grup sesuai wireframe --}}
                                    <p class="mb-3 font-semibold text-gray-600 text-xs uppercase tracking-wider">
                                        {{ $groupName }}
                                    </p>

                                    <div class="gap-x-8 gap-y-2 grid grid-cols-2">
                                        @foreach ($groupPermissions as $permission)
                                            <label class="flex items-center gap-2 cursor-pointer">
                                                <input type="checkbox" name="permissions[]"
                                                    value="{{ $permission->name }}"
                                                    class="border-gray-300 rounded focus:ring-indigo-500 text-indigo-600"
                                                    {{ in_array($permission->name, old('permissions', [])) ? 'checked' : '' }}>

                                                <span class="text-gray-700 text-sm">
                                                    {{ $permission->name }}
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('permissions')" class="mt-2" />
                    @else
                        <p class="mb-6 text-gray-500 text-sm italic">Belum ada permission yang tersedia.</p>
                    @endif

                    <div class="flex justify-end items-center gap-3 pt-4 border-gray-200 border-t">
                        <a href="{{ route('admin.roles.index') }}"
                            class="inline-flex items-center bg-white hover:bg-gray-50 px-4 py-2 border border-gray-300 rounded-md font-semibold text-gray-700 text-xs uppercase tracking-widest transition duration-150 ease-in-out">
                            Cancel
                        </a>
                        <x-primary-button>
                            Save Role
                        </x-primary-button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
