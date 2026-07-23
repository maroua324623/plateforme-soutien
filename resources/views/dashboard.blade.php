<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if(auth()->user()->role == 'admin')
                        <h1 class="text-3xl font-bold text-red-600">👑 Tableau de bord ADMIN</h1>
                        <p class="mt-4">Bienvenue, vous êtes connecté en tant qu'<strong>Administrateur</strong> !</p>
                        <ul class="mt-4 list-disc pl-5">
                            <li>Gérer les utilisateurs</li>
                            <li>Créer des comptes professeurs et étudiants</li>
                            <li>Voir toutes les statistiques</li>
                        </ul>

                    @elseif(auth()->user()->role == 'professeur')
                        <h1 class="text-3xl font-bold text-blue-600">👨‍🏫 Tableau de bord PROFESSEUR</h1>
                        <p class="mt-4">Bienvenue, vous êtes connecté en tant qu'<strong>Enseignant</strong> !</p>
                        <ul class="mt-4 list-disc pl-5">
                            <li>Publier des vidéos</li>
                            <li>Créer des homeworks</li>
                            <li>Voir les devoirs rendus par les étudiants</li>
                            <li>Noter les devoirs</li>
                        </ul>

                    @else
                        <h1 class="text-3xl font-bold text-green-600">🎓 Tableau de bord ÉTUDIANT</h1>
                        <p class="mt-4">Bienvenue, vous êtes connecté en tant qu'<strong>Étudiant</strong> !</p>
                        <ul class="mt-4 list-disc pl-5">
                            <li>Voir les vidéos</li>
                            <li>Voir les homeworks</li>
                            <li>Rendre mes devoirs</li>
                            <li>Écrire des remarques</li>
                            <li>Recevoir des notifications</li>
                        </ul>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
