<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificado de adopción</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
        }

        .certificate {
            max-width: 850px;
            margin: 50px auto;
            padding: 55px;
            background: white;
            border: 10px double #1e3a5f;
            text-align: center;
        }

        .certificate h1 {
            color: #1e3a5f;
            font-weight: bold;
        }

        .certificate-code {
            font-size: 14px;
            color: #64748b;
        }

        @media print {
            body {
                background: white;
            }

            .no-print {
                display: none !important;
            }

            .certificate {
                margin: 0 auto;
                border: 10px double #1e3a5f;
            }
        }
    </style>
</head>
<body>

<div class="certificate">

    <h1>REFUGIO DE MASCOTAS</h1>

    <p class="text-muted mt-2">CERTIFICADO OFICIAL</p>

    <hr>

    <h2 class="fw-bold mt-4">Certificado de adopción</h2>

    <p class="mt-4">
        Por medio del presente documento se certifica que:
    </p>

    <h3 class="fw-bold">
        {{ $solicitud->user->name }}
    </h3>

    <p>ha formalizado la adopción de la siguiente mascota:</p>

    <h2 class="fw-bold text-primary">
        {{ $solicitud->pet->name }}
    </h2>

    <p>
        Especie: {{ $solicitud->pet->species }}
    </p>

    <p>
        Raza: {{ $solicitud->pet->breed ?? 'No especificada' }}
    </p>

    <p class="mt-4">
        La entrega fue registrada satisfactoriamente por el refugio.
    </p>

    <hr class="my-4">

    <p>
        <strong>Fecha de emisión:</strong>
        {{ $solicitud->certificate->issued_at->format('d/m/Y') }}
    </p>

    <p class="certificate-code">
        Código de certificado:
        {{ $solicitud->certificate->certificate_code }}
    </p>

    <div class="mt-5">
        <p>____________________________</p>
        <strong>Administración del refugio</strong>
    </div>

</div>

<div class="text-center mb-5 no-print">
    <button onclick="window.print()" class="btn btn-primary">
        <i class="bi bi-printer me-2"></i>
        Imprimir o guardar como PDF
    </button>

    @if(auth()->user()->role === 'adopter')
        <a href="{{ route('mis-adopciones') }}" class="btn btn-secondary">
            Volver a mis solicitudes
        </a>
    @elseif(request('origen') === 'certificados')
        <a href="{{ route('certificados.index') }}" class="btn btn-secondary">
            Volver a certificados
        </a>
    @else
        <a href="{{ route('adopciones.index') }}" class="btn btn-secondary">
            Volver a solicitudes
        </a>
    @endif

</div>

</body>
</html>
