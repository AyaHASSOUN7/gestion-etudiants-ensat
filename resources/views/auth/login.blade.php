<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    <div class="mt-8 text-center">
        <hr class="my-6 border-gray-300">
        <p class="text-sm text-gray-600 mb-4">{{ __('Ou se connecter avec') }}</p>

        <button id="google-signin-btn" type="button" class="flex items-center justify-center gap-3 w-full py-2 px-4 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
            <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" width="20" alt="Google Logo">
            <span>{{ __('Se connecter avec Google') }}</span>
        </button>
    </div>

    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
        import { getAuth, signInWithPopup, GoogleAuthProvider } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";

        // Configuration Firebase (Utilise tes valeurs vérifiées dans l'image)
        const firebaseConfig = {
            apiKey: "AIzaSyC1PWQIeDA_XvltK8JhtFG8SQtHEj3BRQ8",
            authDomain: "ensat-gestion-etudiants-b1ef0.firebaseapp.com",
            projectId: "ensat-gestion-etudiants-b1ef0",
            storageBucket: "ensat-gestion-etudiants-b1ef0.firebasestorage.app",
            messagingSenderId: "716711883812",
            appId: "1:716711883812:web:b334a4f7b3473dd6fc14b1"
        };

        // Initialisation
        const app = initializeApp(firebaseConfig);
        const auth = getAuth(app);
        const provider = new GoogleAuthProvider();

        // Gestion du clic sur le bouton Google
        document.getElementById('google-signin-btn').addEventListener('click', () => {
            signInWithPopup(auth, provider)
                .then(async (result) => {
                    // RÉCUPÉRATION DU TOKEN (Indispensable pour ton FirebaseAuthController)
                    const token = await result.user.getIdToken();

                    // Envoi à Laravel via Fetch API
                    fetch("{{ route('firebase.login') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({ token: token })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.href = "{{ route('dashboard') }}";
                        } else {
                            alert("Erreur serveur : " + (data.message || "Échec de l'authentification"));
                        }
                    })
                    .catch(error => {
                        console.error("Erreur réseau :", error);
                        alert("Impossible de contacter le serveur.");
                    });

                }).catch((error) => {
                    console.error("Erreur Firebase:", error);
                    if (error.code !== 'auth/popup-closed-by-user') {
                        alert("Erreur de connexion Google : " + error.message);
                    }
                });
        });
    </script>
</x-guest-layout>