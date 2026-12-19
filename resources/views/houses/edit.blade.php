<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier une maison | GestionLoyer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/compact-ui.css') }}">
</head>
<body class="bg-light">

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0 rounded-4 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold text-dark mb-0">Modifier la maison</h3>
                        <a href="{{ route('houses.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                            <i class="bi bi-arrow-left me-1"></i> Retour
                        </a>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('houses.update', $house) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">Titre du logement</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $house->title) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label fw-semibold">Adresse</label>
                            <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $house->address) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $house->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label fw-semibold">Loyer mensuel ($)</label>
                            <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ old('price', $house->price) }}" required>
                        </div>

                        <div class="mb-3">
                            @if($house->image_url)
                                <img src="{{ $house->image_url }}" alt="Photo de {{ $house->title }}" class="rounded mb-3" style="max-width: 240px; max-height: 160px; object-fit: cover;">
                            @else
                                <p class="small text-muted mb-2">Aucune photo disponible pour ce logement.</p>
                            @endif
                            <label for="image" class="form-label fw-semibold">Remplacer la photo</label>
                            <input type="file" class="form-control" id="image" name="image" accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif">
                            <div class="form-text">JPG, PNG ou GIF. 2 Mo maximum. Laissez vide pour conserver la photo actuelle.</div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                                <i class="bi bi-check-circle me-1"></i> Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>