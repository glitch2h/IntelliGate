<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101c2d">
    <title>Tiket Parkir Digital - IntelliGate</title>

    <style>
        * { box-sizing: border-box; }

        :root {
            --navy: #101c2d;
            --navy-soft: #1b2b40;
            --gold: #c6a66b;
            --gold-dark: #a88b55;
            --ivory: #f4f1e9;
            --muted: #78818d;
            --line: #e9e4da;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 42px 18px;
            display: grid;
            place-items: center;
            background:
                radial-gradient(circle at 15% 10%, #e8dfcc 0, transparent 30%),
                var(--ivory);
            color: var(--navy);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        .page {
            width: 100%;
            max-width: 490px;
        }

        .page-label {
            margin-bottom: 18px;
            text-align: center;
            color: #8b806d;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 3px;
        }

        .ticket {
            overflow: hidden;
            background: #fff;
            border: 1px solid #e9e3d8;
            border-radius: 24px;
            box-shadow: 0 28px 80px #14223816;
        }

        .ticket-header {
            position: relative;
            overflow: hidden;
            padding: 30px 28px 32px;
            background: var(--navy);
            color: white;
            text-align: center;
        }

        .ticket-header::before,
        .ticket-header::after {
            position: absolute;
            width: 180px;
            height: 180px;
            border: 1px solid #c6a66b25;
            border-radius: 50%;
            content: "";
        }

        .ticket-header::before {
            top: -125px;
            left: -80px;
        }

        .ticket-header::after {
            right: -100px;
            bottom: -145px;
            width: 230px;
            height: 230px;
        }

        .brand {
            position: relative;
            color: var(--gold);
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 4px;
        }

        h1 {
            position: relative;
            margin: 15px 0 8px;
            font-size: 25px;
            letter-spacing: -.7px;
        }

        .header-description {
            position: relative;
            margin: 0;
            color: #b8c1cd;
            font-size: 12px;
            line-height: 1.7;
        }

        .ticket-body {
            padding: 27px;
        }

        .slot-panel {
            padding: 24px 18px;
            border: 1px solid #eee7da;
            border-radius: 17px;
            background: #faf8f3;
            text-align: center;
        }

        .eyebrow {
            color: var(--gold-dark);
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 2.2px;
        }

        .slot-code {
            margin: 8px 0 12px;
            color: var(--navy);
            font-size: 58px;
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -2px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            border-radius: 30px;
            background: #eaf5ee;
            color: #28764e;
            font-size: 11px;
            font-weight: 800;
        }

        .status::before {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            content: "";
        }

        .status.pending { background: #fff4df; color: #9a6b20; }
        .status.active { background: #eaf5ee; color: #28764e; }
        .status.exit { background: #edf2fa; color: #496c9d; }
        .status.completed { background: #edf0f3; color: #687482; }
        .status.cancelled { background: #faeeee; color: #ae4d4d; }

        .section-heading {
            margin: 26px 0 16px;
            color: #8c806d;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .details {
            padding-bottom: 12px;
            border-bottom: 1px dashed #ddd6c9;
        }

        .detail {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 18px;
            margin: 16px 0;
            font-size: 12px;
        }

        .detail span {
            color: var(--muted);
        }

        .detail strong {
            max-width: 60%;
            color: var(--navy);
            text-align: right;
            overflow-wrap: anywhere;
        }

        .qr-section {
            padding-top: 25px;
            text-align: center;
        }

        .qr-frame {
            width: 204px;
            height: 204px;
            margin: 18px auto 14px;
            display: grid;
            place-items: center;
            border: 1px solid #eee8dd;
            border-radius: 17px;
            background: white;
            box-shadow: 0 8px 25px #1422380a;
        }

        #ticketQr {
            display: grid;
            place-items: center;
            min-width: 168px;
            min-height: 168px;
        }

        #ticketQr img,
        #ticketQr canvas {
            display: block;
            max-width: 100%;
            height: auto;
        }

        .qr-help {
            max-width: 290px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        .error {
            color: #bd5656;
            font-size: 12px;
        }

        .actions {
            display: flex;
            gap: 11px;
            margin-top: 25px;
        }

        button,
        .home-link {
            min-height: 46px;
            flex: 1;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border: 0;
            border-radius: 11px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .print-button {
            background: var(--navy);
            color: white;
        }

        .print-button:hover {
            background: var(--navy-soft);
            transform: translateY(-2px);
        }

        .home-link {
            background: #f1ede5;
            color: #65563f;
        }

        .home-link:hover {
            background: #e9e1d4;
            transform: translateY(-2px);
        }

        .ticket-footer {
            padding: 17px 22px;
            border-top: 1px solid #f0ece5;
            background: #fcfbf9;
            color: #858b94;
            font-size: 10px;
            line-height: 1.8;
            text-align: center;
        }

        .footer-brand {
            margin-top: 7px;
            color: #a88b55;
            font-size: 9px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        @media (max-width: 480px) {
            body { padding: 22px 12px; }
            .ticket { border-radius: 19px; }
            .ticket-header { padding: 26px 20px; }
            .ticket-body { padding: 21px 18px; }
            .slot-code { font-size: 52px; }
            .actions { flex-direction: column; }
        }

        @media print {
            @page { margin: 12mm; }

            body {
                display: block;
                padding: 0;
                background: white;
            }

            .page { max-width: 100%; }
            .page-label, .actions { display: none !important; }

            .ticket {
                max-width: 490px;
                margin: 0 auto;
                border: 1px solid #ddd;
                border-radius: 12px;
                box-shadow: none;
            }

            .ticket-header {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .slot-panel,
            .status,
            .ticket-footer {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
<main class="page">
    <div class="page-label">DIGITAL PARKING PASS</div>

    @php
        $statusLabels = [
            'PENDING_ENTRY' => 'Menunggu kendaraan masuk',
            'ACTIVE' => 'Sedang parkir',
            'EXIT_PENDING' => 'Menunggu keluar',
            'COMPLETED' => 'Sesi parkir selesai',
            'CANCELLED' => 'Sesi dibatalkan',
        ];

        $statusClasses = [
            'PENDING_ENTRY' => 'pending',
            'ACTIVE' => 'active',
            'EXIT_PENDING' => 'exit',
            'COMPLETED' => 'completed',
            'CANCELLED' => 'cancelled',
        ];

        $sessionStatus = $ticket->parkingSession->status;
    @endphp

    <article class="ticket">
        <header class="ticket-header">
            <div class="brand">IntelliGate</div>
            <h1>Tiket Parkir Digital</h1>
            <p class="header-description">
                Simpan tiket ini selama kendaraan berada di area parkir.
            </p>
        </header>

        <div class="ticket-body">
            <section class="slot-panel">
                <div class="eyebrow">NOMOR SLOT PARKIR</div>
                <div class="slot-code">
                    {{ $ticket->parkingSession->parkingSlot->slot_code }}
                </div>
                <div class="status {{ $statusClasses[$sessionStatus] ?? 'pending' }}">
                    {{ $statusLabels[$sessionStatus] ?? $sessionStatus }}
                </div>
            </section>

            <div class="section-heading">INFORMASI PARKIR</div>

            <section class="details">
                <div class="detail">
                    <span>Kode sesi</span>
                    <strong>{{ $ticket->parkingSession->session_code }}</strong>
                </div>

                <div class="detail">
                    <span>Jenis pengunjung</span>
                    <strong>Pengunjung / Guest</strong>
                </div>

                <div class="detail">
                    <span>Waktu masuk</span>
                    <strong>
                        {{ $ticket->parkingSession->entry_at?->format('d/m/Y H:i') ?? 'Belum tercatat' }}
                    </strong>
                </div>

                
            </section>

            <section class="qr-section">
                <div class="eyebrow">QR CODE TIKET</div>

                <div class="qr-frame">
                    <div id="ticketQr"></div>
                </div>

                <p class="qr-help">
                    QR Code ini mengarah ke halaman tiket digital Anda.
                    Simpan atau cetak tiket untuk ditunjukkan saat diperlukan.
                </p>

                <p class="error" id="qrError" hidden>
                    QR Code gagal dimuat. Periksa koneksi internet.
                </p>
            </section>

            <div class="actions">
                <button type="button" class="print-button" id="downloadTicketBtn">
    Download Tiket
</button>

                <a href="/" class="home-link">
                    Kembali ke Beranda
                </a>
            </div>
        </div>

        <footer class="ticket-footer">
            Pastikan kendaraan menempati slot yang tercantum pada tiket.
            Jangan membagikan tautan tiket kepada orang lain.
            <div class="footer-brand">SMART PARKING SYSTEM</div>
        </footer>
    </article>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
const ticketUrl = @json(url()->current());
const qrContainer = document.getElementById('ticketQr');

if (typeof QRCode !== 'undefined') {
    new QRCode(qrContainer, {
        text: ticketUrl,
        width: 168,
        height: 168,
        colorDark: '#101c2d',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
    });
} else {
    document.getElementById('qrError').hidden = false;
}
 
const downloadTicketBtn = document.getElementById('downloadTicketBtn');

const ticketPdfData = {
    slot: @json($ticket->parkingSession->parkingSlot->slot_code),
    sessionCode: @json($ticket->parkingSession->session_code),
    status: @json($statusLabels[$sessionStatus] ?? $sessionStatus),
    entryTime: @json($ticket->parkingSession->entry_at?->format('d/m/Y H:i') ?? 'Belum tercatat'),
    expiryTime: @json($ticket->expires_at?->format('d/m/Y H:i') ?? 'Tidak dibatasi')
};

downloadTicketBtn.addEventListener('click', function () {
    if (!window.jspdf || !window.jspdf.jsPDF) {
        alert('Library PDF gagal dimuat. Periksa koneksi internet.');
        return;
    }

    const qrCanvas = qrContainer.querySelector('canvas');

    if (!qrCanvas) {
        alert('QR Code belum siap. Tunggu beberapa saat lalu coba lagi.');
        return;
    }

    try {
        downloadTicketBtn.disabled = true;
        downloadTicketBtn.textContent = 'Menyiapkan PDF...';

        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({
            orientation: 'portrait',
            unit: 'mm',
            format: 'a5'
        });

        const pageWidth = 148;

        // Header.
        pdf.setFillColor(16, 28, 45);
        pdf.rect(0, 0, pageWidth, 31, 'F');

        pdf.setTextColor(230, 211, 169);
        pdf.setFont('helvetica', 'bold');
        pdf.setFontSize(17);
        pdf.text('IntelliGate', 74, 13, { align: 'center' });

        pdf.setTextColor(255, 255, 255);
        pdf.setFontSize(11);
        pdf.setFont('helvetica', 'normal');
        pdf.text('TIKET PARKIR DIGITAL', 74, 22, { align: 'center' });

        // Slot parkir.
        pdf.setFillColor(16, 28, 45);
        pdf.roundedRect(14, 36, 120, 35, 3, 3, 'F');

        pdf.setTextColor(230, 211, 169);
        pdf.setFontSize(9);
        pdf.text('NOMOR SLOT PARKIR', 74, 46, { align: 'center' });

        pdf.setTextColor(255, 255, 255);
        pdf.setFont('helvetica', 'bold');
        pdf.setFontSize(25);
        pdf.text(String(ticketPdfData.slot), 74, 62, { align: 'center' });

        // Status.
        pdf.setTextColor(37, 132, 97);
        pdf.setFont('helvetica', 'bold');
        pdf.setFontSize(10);
        pdf.text(String(ticketPdfData.status), 74, 79, { align: 'center' });

        // Informasi tiket.
        pdf.setTextColor(16, 28, 45);
        pdf.setFont('helvetica', 'bold');
        pdf.setFontSize(10);
        pdf.text('INFORMASI PARKIR', 14, 91);

        pdf.setDrawColor(233, 229, 220);
        pdf.line(14, 94, 134, 94);

        const details = [
            ['Kode sesi', ticketPdfData.sessionCode],
            ['Jenis pengunjung', 'Pengunjung / Guest'],
            ['Waktu masuk', ticketPdfData.entryTime],
            ['Masa berlaku', ticketPdfData.expiryTime]
        ];

        let y = 102;

        details.forEach(function (item) {
            pdf.setFont('helvetica', 'normal');
            pdf.setFontSize(9);
            pdf.setTextColor(120, 129, 141);
            pdf.text(item[0], 14, y);

            pdf.setFont('helvetica', 'bold');
            pdf.setTextColor(16, 28, 45);
            pdf.text(String(item[1]), 134, y, { align: 'right' });

            y += 9;
        });

        // QR Code.
        pdf.setDrawColor(233, 229, 220);
        pdf.line(14, 139, 134, 139);

        pdf.setFont('helvetica', 'bold');
        pdf.setFontSize(9);
        pdf.setTextColor(16, 28, 45);
        pdf.text('QR CODE TIKET', 74, 146, { align: 'center' });

        const qrData = qrCanvas.toDataURL('image/png');
        pdf.addImage(qrData, 'PNG', 49, 150, 50, 50);

        // Footer.
        pdf.setFont('helvetica', 'normal');
        pdf.setFontSize(7);
        pdf.setTextColor(120, 129, 141);
        pdf.text(
            'Tunjukkan QR Code ini saat diperlukan.',
            74,
            205,
            { align: 'center' }
        );

        const safeCode = String(ticketPdfData.sessionCode)
            .replace(/[^a-zA-Z0-9_-]/g, '-');

        pdf.save('IntelliGate-Tiket-' + safeCode + '.pdf');

    } catch (error) {
        console.error(error);
        alert('PDF gagal dibuat. Silakan coba kembali.');
    } finally {
        downloadTicketBtn.disabled = false;
        downloadTicketBtn.textContent = 'Download Tiket';
    }
});
</script>
</body>
</html>