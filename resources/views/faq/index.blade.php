<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FAQ | Dalang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <x-navbar />
    <main class="container py-5">
        <h1 class="mb-2">Pertanyaan yang Sering Diajukan</h1>
        <p class="text-secondary mb-4">Temukan jawaban atas pertanyaan umum seputar Dalang.</p>
        @forelse ($faqs as $faq)
            @if ($loop->first)
                <div class="accordion" id="faqAccordion">
            @endif
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq-heading-{{ $faq->id }}">
                            <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faq-{{ $faq->id }}"
                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                aria-controls="faq-{{ $faq->id }}">
                                {{ $faq->question }}
                            </button>
                        </h2>
                        <div id="faq-{{ $faq->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                            aria-labelledby="faq-heading-{{ $faq->id }}"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">{{ $faq->answer }}</div>
                        </div>
                    </div>
            @if ($loop->last)
                </div>
            @endif
        @empty
            <div class="alert alert-info" role="status">FAQ belum tersedia.</div>
        @endforelse
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
