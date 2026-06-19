<div class="container py-5">
    <div class="row justify-content-center text-center">
        <div class="col-md-7">
            <div class="calc-panel p-5">
                <div class="mb-card-icon mx-auto mb-3" style="width:72px;height:72px;font-size:2rem;">
                    <i class="bi bi-{{ $icon }}"></i>
                </div>
                <h1 class="display-5 fw-bold mb-2">{{ $code }}</h1>
                <h2 class="h5 mb-3">{{ $title }}</h2>
                <p class="text-muted mb-4">{{ $message }}</p>
                <a href="{{ route('home') }}" class="btn btn-gold px-4">
                    <i class="bi bi-house me-1"></i> На главную
                </a>
            </div>
        </div>
    </div>
</div>
