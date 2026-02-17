<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backblaze - Imágenes</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, sans-serif; max-width: 900px; margin: 0 auto; padding: 2rem; background: #f5f5f5; }
        h1 { margin: 0 0 1.5rem; color: #1a1a1a; font-size: 1.5rem; }
        .card { background: #fff; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.08); padding: 1.5rem; margin-bottom: 1.5rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.75rem 1rem; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: 600; color: #495057; font-size: 0.85rem; }
        tr:hover { background: #fafafa; }
        .preview { width: 64px; height: 64px; object-fit: cover; border-radius: 8px; border: 1px solid #e0e0e0; }
        .nombre { font-weight: 500; color: #212529; }
        .tamano { color: #6c757d; font-size: 0.9rem; }
        .fecha { color: #6c757d; font-size: 0.9rem; }
        .btn-descarga { display: inline-block; padding: 0.35rem 0.75rem; background: #0d6efd; color: #fff; text-decoration: none; border-radius: 6px; font-size: 0.875rem; }
        .btn-descarga:hover { background: #0b5ed7; }
        .empty { text-align: center; color: #6c757d; padding: 2rem; }
        .upload-zone { background: #f8f9fa; border: 2px dashed #dee2e6; border-radius: 12px; padding: 2rem; margin-top: 0.5rem; }
        .upload-zone h3 { margin: 0 0 1rem; font-size: 1rem; color: #495057; }
        .upload-zone input[type="file"] { margin-bottom: 1rem; }
        .upload-zone button { padding: 0.5rem 1.25rem; background: #198754; color: #fff; border: none; border-radius: 6px; font-weight: 500; cursor: pointer; }
        .upload-zone button:hover { background: #157347; }
        .alert { padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .alert-success { background: #d1e7dd; color: #0f5132; }
        .alert-error { background: #f8d7da; color: #842029; }
    </style>
</head>
<body>
    <h1>Imágenes en Backblaze</h1>

    @if(session('mensaje'))
        <div class="alert alert-success">{{ session('mensaje') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">Preview</th>
                    <th>Nombre</th>
                    <th>Tamaño</th>
                    <th>Subido</th>
                    <th style="width: 100px;"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($imagenes as $img)
                    <tr>
                        <td>
                            <img src="{{ $img['url'] }}" alt="{{ $img['nombre'] }}" class="preview" loading="lazy">
                        </td>
                        <td class="nombre">{{ $img['nombre'] }}</td>
                        <td class="tamano">{{ number_format($img['tamano'] / 1024, 1) }} KB</td>
                        <td class="fecha">{{ date('d/m/Y H:i', $img['fecha']) }}</td>
                        <td>
                            <a href="{{ $img['url'] }}" target="_blank" rel="noopener" class="btn-descarga">Descargar</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">Aún no hay imágenes. Sube la primera abajo.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="upload-zone">
            <h3>Subir nueva imagen</h3>
            <form action="{{ route('backblaze.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div>
                    <input type="file" name="photo" accept="image/*" required>
                </div>
                <button type="submit">Subir a Backblaze</button>
            </form>
        </div>
    </div>
</body>
</html>
