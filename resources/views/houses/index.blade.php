<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h4 fw-bold text-dark mb-1">Gestion des maisons</h1>
                <p class="text-muted mb-0">Consultez les logements, leurs photos et leur statut.</p>
            </div>
            <a href="{{ route('houses.create') }}" class="btn btn-primary rounded-pill px-4">
                <i class="bi bi-plus-lg me-1"></i> Ajouter une maison
            </a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="rounded-circle bg-primary-subtle text-primary p-3"><i class="bi bi-houses fs-4"></i></span>
                        <div>
                            <div class="small text-muted">Total des maisons</div>
                            <div class="h4 fw-bold mb-0">{{ $totalHouses }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="rounded-circle bg-success-subtle text-success p-3"><i class="bi bi-house-check fs-4"></i></span>
                        <div>
                            <div class="small text-muted">Disponibles</div>
                            <div class="h4 fw-bold mb-0">{{ $availableHouses }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="rounded-circle bg-warning-subtle text-warning p-3"><i class="bi bi-house-lock fs-4"></i></span>
                        <div>
                            <div class="small text-muted">Louées</div>
                            <div class="h4 fw-bold mb-0">{{ $rentedHouses }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                @if($houses->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Logement</th>
                                    <th>Adresse</th>
                                    <th>Loyer mensuel</th>
                                    <th>Statut</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($houses as $house)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                @if($house->image_url)
                                                    <img src="{{ $house->image_url }}" alt="Photo de {{ $house->title }}" class="rounded object-fit-cover" style="width: 76px; height: 62px;" loading="lazy">
                                                @else
                                                    <span class="d-inline-flex flex-column align-items-center justify-content-center rounded bg-light text-secondary" role="img" aria-label="Photo non disponible" style="width: 76px; height: 62px;">
                                                        <i class="bi bi-house fs-4"></i>
                                                        <span class="small">Sans photo</span>
                                                    </span>
                                                @endif
                                                <div>
                                                    <div class="fw-semibold text-dark">{{ $house->title }}</div>
                                                    <div class="small text-muted">{{ Str::limit($house->description, 70) }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $house->address }}</td>
                                        <td class="text-nowrap">
                                            <span class="fw-semibold">{{ number_format($house->price, 2, ',', ' ') }} $</span>
                                            <span class="small text-muted">/ mois</span>
                                        </td>
                                        <td>
                                            @if($house->status === 'disponible')
                                                <span class="badge rounded-pill text-bg-success">Disponible</span>
                                            @else
                                                <span class="badge rounded-pill text-bg-secondary">Louée</span>
                                            @endif
                                        </td>
                                        <td class="text-end text-nowrap pe-4">
                                            <a href="{{ route('houses.show', $house) }}" class="btn btn-sm btn-outline-secondary" aria-label="Voir {{ $house->title }}" title="Voir">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('houses.edit', $house) }}" class="btn btn-sm btn-outline-primary" aria-label="Modifier {{ $house->title }}" title="Modifier">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('houses.destroy', $house) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette maison ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Supprimer {{ $house->title }}" title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5 px-3">
                        <i class="bi bi-house fs-1 text-secondary"></i>
                        <h2 class="h5 fw-bold mt-3">Aucune maison publiée</h2>
                        <p class="text-muted">Ajoutez un logement pour le voir apparaître dans cette liste.</p>
                        <a href="{{ route('houses.create') }}" class="btn btn-primary rounded-pill px-4">Ajouter une maison</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
