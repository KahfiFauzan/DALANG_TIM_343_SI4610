<x-app-layout>
    <div class="py-5 bg-light">
        <div class="container">
            <div class="bg-white shadow-lg rounded-4 p-5 border border-success-subtle">

                <h2 class="fw-bold text-success text-center" style="font-size: 1.75rem; margin-bottom: 2rem;">
                    ❓ Frequently Asked Questions
                </h2>
                
                @if($faqs->isEmpty())
                    <div class="text-center text-muted py-4">
                        <p class="mb-0">😕 Belum ada pertanyaan yang tersedia saat ini.</p>
                    </div>
                @else
                    <div class="accordion" id="faqAccordion">
                        @foreach($faqs as $index => $faq)
                        
                            <div class="accordion-item border border-success rounded mb-4 overflow-hidden" style="opacity: 0; transform: translateY(20px); animation: fadeInUp 0.5s forwards; animation-delay: {{ $index % 2 == 0 ? '0.2s' : '0.4s' }};">
                                <h2 class="accordion-header" id="heading{{ $index }}">
                                    <button class="accordion-button collapsed bg-white text-success fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}" aria-expanded="false" aria-controls="collapse{{ $index }}">
                                        {{ $faq->question }}
                                    </button>
                                </h2>
                                <div id="collapse{{ $index }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $index }}" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-muted">
                                        {{ $faq->answer }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
                </div>

            <!-- Footer -->
            <footer style="background-color: #299E63; color: white; padding: 40px 20px; text-align: center; font-family: 'Arial', sans-serif; margin-top: 60px;" data-aos="fade-up">
            <div style="max-width: 1100px; margin: 0 auto;">
                <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 30px;">
                    <div style="flex: 1; min-width: 250px; text-align: left;">
                        <h3 style="font-size: 22px; font-weight: bold; margin-bottom: 10px;">Bank Sampah Induk Kota Bandung</h3>
                        <p style="font-size: 16px;">Menginspirasi masyarakat Bandung untuk hidup lebih hijau melalui daur ulang dan pemanfaatan limbah.</p>
                    </div>
                    <div style="flex: 1; min-width: 200px;">
                        <h4 style="font-size: 18px; font-weight: bold;">Hubungi Kami</h4>
                        <p style="font-size: 16px; margin-top: 10px;">
                            Jl. Cicukang No.60, Bandung<br>
                            Telp: (022) 1234567<br>
                            Email: info@banksampahbdg.com
                        </p>
                    </div>
                </div>
                <hr style="margin: 30px 0; border-color: rgba(255, 255, 255, 0.3);">
                <p style="font-size: 14px;">&copy; {{ date('Y') }} Bank Sampah Induk Kota Bandung. All rights reserved.</p>
            </div>
        </footer>

            </div>

    <style>
        /* Keyframes for Fade In Up Animation */
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Additional Accordion Styling */
        .accordion-item {
            transition: all 0.3s ease-in-out;
            margin-bottom: 1.5rem; /* Add gap between items */
        }

        .accordion-button {
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .accordion-button.collapsed {
            background-color: #f8f9fa;
            color: #28a745;
        }

        .accordion-button:not(.collapsed) {
            background-color: #28a745;
            color: #ffffff;
        }
    </style>
</x-app-layout>