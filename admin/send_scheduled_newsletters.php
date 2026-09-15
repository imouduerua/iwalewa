<?php
// Run this from the command line or a scheduled task to deliver newsletters marked as scheduled.
// Example (Windows Task Scheduler): php "C:\xampp\htdocs\iwalewa\admin\send_scheduled_newsletters.php"

if (php_sapi_name() !== 'cli') {
    echo "This script must be run from the command line.\n";
    exit(1);
}

require __DIR__ . '/../db/connection.php';
require __DIR__ . '/../vendor/autoload.php';

$now = date('Y-m-d H:i:s');
$pendingSql = "SELECT * FROM newsletter_log WHERE status = 'scheduled' AND scheduled_at <= NOW() ORDER BY scheduled_at ASC";
$pending = $connect->query($pendingSql);

if (!$pending) {
    echo "Failed to load scheduled newsletters: " . $connect->error . "\n";
    exit(1);
}

if ($pending->num_rows === 0) {
    echo "No scheduled newsletters due at $now.\n";
    exit(0);
}

function getRecipientsFromRecord($connect, string $recipients): array {
    if (trim($recipients) === 'all') {
        $result = $connect->query("SELECT email FROM users WHERE email IS NOT NULL AND email != ''");
        if (!$result) {
            return [];
        }
        $emails = [];
        while ($row = $result->fetch_assoc()) {
            $emails[] = $row['email'];
        }
        return array_unique($emails);
    }

    $emails = array_map('trim', explode(',', $recipients));
    return array_values(array_filter($emails));
}

function createMailer(): PHPMailer\PHPMailer\PHPMailer {
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = '162.254.39.209';
    $mail->SMTPAuth = true;
    $mail->Username = 'noreply@iwalewagallery.com';
    $mail->Password = '6uuE,UAtw5zk';
    $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->Timeout = 30;
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true,
        ],
    ];
    $mail->setFrom('noreply@iwalewagallery.com', 'Iwalewa');
    $mail->isHTML(true);
    return $mail;
}

function buildNewsletterBody(string $subject, string $message, string $imagePath = ''): array {
    $siteUrl = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'iwalewagallery.com') . '/iwalewa';
    $preheader = substr(strip_tags($message), 0, 120);
    $body = '<div style="margin:0;padding:0;background-color:#f4f5f8;font-family:Arial,Helvetica,sans-serif;">';
    $body .= '<span style="display:none;font-size:1px;line-height:1px;max-height:0;max-width:0;opacity:0;overflow:hidden;">'.htmlspecialchars($preheader).'</span>';
    $body .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f5f8;width:100%;min-width:100%;">';
    $body .= '<tr><td align="center" style="padding:24px 16px;">';
    $body .= '<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 18px 48px rgba(15,23,42,0.08);">';
    $body .= '<tr><td style="background:#0f172a;padding:18px 24px;text-align:center;">';
    $body .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>';
    $body .= '<td style="width:64px;vertical-align:middle;text-align:left;padding-left:8px;">';
    $body .= '<a href="'.htmlspecialchars($siteUrl).'" style="display:inline-block;text-decoration:none;">';
    $body .= '<img src="https://iwalewagallery.com/pics/iwalewa_gallery_of_arts.png" width="40" alt="Iwalewa" style="border:none;text-decoration:none;height:auto;display:block;">';
    $body .= '</a></td>';
    $body .= '<td style="vertical-align:middle;text-align:left;padding-left:12px;">';
    $body .= '<a href="'.htmlspecialchars($siteUrl).'" style="color:#ffffff;text-decoration:none;">';
    $body .= '<span style="font-size:20px;font-weight:700;line-height:1.1;">Iwalewa Gallery of Arts</span>';
    $body .= '</a></td></tr></table></td></tr>';
    $body .= '<tr><td style="padding:32px 32px 24px;background:#ffffff;color:#102a43;">';
    $body .= '<h1 style="margin:0;font-size:28px;line-height:36px;font-weight:700;color:#101828;">'.htmlspecialchars($subject).'</h1>';
    $body .= '<p style="margin:20px 0 0;font-size:16px;line-height:28px;color:#475569;">'.nl2br(htmlspecialchars($message)).'</p>';

    if ($imagePath && file_exists($imagePath)) {
        $cid = 'newsletter_image';
        $body .= '<div style="text-align:center;margin:28px 0;">';
        $body .= '<img src="cid:'.$cid.'" alt="Newsletter image" style="width:100%;max-width:520px;height:auto;border-radius:12px;display:block;margin:0 auto;">';
        $body .= '</div>';
    }
    $body .= '<div style="margin:0;padding:0 0 20px;border-bottom:1px solid #e2e8f0;"></div>';
    $body .= '<p style="margin:24px 0 0;font-size:16px;line-height:28px;color:#475569;">Thank you for being part of the Iwalewa Gallery community. We are excited to share our latest updates with you.</p>';
    $body .= '<div style="text-align:center;margin:24px 0;">';
    $body .= '<a href="'.htmlspecialchars($siteUrl).'" style="background:#2563eb;color:#ffffff;text-decoration:none;padding:12px 24px;border-radius:999px;display:inline-block;font-size:16px;font-weight:600;">Visit Iwalewa Gallery</a>';
    $body .= '</div></td></tr>';
    $body .= '<tr><td style="background:#f8fafc;padding:24px 32px;color:#64748b;font-size:14px;line-height:21px;">';
    $body .= '<p style="margin:0;">Need help? Contact us at <a href="mailto:support@iwalewagallery.com" style="color:#2563eb;text-decoration:none;">support@iwalewagallery.com</a>.</p>';
    $body .= '<p style="margin:16px 0 0;font-size:14px;line-height:20px;color:#475569;">Connect with us:</p>';
    $body .= '<p style="margin:8px 0 0;"><a href="https://www.youtube.com/@iwalewagalleryofart" style="color:#2563eb;text-decoration:none;margin-right:16px;">YouTube</a><a href="https://www.instagram.com/iwalewagalleryofart/" style="color:#2563eb;text-decoration:none;margin-right:16px;">Instagram</a><a href="https://x.com/iwalewagallery" style="color:#2563eb;text-decoration:none;margin-right:16px;">X</a><a href="https://www.facebook.com/iwalewagalleryofarts/" style="color:#2563eb;text-decoration:none;">Facebook</a></p>';
    $body .= '<p style="margin:16px 0 0;color:#94a3b8;">&copy; '.date('Y').' Iwalewa Gallery of Arts. All rights reserved.</p>';
    $body .= '</td></tr></table></td></tr></table></div>';

    return [$body, strip_tags($message) . "\n\nVisit: $siteUrl"];
}

$sentCount = 0;
$failedCount = 0;

while ($newsletter = $pending->fetch_assoc()) {
    $subject = $newsletter['subject'];
    $message = $newsletter['message'];
    $imagePath = $newsletter['image_path'];
    $recipients = getRecipientsFromRecord($connect, $newsletter['recipients']);
    $newsletterId = intval($newsletter['id']);

    if (empty($recipients)) {
        echo "Newsletter ID $newsletterId has no recipients, skipping.\n";
        $connect->query("UPDATE newsletter_log SET status='failed' WHERE id=$newsletterId");
        $failedCount++;
        continue;
    }

    try {
        $mail = createMailer();
        list($body, $altBody) = buildNewsletterBody($subject, $message, $imagePath);
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->AltBody = $altBody;

        if ($imagePath && file_exists($imagePath)) {
            $mail->addEmbeddedImage($imagePath, 'newsletter_image', basename($imagePath));
        }

        foreach ($recipients as $toAddress) {
            $mail->clearAllRecipients();
            $mail->addAddress($toAddress);
            $mail->send();
            echo "Sent newsletter ID $newsletterId to $toAddress\n";
        }

        $sentAt = date('Y-m-d H:i:s');
        $connect->query("UPDATE newsletter_log SET status='sent', sent_at='$sentAt' WHERE id=$newsletterId");
        $sentCount++;
    } catch (Exception $e) {
        echo "Failed to send newsletter ID $newsletterId: " . $mail->ErrorInfo . "\n";
        $connect->query("UPDATE newsletter_log SET status='failed' WHERE id=$newsletterId");
        $failedCount++;
    }
}

echo "Done. Sent: $sentCount, Failed: $failedCount.\n";
