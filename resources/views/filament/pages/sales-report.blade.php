<x-filament-panels::page>

    @php($report = $this->report())

    <style>
        .bw-report-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }

        .bw-report-select {
            background: #fff;
            border: 1px solid #e8dfce;
            border-radius: 10px;
            padding: 9px 12px;
            color: #38251e;
        }

        .bw-report-grid {
            display: grid;
            gap: 16px;
            grid-template-columns:
                repeat(auto-fit, minmax(min(100%, 210px), 1fr));
        }

        .bw-report-card {
            background: #fff;
            border: 1px solid #e8dfce;
            border-left: 4px solid #e9aa32;
            border-radius: 14px;
            padding: 18px;
            color: #38251e;
        }

        .bw-report-card strong {
            display: block;
            margin-top: 8px;
            font-size: 1.4rem;
            overflow-wrap: anywhere;
            line-height: 1.3;
        }

        .bw-report-note {
            font-size: .875rem;
            color: #70635c;
        }

        .bw-report-scroll {
            overflow-x: auto;
            margin-top: 16px;
        }

        .bw-report-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .bw-report-table th,
        .bw-report-table td {
            padding: 14px 12px;
            border-bottom: 1px solid #e8dfce;
        }

        .bw-report-table th {
            background: #faebcc;
            color: #38251e;
        }

        .bw-report-table .bw-amount {
            text-align: right;
            white-space: nowrap;
        }

        @media print {
            .bw-no-print {
                display: none !important;
            }

            .bw-report-scroll {
                overflow: visible;
            }

            .bw-report-card,
            .bw-report-table tr {
                break-inside: avoid;
            }
        }
    </style>

    {{-- FILTER PERIODE --}}
    <div class="bw-report-toolbar">

        <label for="report-period" class="bw-no-print">
            Periode
        </label>

        <select
            id="report-period"
            wire:model.live="period"
            class="bw-report-select bw-no-print">

            <option value="7">7 hari terakhir</option>
            <option value="30">30 hari terakhir</option>
            <option value="month">Bulan ini</option>

        </select>

        <span>
            {{ $report['start'] }} – {{ $report['end'] }}
        </span>

        <div class="bw-no-print">

            <x-filament::button
                color="gray"
                icon="heroicon-o-printer"
                type="button"
                onclick="window.print()">

                Cetak / Simpan PDF

            </x-filament::button>

        </div>

    </div>

    {{-- STATISTIK PENJUALAN --}}
    <div class="bw-report-grid">

        <div class="bw-report-card">

            Pesanan terbayar

            <strong>
                {{ number_format($report['orders'], 0, ',', '.') }}
            </strong>

        </div>

        <div class="bw-report-card">

            Total pembayaran

            <strong>
                Rp {{ number_format($report['revenue'], 2, ',', '.') }}
            </strong>

            <p class="bw-report-note">
                Termasuk ongkos kirim
            </p>

        </div>

        <div class="bw-report-card">

            Produk terjual

            <strong>
                {{ number_format($report['units'], 0, ',', '.') }} unit
            </strong>

        </div>

        <div class="bw-report-card">

            Produk terlaris

            <strong>
                {{ $report['best'] }}
            </strong>

            <p class="bw-report-note">
                {{ $report['best_units'] }} unit terjual
            </p>

        </div>

    </div>

    {{-- TABEL LAPORAN --}}
    <x-filament::section>

        <x-slot name="heading">
            Riwayat Pembayaran Terverifikasi
        </x-slot>

        <p class="bw-report-note">
            Berdasarkan tanggal unggah bukti pembayaran.

            Menampilkan {{ $report['rows']->count() }}
            dari {{ $report['transactions'] }} transaksi.

            Tampilan dan cetak maksimal 100 transaksi terbaru;
            CSV mencakup seluruh periode.
        </p>

        <div class="bw-report-scroll">

            <table class="bw-report-table">

                <thead>
                    <tr>
                        <th>Nomor Pesanan</th>
                        <th>Tanggal Unggah Bukti</th>
                        <th>Status</th>
                        <th class="bw-amount">Nominal</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($report['rows'] as $payment)

                        <tr>

                            <td>
                                {{ $payment->order?->order_number ?? '—' }}
                            </td>

                            <td>
                                {{ $payment->paid_at?->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                <x-filament::badge color="success">
                                    Terverifikasi
                                </x-filament::badge>
                            </td>

                            <td class="bw-amount">
                                Rp {{ number_format($payment->amount, 2, ',', '.') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4">
                                Belum ada pembayaran terverifikasi
                                pada periode ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </x-filament::section>

</x-filament-panels::page>