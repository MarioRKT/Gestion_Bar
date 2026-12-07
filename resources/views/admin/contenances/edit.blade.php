@extends('admin.base')

@section('title', 'Modifier une contenance')
@section('page-title', 'Modifier une contenance')

@section('content')
<div class="breadcrumbs text-sm mb-4">
    <ul>
        <li><a href="#">Administration</a></li>
        <li><a href="{{ route('admin.contenances.index') }}">Contenances</a></li>
        <li>Modifier</li>
    </ul>
</div>

<div class="card bg-base-100 shadow-sm max-w-xl">
    <div class="card-body">
        <h2 class="card-title mb-2">Modifier « {{ $contenance->contenance }} »</h2>

        <form method="POST" action="{{ route('admin.contenances.update', $contenance->id) }}">
            @csrf
            @method('PUT')

            <fieldset class="fieldset">
                <legend class="fieldset-legend">Contenance</legend>
                {{-- old('contenance', $contenance->contenance) : garde la saisie en cas d'erreur, sinon affiche la valeur actuelle --}}
                <input type="text" name="contenance" value="{{ old('contenance', $contenance->contenance) }}"
                       class="input w-full @error('contenance') input-error @enderror" autofocus>
                @error('contenance')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>

            <div class="card-actions justify-end mt-6">
                <a href="{{ route('admin.contenances.index') }}" class="btn btn-ghost">Annuler</a>
                <button type="submit" class="btn btn-warning">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>
@endsection
