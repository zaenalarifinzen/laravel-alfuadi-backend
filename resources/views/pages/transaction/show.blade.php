@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $transaction->invoice_code)

@push('style')
    <style>
        .transaction-detail .section-header {
            margin-bottom: 12px;
        }

        .detail-card {
            border: 0;
            border-radius: 12px;
            box-shadow: 0 2px 14px rgba(0, 0, 0, .06);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .detail-card .card-header {
            background: #fff;
            border-bottom: 1px solid #f0f1f5;
            padding: 18px 22px;
        }

        .detail-invoice {
            color: #34395e;
            font-size: 18px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .detail-label {
            color: #8a93a2;
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .04em;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .detail-value {
            color: #34395e;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .detail-status {
            border-radius: 20px;
            display: inline-block;
            font-size: 10px;
            font-weight: 700;
            padding: 0px 7px;
        }

        .detail-status-pending {
            background: #fff4d6;
            color: #946200;
        }

        .detail-status-paid {
            background: #e4f6e9;
            color: #24733a;
        }

        .detail-status-cancelled {
            background: #fde7e9;
            color: #a52c39;
        }

        .payment-instructions {
            /* background: #f7f8ff; */
            border: 1px solid #1D948E;
            border-radius: 10px;
            padding: 20px;
        }

        .payment-total {
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .copy-value {
            align-items: center;
            /* background: #fff; */
            border: 1px solid #1D948E;
            border-radius: 8px;
            display: flex;
            gap: 12px;
            justify-content: space-between;
            padding: 11px 12px;
        }

        .copy-value-text {
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .copy-feedback {
            color: #24733a;
            display: none;
            font-size: 13px;
            margin-top: 6px;
        }

        .price-row {
            border-bottom: 1px solid #f0f1f5;
            padding: 11px 0;
        }

        .price-row:last-child {
            border-bottom: 0;
        }

        .course-thumbnail {
            border-radius: 8px;
            height: 76px;
            object-fit: cover;
            width: 110px;
        }

        .course-placeholder {
            align-items: center;
            background: #f0f3ff;
            border-radius: 8px;
            color: #6777ef;
            display: flex;
            height: 76px;
            justify-content: center;
            width: 110px;
        }

        @media (max-width: 575.98px) {

            .detail-card .card-header,
            .detail-card .card-body {
                padding: 16px;
            }

            .copy-value {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
@endpush

@section('main')
    <div class="main-content transaction-detail">
        <section class="section">
            <div class="section-header">
                <h1>Detail Transaksi</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item">
                        <a href="{{ route('transactions.index') }}">Transaksi Saya</a>
                    </div>
                    <div class="breadcrumb-item">Detail</div>
                </div>
            </div>

            <div class="section-body">
                @include('layouts.alert')

                <div class="card detail-card">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <span class="detail-label mb-0">{{ $transaction->invoice_code }}</span>
                        </div>
                        <div class="mt-md-0">
                            @if ($transaction->isPending())
                                <span class="detail-status detail-status-pending">
                                    <i class="fas fa-clock mr-1"></i> Menunggu Pembayaran
                                </span>
                            @elseif ($transaction->isPaid())
                                <span class="detail-status detail-status-paid">
                                    <i class="fas fa-check-circle mr-1"></i> Lunas
                                </span>
                            @else
                                <span class="detail-status detail-status-cancelled">
                                    <i class="fas fa-times-circle mr-1"></i> Dibatalkan
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="text-dark">
                                    <h6>{{ $transaction->course->title ?? 'Kursus tidak tersedia' }}</h6>
                                </div>
                                <span class="text-muted small">
                                    Dibuat {{ $transaction->created_at->format('d M Y, H:i') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($transaction->isPending() && $transaction->total_amount > 0)
                    <div class="card detail-card">
                        <div class="card-header">
                            <h4 class="mb-0">Instruksi Pembayaran</h4>
                        </div>
                        <div class="card-body">
                            @if ($transaction->payment_method === 'midtrans_snap')
                                <div class="payment-instructions">
                                    <span class="detail-label">Pembayaran melalui Midtrans Snap</span>
                                    <p class="mb-3">
                                        Total pembayaran:
                                        <strong>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong>.
                                        Gunakan tombol berikut untuk memilih metode pembayaran.
                                    </p>
                                    @if ($transaction->snap_token && config('services.midtrans.client_key'))
                                        <div class="text-center">
                                            <button type="button" class="btn btn-primary btn-lg" id="payWithMidtrans">
                                                Bayar Sekarang
                                            </button>
                                        </div>
                                    @else
                                        <div class="text-danger">
                                            Sesi pembayaran belum tersedia. Silakan hubungi administrator.
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="payment-instructions">
                                    <span class="detail-label">Transfer tepat sesuai nominal berikut</span>
                                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                                        <div class="payment-total">
                                            Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm mt-2 mt-md-0"
                                            data-copy-value="{{ number_format($transaction->total_amount, 0, '', '') }}">
                                            <i class="far fa-copy mr-1"></i> Salin
                                        </button>
                                    </div>
                                    <div class="copy-feedback" role="status" aria-live="polite"></div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-12 col-md-6 mb-3">
                                        <span class="detail-label">Bank Tujuan</span>
                                        <h5>{{ $transaction->bank_name ?? 'Transfer Bank' }}</h5>
                                    </div>
                                    <div class="col-12 col-md-6 mb-3">
                                        <span class="detail-label">Nomor Rekening</span>
                                        <div class="copy-value">
                                            <span class="copy-value-text">{{ $transaction->bank_account ?? '-' }}</span>
                                            @if ($transaction->bank_account)
                                                <button type="button" class="btn btn-sm btn-outline-primary"
                                                    data-copy-value="{{ $transaction->bank_account }}">
                                                    <i class="far fa-copy mr-1"></i> Salin
                                                </button>
                                            @endif
                                        </div>
                                        <div class="copy-feedback" role="status" aria-live="polite"></div>
                                    </div>
                                </div>

                                <ol class="mb-0 pl-3 text-muted">
                                    <li>Transfer sesuai nominal yang tertera ke rekening tujuan.</li>
                                    <li>Simpan bukti transfer sampai pembayaran diverifikasi.</li>
                                    <li>Setelah pembayaran dikonfirmasi, status transaksi akan berubah menjadi lunas.</li>
                                </ol>
                            @endif
                        </div>
                    </div>
                    {{-- @elseif ($transaction->isPaid())
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle mr-1"></i>
                        Pembayaran telah dikonfirmasi
                        @if ($transaction->paid_at)
                            pada {{ $transaction->paid_at->format('d M Y, H:i') }}.
                        @else
                            dan transaksi ini telah lunas.
                        @endif
                        @if ($transaction->course)
                            <a href="{{ route('learn', $transaction->course->slug) }}" class="alert-link">
                                Buka kelas
                            </a>
                        @endif
                    </div>
                @elseif ($transaction->isCancelled())
                    <div class="alert alert-danger">
                        <i class="fas fa-times-circle mr-1"></i>
                        Transaksi ini telah dibatalkan.
                        @if ($transaction->notes)
                            <div class="mt-1"><strong>Catatan:</strong> {{ $transaction->notes }}</div>
                        @endif
                    </div> --}}
                @endif

                <div class="card detail-card">
                    <div class="card-header">
                        <h4 class="mb-0">Rincian Pembayaran</h4>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Harga kursus</span>
                            <span>Rp {{ number_format($transaction->base_price, 0, ',', '.') }}</span>
                        </div>
                        @if ($transaction->discount_amount > 0)
                            <div class="d-flex justify-content-between">
                                <span">
                                    Potongan voucher
                                    @if ($transaction->voucher_code)
                                        ({{ $transaction->voucher_code }})
                                    @endif
                                    </span>
                                    <span class="text-success font-weight-bold">
                                        -Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}
                                    </span>
                            </div>
                        @endif
                        @if ($transaction->unique_code > 0)
                            <div class="d-flex justify-content-between">
                                <span>Kode unik transfer</span>
                                <span">+Rp {{ number_format($transaction->unique_code, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between align-items-center pt-3">
                            <span class="font-weight-bold text-dark">Total pembayaran</span>
                            <span class="payment-total">
                                {{ $transaction->total_amount == 0 ? 'Gratis' : 'Rp ' . number_format($transaction->total_amount, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between flex-wrap mb-4">
                    <a href="{{ route('transactions.index') }}" class="btn btn-md btn-light mb-2">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    @if ($transaction->isPaid() && $transaction->course)
                        <a href="{{ route('courses.show', $transaction->course->slug) }}"
                            class="btn btn-outline-primary mb-2">
                            Buka kelas
                        </a>
                    @endif
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    @if (
        $transaction->payment_method === 'midtrans_snap' &&
            $transaction->snap_token &&
            config('services.midtrans.client_key'))
        <script
            src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        <script>
            document.getElementById('payWithMidtrans').addEventListener('click', () => {
                if (!window.snap) {
                    alert('Layanan pembayaran belum berhasil dimuat. Silakan muat ulang halaman.');
                    return;
                }

                window.snap.pay(@json($transaction->snap_token), {
                    onSuccess: () => window.location.reload(),
                    onPending: () => window.location.reload(),
                    onError: () => alert('Pembayaran gagal diproses. Silakan coba lagi.'),
                });
            });
        </script>
    @endif
    <script>
        document.querySelectorAll('[data-copy-value]').forEach((button) => {
            button.addEventListener('click', async () => {
                const value = button.dataset.copyValue;
                const feedback = button.closest('.payment-instructions, .col-12')?.querySelector(
                        '.copy-feedback') ||
                    button.parentElement.nextElementSibling;

                try {
                    if (navigator.clipboard && window.isSecureContext) {
                        await navigator.clipboard.writeText(value);
                    } else {
                        const input = document.createElement('textarea');
                        input.value = value;
                        input.setAttribute('readonly', '');
                        input.style.position = 'absolute';
                        input.style.left = '-9999px';
                        document.body.appendChild(input);
                        input.select();
                        const copied = document.execCommand('copy');
                        document.body.removeChild(input);
                        if (!copied) {
                            throw new Error('Clipboard copy was not successful.');
                        }
                    }

                    if (feedback) {
                        feedback.textContent = 'Berhasil disalin.';
                        feedback.style.display = 'block';
                    }
                } catch (error) {
                    if (feedback) {
                        feedback.textContent = 'Gagal menyalin. Silakan salin secara manual.';
                        feedback.style.color = '#a52c39';
                        feedback.style.display = 'block';
                    }
                }
            });
        });
    </script>
@endpush
