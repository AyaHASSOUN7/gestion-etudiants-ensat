<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profil utilisateur') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-6">
                @if (session('status'))
                    <div class="p-3 bg-green-100 text-green-700 rounded">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="p-3 bg-red-100 text-red-700 rounded">
                        <ul class="list-disc pl-6">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="post" action="{{ route('users.update', $user) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium">Nom</label>
                        <input name="name" value="{{ old('name', $user->name) }}" class="border rounded px-3 py-2 w-full" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Prénom</label>
                        <input name="prenom" value="{{ old('prenom', $user->prenom) }}" class="border rounded px-3 py-2 w-full" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="border rounded px-3 py-2 w-full" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Téléphone</label>
                        <input name="phone" value="{{ old('phone', $user->phone) }}" class="border rounded px-3 py-2 w-full" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Photo (URL)</label>
                        <input name="photo" value="{{ old('photo', $user->photo) }}" class="border rounded px-3 py-2 w-full" />
                    </div>

                    @if (auth()->user()->role === 'admin')
                        <div>
                            <label class="block text-sm font-medium">Rôle</label>
                            <select name="role" class="border rounded px-3 py-2 w-full">
                                <option value="etudiant" @selected(old('role', $user->role) === 'etudiant')>Etudiant</option>
                                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                            </select>
                        </div>
                    @endif

                    <div class="flex justify-end">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
