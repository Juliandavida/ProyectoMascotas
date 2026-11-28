{{-- Consume la API pública Dog CEO a través de nuestro servidor --}}
<div class="content-card mt-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-1">Compañero del día</h5>
            <p class="text-muted small mb-0">Foto aleatoria obtenida desde un servicio externo (Dog CEO API).</p>
        </div>
        <button type="button" id="btnOtroPerro" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-repeat me-1"></i> Otra foto
        </button>
    </div>
    <div class="text-center">
        <img id="perroAleatorio" src="" alt="Perro aleatorio" class="img-fluid rounded-3 d-none" style="max-height:300px;object-fit:cover">
        <p id="perroMensaje" class="text-muted mb-0">Cargando...</p>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const img = document.getElementById('perroAleatorio');
        const msg = document.getElementById('perroMensaje');

        function cargarPerro() {
            msg.textContent = 'Cargando...';
            msg.classList.remove('d-none');
            img.classList.add('d-none');

            fetch(@json(route('externo.perro')), { headers: { 'Accept': 'application/json' } })
                .then(r => r.json())
                .then(d => {
                    if (!d.ok) throw new Error();
                    img.src = d.imagen;
                    img.onload = () => { msg.classList.add('d-none'); img.classList.remove('d-none'); };
                })
                .catch(() => { msg.textContent = 'No se pudo cargar la foto en este momento.'; });
        }

        document.getElementById('btnOtroPerro').addEventListener('click', cargarPerro);
        cargarPerro();
    })();
</script>
@endpush
