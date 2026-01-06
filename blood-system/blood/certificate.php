<?php
/**
 * Blood Donor Certificate
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireLogin();

$page_title = 'Blood Donor Certificate';
require_once '../includes/header.php';

$user_id = getUserId();

// Get user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get donation history
$stmt = $pdo->prepare("
    SELECT COUNT(*) as total_donations,
           MIN(donation_date) as first_donation,
           MAX(donation_date) as last_donation
    FROM blood_donations 
    WHERE user_id = ?
");
$stmt->execute([$user_id]);
$donation_stats = $stmt->fetch();

$total_donations = $donation_stats['total_donations'] ?? 0;
$has_donated = $total_donations > 0;
?>

<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6 flex items-center">
            <i class="fas fa-certificate text-red-600 mr-3"></i>Blood Donor Certificate
        </h1>

        <?php if (!$has_donated): ?>
            <div class="card-white p-8 text-center">
                <div class="mb-6">
                    <i class="fas fa-certificate text-6xl text-gray-300 mb-4"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-4">No Certificate Available</h2>
                <p class="text-gray-600 mb-6">You need to donate blood at least once to receive a certificate.</p>
                <a href="/blood-system/blood/donate.php" 
                   class="btn-red text-white px-8 py-3 rounded-lg font-semibold inline-flex items-center">
                    <i class="fas fa-tint mr-2"></i>Register Your First Donation
                </a>
            </div>
        <?php else: ?>
            <!-- Certificate Display -->
            <div class="card-white p-8 md:p-12 mb-6 border-4 border-red-600" id="certificate">
                <div class="text-center">
                    <!-- Certificate Header -->
                    <div class="mb-8">
                        <div class="flex justify-center mb-4">
                            <div class="h-20 w-20 bg-red-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-heartbeat text-4xl text-red-600"></i>
                            </div>
                        </div>
                        <h2 class="text-4xl md:text-5xl font-bold text-red-600 mb-2">AIDWAVE</h2>
                        <p class="text-xl text-gray-600">Emergency & Blood Support System</p>
                        <div class="mt-4">
                            <div class="inline-block border-t-2 border-red-600 w-32"></div>
                        </div>
                    </div>

                    <!-- Certificate Title -->
                    <div class="mb-8">
                        <h3 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">
                            BLOOD DONOR CERTIFICATE
                        </h3>
                        <p class="text-lg text-gray-600">Certificate of Appreciation</p>
                    </div>

                    <!-- Certificate Body -->
                    <div class="mb-8 text-left max-w-2xl mx-auto">
                        <p class="text-lg md:text-xl text-gray-700 mb-6 leading-relaxed">
                            This is to certify that
                        </p>
                        <div class="text-center mb-6">
                            <div class="inline-block border-b-4 border-red-600 pb-2 px-8">
                                <p class="text-2xl md:text-3xl font-bold text-gray-900">
                                    <?php echo htmlspecialchars($user['full_name']); ?>
                                </p>
                            </div>
                        </div>
                        <p class="text-lg md:text-xl text-gray-700 mb-4 leading-relaxed">
                            has generously donated blood <strong class="text-red-600"><?php echo $total_donations; ?> time(s)</strong> 
                            through the AIDWAVE platform, contributing to saving lives and supporting the community.
                        </p>
                        <?php if ($donation_stats['first_donation']): ?>
                            <p class="text-base text-gray-600 mt-4">
                                First Donation: <strong><?php echo date('F j, Y', strtotime($donation_stats['first_donation'])); ?></strong>
                            </p>
                        <?php endif; ?>
                        <?php if ($donation_stats['last_donation']): ?>
                            <p class="text-base text-gray-600">
                                Latest Donation: <strong><?php echo date('F j, Y', strtotime($donation_stats['last_donation'])); ?></strong>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Certificate Footer -->
                    <div class="mt-12 pt-8 border-t-2 border-gray-300">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <div class="border-t-2 border-gray-400 mt-16 pt-2">
                                    <p class="text-sm text-gray-600">Authorized Signature</p>
                                    <p class="text-sm font-semibold text-gray-900">AIDWAVE Administration</p>
                                </div>
                            </div>
                            <div>
                                <div class="border-t-2 border-gray-400 mt-16 pt-2">
                                    <p class="text-sm text-gray-600">Date Issued</p>
                                    <p class="text-sm font-semibold text-gray-900"><?php echo date('F j, Y'); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-8">
                            <p class="text-xs text-gray-500">
                                Certificate ID: AIDWAVE-<?php echo strtoupper(substr(md5($user_id . $total_donations), 0, 8)); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button onclick="downloadCertificate()" 
                        class="btn-red text-white px-8 py-3 rounded-lg font-semibold inline-flex items-center justify-center">
                    <i class="fas fa-download mr-2"></i>Download Certificate
                </button>
                <button onclick="printCertificate()" 
                        class="bg-white border-2 border-red-600 text-red-600 px-8 py-3 rounded-lg font-semibold inline-flex items-center justify-center hover:bg-red-50 transition-all">
                    <i class="fas fa-print mr-2"></i>Print Certificate
                </button>
                <a href="/blood-system/blood/tracker.php" 
                   class="bg-gray-100 text-gray-700 px-8 py-3 rounded-lg font-semibold inline-flex items-center justify-center hover:bg-gray-200 transition-all">
                    <i class="fas fa-history mr-2"></i>View Donation History
                </a>
            </div>

            <!-- Donation Statistics -->
            <div class="card-white p-6 mt-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-chart-bar text-red-600 mr-2"></i>Your Donation Statistics
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="text-center p-4 bg-red-50 rounded-lg">
                        <div class="text-3xl font-bold text-red-600 mb-2"><?php echo $total_donations; ?></div>
                        <div class="text-sm text-gray-600">Total Donations</div>
                    </div>
                    <?php if ($donation_stats['first_donation']): ?>
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <div class="text-lg font-bold text-blue-600 mb-2">
                                <?php echo date('M Y', strtotime($donation_stats['first_donation'])); ?>
                            </div>
                            <div class="text-sm text-gray-600">First Donation</div>
                        </div>
                    <?php endif; ?>
                    <?php if ($donation_stats['last_donation']): ?>
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <div class="text-lg font-bold text-green-600 mb-2">
                                <?php echo date('M Y', strtotime($donation_stats['last_donation'])); ?>
                            </div>
                            <div class="text-sm text-gray-600">Latest Donation</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function printCertificate() {
    const certificate = document.getElementById('certificate');
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
            <head>
                <title>Blood Donor Certificate - <?php echo htmlspecialchars($user['full_name']); ?></title>
                <style>
                    @media print {
                        @page {
                            size: A4 landscape;
                            margin: 20mm;
                        }
                        body {
                            margin: 0;
                            padding: 0;
                        }
                    }
                    body {
                        font-family: Arial, sans-serif;
                        padding: 40px;
                    }
                    .certificate {
                        border: 4px solid #DC2626;
                        padding: 60px;
                        text-align: center;
                    }
                    .header {
                        margin-bottom: 40px;
                    }
                    .logo {
                        width: 80px;
                        height: 80px;
                        background: #FEE2E2;
                        border-radius: 50%;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        margin-bottom: 20px;
                    }
                    .title {
                        font-size: 48px;
                        font-weight: bold;
                        color: #DC2626;
                        margin-bottom: 10px;
                    }
                    .subtitle {
                        font-size: 20px;
                        color: #666;
                    }
                    .cert-title {
                        font-size: 36px;
                        font-weight: bold;
                        margin: 40px 0 20px;
                    }
                    .name {
                        font-size: 32px;
                        font-weight: bold;
                        border-bottom: 4px solid #DC2626;
                        display: inline-block;
                        padding: 10px 40px;
                        margin: 30px 0;
                    }
                    .body-text {
                        font-size: 18px;
                        line-height: 1.8;
                        margin: 30px 0;
                        text-align: left;
                        max-width: 600px;
                        margin-left: auto;
                        margin-right: auto;
                    }
                    .footer {
                        margin-top: 60px;
                        padding-top: 30px;
                        border-top: 2px solid #ccc;
                        display: flex;
                        justify-content: space-around;
                    }
                    .signature {
                        border-top: 2px solid #666;
                        margin-top: 80px;
                        padding-top: 10px;
                    }
                </style>
            </head>
            <body>
                ${certificate.innerHTML}
            </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    setTimeout(() => {
        printWindow.print();
    }, 250);
}

function downloadCertificate() {
    // Use html2canvas library to convert to image
    if (typeof html2canvas === 'undefined') {
        // Load html2canvas if not available
        const script = document.createElement('script');
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js';
        script.onload = function() {
            downloadCertificateImage();
        };
        document.head.appendChild(script);
    } else {
        downloadCertificateImage();
    }
}

function downloadCertificateImage() {
    const certificate = document.getElementById('certificate');
    html2canvas(certificate, {
        backgroundColor: '#ffffff',
        scale: 2,
        logging: false
    }).then(canvas => {
        const link = document.createElement('a');
        link.download = 'AIDWAVE_Blood_Donor_Certificate_<?php echo htmlspecialchars($user['full_name']); ?>.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    });
}
</script>

<!-- html2canvas for certificate download -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<?php require_once '../includes/footer.php'; ?>

