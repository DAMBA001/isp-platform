<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="macho-section-title text-cyan-300">Access control</p>
            <h2 class="mt-1 text-2xl font-black tracking-tight leading-tight">Team</h2>
            <p class="mt-2 text-sm">Manage users who can access this account.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">
                    {{ session('error') }}
                </div>
            @endif

            <div class="macho-card">
                <div class="p-6">
                    <h3 class="text-lg font-black text-slate-950">Add Team Member</h3>

                    <form method="POST" action="{{ route('team.store') }}" class="mt-5 grid grid-cols-1 md:grid-cols-5 gap-4">
                        @csrf

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                            <input id="name" name="name" value="{{ old('name') }}" required
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                            <select id="role" name="role" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                @foreach ($roles as $role)
                                    @continue($role === 'owner' && ! auth()->user()->hasRole('owner'))
                                    <option value="{{ $role }}" @selected(old('role', 'technician') === $role)>
                                        {{ ucfirst($role) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Temporary Password</label>
                            <input id="password" type="password" name="password" required
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-end">
                            <button type="submit"
                                    class="macho-primary-action w-full">
                                Add Member
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="macho-card overflow-hidden">
                <div class="p-6">
                    <h3 class="text-lg font-black text-slate-950">Current Team</h3>

                    <div class="macho-table mt-4 overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                            <tr class="border-b">
                                <th class="text-left py-3">Name</th>
                                <th class="text-left py-3">Email</th>
                                <th class="text-left py-3">Role</th>
                                <th class="text-left py-3">Last Login</th>
                                <th class="text-left py-3">Created</th>
                                <th class="text-right py-3">Actions</th>
                            </tr>
                            </thead>

                            <tbody>
                            @foreach ($members as $member)
                                <tr class="border-b">
                                    <td class="py-3 font-semibold text-gray-900">{{ $member->name }}</td>
                                    <td class="py-3">{{ $member->email }}</td>
                                    <td class="py-3">
                                        <span class="macho-badge {{ $member->role === 'owner' ? 'bg-cyan-100 text-cyan-800' : ($member->role === 'admin' ? 'bg-slate-200 text-slate-900' : 'bg-slate-100 text-slate-700') }}">
                                            {{ ucfirst($member->role) }}
                                        </span>
                                    </td>
                                    <td class="py-3">{{ $member->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                                    <td class="py-3">{{ $member->created_at?->format('Y-m-d') }}</td>
                                    <td class="py-3">
                                        @if ($permissions->canChangeTeamMember(auth()->user(), $member))
                                            <div class="flex justify-end gap-2">
                                                <form method="POST" action="{{ route('team.update', $member) }}" class="flex gap-2">
                                                    @csrf
                                                    @method('PATCH')

                                                    <select name="role" class="border-gray-300 rounded-md text-xs">
                                                        @foreach ($roles as $role)
                                                            @continue($role === 'owner' && ! auth()->user()->hasRole('owner'))
                                                            <option value="{{ $role }}" @selected($member->role === $role)>
                                                                {{ ucfirst($role) }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                    <button type="submit"
                                                            class="macho-secondary-action px-3 py-2 text-xs">
                                                        Update
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('team.destroy', $member) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="rounded-lg bg-red-100 px-3 py-2 text-xs font-bold text-red-800 hover:bg-red-200">
                                                        Remove
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-500">Protected</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
