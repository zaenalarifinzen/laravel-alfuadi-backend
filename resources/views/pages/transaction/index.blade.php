@extends('layouts.app')

@section('title', 'Transaksi Saya')

@push('style')
    <style>
        .transaction-page .section-header {
            margin-bottom: 12px;
        }

        .transaction-intro {
            color: #6c757d;
            margin-bottom: 24px;
        }

        .transaction-item {
            border: 0;
            border-radius: 12px;
            box-shadow: 0 2px 14px rgba(0, 0, 0, .06);
            overflow: hidden;
            margin-bottom: 16px;
        }

        .transaction-item .card-header {
            background: #fff;
            border-bottom: 1px solid #f0f1f5;
            padding: 16px 20px;
        }

        .transaction-invoice {
            color: #34395e;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .transaction-course {
            color: #34395e;
            font-weight: 600;
            line-height: 1.45;
        }

        .transaction-amount {
            color: #34395e;
            /* font-size: 18px; */
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .transaction-status {
            border-radius: 20px;
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            padding: 0px 11px;
            white-space: nowrap;
        }

        .transaction-status-pending {
            background: #fff4d6;
            color: #946200;
        }

        .transaction-status-paid {
            background: #e4f6e9;
            color: #24733a;
        }

        .transaction-status-cancelled {
            background: #fde7e9;
            color: #a52c39;
        }

        .transaction-account {
            color: #6c757d;
            font-size: 12px;
            line-height: 1.5;
        }

        .transaction-label {
            color: #8a93a2;
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .04em;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .transaction-empty {
            padding: 52px 20px;
        }

        .transaction-empty-icon {
            align-items: center;
            background: #f0f3ff;
            border-radius: 50%;
            color: #6777ef;
            display: inline-flex;
            font-size: 24px;
            height: 64px;
            justify-content: center;
            margin-bottom: 16px;
            width: 64px;
        }

        @media (max-width: 575.98px) {
            .transaction-item .card-header {
                align-items: flex-start !important;
                flex-direction: column;
                gap: 10px;
                padding: 14px 16px;
            }

            .transaction-item .card-body {
                padding: 16px;
            }

            .transaction-status {
                white-space: normal;
            }
        }
    </style>
@endpush

@section('main')
    <div class="main-content transaction-page">
        <section class="section">
            <div class="section-header">
                <h1>Transaksi Saya</h1>
            </div>

            <div class="section-body">
                @include('layouts.alert')

                <p class="transaction-intro">
                    Lihat riwayat pesanan, status pembayaran, dan instruksi transfer Anda di sini.
                </p>

                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                    <div class="row">
                        <h4 class="mb-1 mr-2">Riwayat Transaksi</h4>
                        <span class="badge badge-primary">{{ $transactions->count() }}</span>
                    </div>
                </div>

                @if ($transactions->isEmpty())
                    <div class="card transaction-item">
                        <div class="transaction-empty text-center">
                            <div class="transaction-empty-icon">
                                <i class="fas fa-receipt"></i>
                            </div>
                            <h5 class="text-dark">Belum ada transaksi</h5>
                            <p class="text-muted mb-4">Pesanan kursus yang Anda buat akan muncul di halaman ini.</p>
                            <a href="{{ route('courses.index') }}" class="btn btn-primary">
                                Jelajahi Kelas
                            </a>
                        </div>
                    </div>
                @else
                    @foreach ($transactions as $transaction)
                        <a href="{{ route('transactions.show', $transaction) }}"
                            class="d-block text-decoration-none text-reset">
                            <article class="card transaction-item">
                                <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                                    <div>
                                        <span class="text-muted">
                                            {{ $transaction->created_at->format('d M Y') }}
                                        </span>
                                    </div>
                                    <div>
                                        @if ($transaction->isPending())
                                            <span class="transaction-status transaction-status-pending">
                                                <i class="fas fa-clock mr-1"></i> Menunggu Pembayaran
                                            </span>
                                        @elseif ($transaction->isPaid())
                                            <span class="transaction-status transaction-status-paid">
                                                <i class="fas fa-check-circle mr-1"></i> Lunas
                                            </span>
                                        @else
                                            <span class="transaction-status transaction-status-cancelled">
                                                <i class="fas fa-times-circle mr-1"></i> Dibatalkan
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-12 col-md-6 mb-3 mb-md-0">
                                            <span class="transaction-label">Kursus</span>
                                            <div class="text-primary">
                                                {{ $transaction->course->title ?? 'Kursus tidak tersedia' }}
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3 mb-3 mb-md-0">
                                            <span class="transaction-label">Total</span>
                                            @if ($transaction->total_amount == 0)
                                                <div class="transaction-amount text-success">Gratis</div>
                                            @else
                                                <div class="transaction-amount">
                                                    Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <span class="transaction-label">Metode Pembayaran</span>
                                            @if ($transaction->total_amount == 0)
                                                <div class="text-success font-weight-bold">Gratis / Voucher</div>
                                            @else
                                                <div class="font-weight-bold">
                                                    {{ $transaction->bank_name ?? 'Transfer Bank' }}
                                                </div>
                                                @if ($transaction->isPending() && $transaction->bank_account)
                                                    <div class="transaction-account">
                                                        Rekening: {{ $transaction->bank_account }}
                                                    </div>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </a>
                    @endforeach
                @endif
            </div>
        </section>
    </div>
@endsection
