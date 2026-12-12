{{--
    Bloc "utilisateur connecté + déconnexion".
    À inclure dans la barre de navigation de votre layout admin :
        @include('partials.logout')

    La déconnexion DOIT se faire en POST (protection CSRF).
    Un simple lien <a href="/logout"> ne fonctionne pas.
--}}
@auth
    <div class="d-flex align-items-center gap-2">
        <span class="small text-white-50 d-none d-md-inline">
            {{ auth()->user()->name }}
        </span>

        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">
                Déconnexion
            </button>
        </form>
    </div>
@endauth
