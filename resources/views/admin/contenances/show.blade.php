@extends('admin.base')

@section('title', $contenance->contenance)
@section('page-title', 'Détail de la contenance')

@section('content')
<div class="breadcrumbs text-sm mb-4">
    <ul>
        <li><a href="#">Administration</a></li>
        <li><a href="{{ route('admin.contenances.index') }}">Contenances</a></li>
        <li>{{ $contenance->contenance }}</li>
    </ul>
</div>

<div class="card bg-base-100 shadow-sm max-w-xl">
    <div class="card-body">
        <h2 class="card-title text-2xl">{{ $contenance->contenance }}</h2>

        <ul class="list mt-2">
            <li class="list-row">
                <span class="font-semibold w-32">Identifiant</span>
                <span>#{{ $contenance->id }}</span>
            </li>
            <li class="list-row">
                <span class="font-semibold w-32">Créée le</span>
                <span>{{ $contenance->created_at->format('d/m/Y à H:i') }}</span>
            </li>
            <li class="list-row">
                <span class="font-semibold w-32">Modifiée le</span>
                <span>{{ $contenance->updated_at->format('d/m/Y à H:i') }}</span>
            </li>
        </ul>

        <div class="card-actions justify-end mt-4">
            <a href="{{ route('admin.contenances.index') }}" class="btn btn-ghost">Retour à la liste</a>
            <a href="{{ route('admin.contenances.edit', $contenance->id) }}" class="btn btn-warning">Modifier</a>
        </div>
    </div>
</div>
@endsection
