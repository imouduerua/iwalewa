<?php
session_start();
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
require_once __DIR__ . '/../db/connection.php';
?>

<?php require_once __DIR__ . '/../admin/header.php'; ?>
<?php require_once __DIR__ . '/../admin/sidebar.php'; ?>
<?php
$message = $subject = $status = $scheduled_at = '';

// Fetch all users for recipient selection (id, name, email)
$selected_recipients = [];
$all_users = [];

$res = $connect->query("SELECT id, email FROM users WHERE email IS NOT NULL AND email != ''");
while ($row = $res->fetch_assoc()) {
    $row['name'] = $row['email']; // fallback: use email as name
    $all_users[] = $row;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $subject = trim($_POST['subject'] ?? '');
  $message = trim($_POST['message'] ?? '');
  $scheduled_duration = intval($_POST['scheduled_duration'] ?? 0); // Duration in minutes
  $user_timezone = trim($_POST['user_timezone'] ?? '');
  if ($user_timezone === '') {
      $user_timezone = 'Africa/Lagos';
  }
  $scheduled_at = null;
  $selected_recipients = isset($_POST['recipients']) ? $_POST['recipients'] : [];
  $imagePath = '';
  if (!empty($_FILES['image']['name'] ?? '')) {
      $targetDir = '../uploads/newsletter/';
      if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
      $imageName = uniqid('newsletter_') . '_' . basename($_FILES['image']['name']);
      $targetFile = $targetDir . $imageName;
      if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
          $imagePath = $targetFile;
      }
  }

  // Determine recipients
  $recipients = [];
  if (isset($_POST['send_to_all']) && $_POST['send_to_all'] === '1') {
      foreach ($all_users as $u) {
          $recipients[] = $u['email'];
      }
      $recipients_str = 'all';
  } else {
      if (!empty($selected_recipients)) {
          foreach ($all_users as $u) {
              if (in_array($u['id'], $selected_recipients)) {
                  $recipients[] = $u['email'];
              }
          }
      }
      $recipients_str = implode(',', $recipients);
  }

  // Save to log (scheduled or sent)
  $now = date('Y-m-d H:i:s');
  $statusVal = 'sent';
  $sentAt = $now;
  $pastScheduleWarning = '';
  $scheduleDebugMsg = '';

  // If a duration is selected, calculate scheduled_at time using detected user timezone
  if ($scheduled_duration > 0) {
      try {
          $userZone = new DateTimeZone($user_timezone);
          $serverZone = new DateTimeZone(date_default_timezone_get());
          $dt = new DateTime('now', $userZone);
          $dt->add(new DateInterval('PT' . intval($scheduled_duration) . 'M'));
          // Convert to server timezone for storage and scheduler comparison
          $dt->setTimezone($serverZone);
          $scheduled_at = $dt->format('Y-m-d H:i:s');
          $statusVal = 'scheduled';
          $sentAt = null;
      } catch (Exception $e) {
          // fallback to simple timestamp if something goes wrong
          $scheduledTimestamp = time() + ($scheduled_duration * 60);
          $scheduled_at = date('Y-m-d H:i:s', $scheduledTimestamp);
          $statusVal = 'scheduled';
          $sentAt = null;
          $scheduleDebugMsg = '<div class="alert alert-warning">Could not convert timezone; scheduled using server time.</div>';
      }
  }

  if ($statusVal === 'scheduled') {
      $stmt = $connect->prepare("INSERT INTO newsletter_log (subject, message, image_path, recipients, scheduled_at, status, user_timezone) VALUES (?, ?, ?, ?, ?, ?, ?)");
      $stmt->bind_param('sssssss', $subject, $message, $imagePath, $recipients_str, $scheduled_at, $statusVal, $user_timezone);
  } else {
      $stmt = $connect->prepare("INSERT INTO newsletter_log (subject, message, image_path, recipients, scheduled_at, sent_at, status, user_timezone) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
      $stmt->bind_param('ssssssss', $subject, $message, $imagePath, $recipients_str, $scheduled_at, $sentAt, $statusVal, $user_timezone);
  }

  if (!$stmt) {
      $status = '<div class="alert alert-danger">Database error: ' . htmlspecialchars($connect->error) . '</div>';
  } else {
      $stmt->execute();
      $newsletterId = $connect->insert_id;
      $stmt->close();

      if ($statusVal === 'scheduled') {
          // Show scheduled time in Africa/Lagos to the user
          $displayTime = $scheduled_at;
          if (!empty($displayTime) && $displayTime !== '0000-00-00 00:00:00') {
              try {
                  $dtShow = new DateTime($scheduled_at, new DateTimeZone(date_default_timezone_get()));
                  $dtShow->setTimezone(new DateTimeZone('Africa/Lagos'));
                  $displayTime = $dtShow->format('Y-m-d H:i:s');
              } catch (Exception $e) {
              }
          }
          $status = '<div class="alert alert-info">Newsletter scheduled for ' . htmlspecialchars($displayTime) . ' (Africa/Lagos).</div>';
      } else {
          if ($pastScheduleWarning !== '') {
              $status = $pastScheduleWarning;
          }
          // Send now
          require '../vendor/autoload.php'; // For PHPMailer
          $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = '162.254.39.209';
        $mail->SMTPAuth = true;
        $mail->Username = 'noreply@iwalewagallery.com';
        $mail->Password = '6uuE,UAtw5zk';
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->Timeout = 30;
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];
        try {
            foreach ($recipients as $to) {
                $mail->clearAllRecipients();
                $mail->setFrom('noreply@iwalewagallery.com', 'Iwalewa');
                $mail->addAddress($to);
                $mail->isHTML(true);
                $mail->Subject = $subject;
                $siteUrl = 'https://' . $_SERVER['HTTP_HOST'] . '/iwalewa';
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
                $body .= '</a></td>';
                $body .= '</tr></table></td></tr>';
                $body .= '<tr><td style="padding:32px 32px 24px;background:#ffffff;color:#102a43;">';
                $body .= '<h1 style="margin:0;font-size:28px;line-height:36px;font-weight:700;color:#101828;">'.htmlspecialchars($subject).'</h1>';
                $body .= '<p style="margin:20px 0 0;font-size:16px;line-height:28px;color:#475569;">'.nl2br(htmlspecialchars($message)).'</p>';
                if ($imagePath && file_exists($imagePath)) {
                    $cid = 'newsletter_image';
                    $mail->addEmbeddedImage($imagePath, $cid, basename($imagePath));
                    $body .= '<div style="text-align:center;margin:28px 0;">';
                    $body .= '<img src="cid:'.$cid.'" alt="Newsletter image" style="width:100%;max-width:520px;height:auto;border-radius:12px;display:block;margin:0 auto;">';
                    $body .= '</div>';
                }
                $body .= '<div style="margin:0;padding:0 0 20px;border-bottom:1px solid #e2e8f0;"></div>';
                $body .= '<p style="margin:24px 0 0;font-size:16px;line-height:28px;color:#475569;">Thank you for being part of the Iwalewa Gallery community. We are excited to share our latest updates with you.</p>';
                $body .= '<div style="text-align:center;margin:24px 0;">';
                $body .= '<a href="iwalewagallery.com" style="background:#2563eb;color:#ffffff;text-decoration:none;padding:12px 24px;border-radius:999px;display:inline-block;font-size:16px;font-weight:600;">Visit Iwalewa Gallery</a>';
                $body .= '</div>';
                $body .= '</td></tr>';
                $body .= '<tr><td style="background:#f8fafc;padding:24px 32px;color:#64748b;font-size:14px;line-height:21px;">';
                $body .= '<p style="margin:0;">Need help? Contact us at <a href="mailto:support@iwalewagallery.com" style="color:#2563eb;text-decoration:none;">support@iwalewagallery.com</a>.</p>';
                $body .= '<p style="margin:16px 0 0;font-size:14px;line-height:20px;color:#475569;">Connect with us:</p>';
                $body .= '<p style="margin:8px 0 0;">';
                $body .= '<a href="https://www.youtube.com/@iwalewagalleryofart" style="color:#2563eb;text-decoration:none;margin-right:16px;">YouTube</a>';
                $body .= '<a href="https://www.instagram.com/iwalewagalleryofart/" style="color:#2563eb;text-decoration:none;margin-right:16px;">Instagram</a>';
                $body .= '<a href="https://x.com/iwalewagallery" style="color:#2563eb;text-decoration:none;margin-right:16px;">X</a>';
                $body .= '<a href="https://www.facebook.com/iwalewagalleryofarts/" style="color:#2563eb;text-decoration:none;">Facebook</a>';
                $body .= '</p>';
                $body .= '<p style="margin:16px 0 0;color:#94a3b8;">&copy; '.date('Y').' Iwalewa Gallery of Arts. All rights reserved.</p>';
                $body .= '</td></tr>';
                $body .= '</table></td></tr></table></div>';
                $mail->Body = $body;
                $mail->AltBody = strip_tags($message)."\n\nVisit: $siteUrl";
                $mail->send();
            }
            $status = '<div class="alert alert-success">Newsletter sent!</div>';
            if ($scheduleDebugMsg !== '') $status = $scheduleDebugMsg . $status;
            $connect->query("UPDATE newsletter_log SET sent_at='$now', status='sent' WHERE id=$newsletterId");
        } catch (Exception $e) {
            $status = '<div class="alert alert-danger">Error: ' . $mail->ErrorInfo . '</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard/Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="components/mystyles.css">
</head>
<body class="container" style="font-family: 'Commissioner';">
  <div class="container my-4">
    <h2 class="mb-3">Send Newsletter / Broadcast</h2>
    <p class="text-muted">Use this form to send newsletters or broadcast messages to users. You can send to all users or select specific recipients.</p>

  <?= $status ?>
  <form method="POST" enctype="multipart/form-data" class="mb-4" style="max-width:600px;" id="newsletterForm">
    <input type="hidden" name="user_timezone" id="user_timezone" value="<?= htmlspecialchars($user_timezone) ?>">
    <div class="mb-3">
      <label class="form-label">Subject</label>
      <input type="text" name="subject" id="subject" class="form-control" required value="<?= htmlspecialchars($subject) ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Message</label>
      <textarea name="message" id="message" class="form-control" rows="6" required><?= htmlspecialchars($message) ?></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Image (optional)</label>
      <input type="file" name="image" id="image" class="form-control" accept="image/*">
    </div>
    <div class="mb-3">
      <label class="form-label">Recipients</label>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="send_to_all" value="1" id="sendToAll" checked>
        <label class="form-check-label" for="sendToAll">Send to all users</label>
      </div>
      <select name="recipients[]" class="form-select" multiple size="5" id="recipientsSelect">
        <?php foreach ($all_users as $u): ?>
          <option value="<?= $u['id'] ?>" <?= in_array($u['id'], $selected_recipients) ? 'selected' : '' ?>><?= htmlspecialchars($u['email']) ?></option>
        <?php endforeach; ?>
      </select>
      <small class="text-muted">Uncheck "Send to all" to select specific users.</small>
    </div>
    <div class="mb-3">
      <label class="form-label">Schedule for later</label>
      <select name="scheduled_duration" id="scheduledDuration" class="form-select">
        <option value="0" <?= $scheduled_duration === 0 ? 'selected' : '' ?>>Send immediately</option>
        <option value="5" <?= $scheduled_duration === 5 ? 'selected' : '' ?>>5 minutes from now</option>
        <option value="10" <?= $scheduled_duration === 10 ? 'selected' : '' ?>>10 minutes from now</option>
        <option value="15" <?= $scheduled_duration === 15 ? 'selected' : '' ?>>15 minutes from now</option>
        <option value="30" <?= $scheduled_duration === 30 ? 'selected' : '' ?>>30 minutes from now</option>
        <option value="60" <?= $scheduled_duration === 60 ? 'selected' : '' ?>>1 hour from now</option>
        <option value="120" <?= $scheduled_duration === 120 ? 'selected' : '' ?>>2 hours from now</option>
        <option value="240" <?= $scheduled_duration === 240 ? 'selected' : '' ?>>4 hours from now</option>
        <option value="480" <?= $scheduled_duration === 480 ? 'selected' : '' ?>>8 hours from now</option>
        <option value="600" <?= $scheduled_duration === 600 ? 'selected' : '' ?>>10 hours from now</option>
        <option value="720" <?= $scheduled_duration === 720 ? 'selected' : '' ?>>12 hours from now</option>
        <option value="1440" <?= $scheduled_duration === 1440 ? 'selected' : '' ?>>24 hours from now</option>
        <option value="2880" <?= $scheduled_duration === 2880 ? 'selected' : '' ?>>48 hours from now</option>
      </select>
      <small class="text-muted">Select a time to schedule the newsletter, or send immediately.</small>
    </div>
    <button type="button" class="btn btn-secondary me-2" id="previewBtn">Preview</button>
    <button type="submit" class="btn btn-primary">Send / Schedule Newsletter</button>
  </form>
  </div>

  <!-- Preview Modal -->
  <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="previewModalLabel">Newsletter Preview</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="previewBody">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    function initForm() {
      const sendToAllCheckbox = document.getElementById('sendToAll');
      const recipientsSelect = document.getElementById('recipientsSelect');
      const previewBtn = document.getElementById('previewBtn');
      const newsletterForm = document.getElementById('newsletterForm');
      const tzInput = document.getElementById('user_timezone');
      if (tzInput) {
        let tz = '';
        try { tz = Intl.DateTimeFormat().resolvedOptions().timeZone || ''; } catch (e) { tz = ''; }
        if (!tz) {
          const offset = -new Date().getTimezoneOffset();
          const hours = Math.floor(Math.abs(offset) / 60);
          const minutes = Math.abs(offset) % 60;
          tz = 'UTC' + (offset >= 0 ? '+' : '-') + String(hours).padStart(2,'0') + ':' + String(minutes).padStart(2,'0');
        }
        tzInput.value = tz;
      }

      if (sendToAllCheckbox && recipientsSelect) {
        recipientsSelect.disabled = sendToAllCheckbox.checked;
        sendToAllCheckbox.addEventListener('change', function() {
          recipientsSelect.disabled = this.checked;
        });
      }

      if (previewBtn) {
        previewBtn.addEventListener('click', function(e) {
          e.preventDefault();
          const subject = document.getElementById('subject').value;
          const message = document.getElementById('message').value;
          const imageInput = document.getElementById('image');
          let imgHtml = '';
          if (imageInput.files && imageInput.files[0]) {
            const reader = new FileReader();
            reader.onload = function(event) {
              imgHtml = `<div style="text-align:center;margin-bottom:20px;"><img src="${event.target.result}" style="max-width:100%;height:auto;border-radius:6px;" /></div>`;
              showPreview(subject, message, imgHtml);
            };
            reader.readAsDataURL(imageInput.files[0]);
          } else {
            showPreview(subject, message, '');
          }

          function showPreview(subject, message, imgHtml) {
            document.getElementById('previewBody').innerHTML = `
              <div style="background:#f6f6f6;padding:40px 0;font-family:Commissioner,Arial,sans-serif;">
                <div style="max-width:600px;margin:0 auto;background:#fff;border-radius:8px;box-shadow:0 2px 8px #0001;padding:32px;">
                  <div style="text-align:center;margin-bottom:24px;"><img src='https://${window.location.host}/iwalewa/pics/iwalewa-header.png' style='max-width:180px;'></div>
                  ${imgHtml}
                  <h2 style='color:#1a1a1a;font-size:1.5rem;margin-bottom:16px;'>${subject}</h2>
                  <div style='color:#333;font-size:1.1rem;line-height:1.7;margin-bottom:24px;'>${message.replace(/\n/g, '<br>')}</div>
                  <div style='font-size:0.95rem;color:#888;text-align:center;margin-top:32px;'>&copy; ${(new Date()).getFullYear()} Iwalewa Gallery of Arts. All rights reserved.</div>
                </div>
              </div>
            `;
            var modal = new bootstrap.Modal(document.getElementById('previewModal'));
            modal.show();
          }
        });
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initForm);
      } else {
        initForm();
      }
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initForm);
    } else {
      initForm();
    }
  </script>
  <h4>Newsletter Log / History</h4>
  <div class="table-responsive">
    <table class="table table-bordered table-sm">
      <thead>
        <tr>
          <th>ID</th>
          <th>Subject</th>
          <th>Recipients</th>
          <th>Scheduled</th>
          <th>Sent</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $logRows = [];
        $logRes = $connect->query("SELECT * FROM newsletter_log ORDER BY id DESC LIMIT 20");
        while ($row = $logRes->fetch_assoc()) $logRows[] = $row;
        foreach ($logRows as $log): ?>
        <tr>
          <td><?= $log['id'] ?></td>
          <td><?= htmlspecialchars($log['subject']) ?></td>
          <td style="max-width:180px;overflow-x:auto;white-space:nowrap;"><small><?= htmlspecialchars($log['recipients']) ?></small></td>
          <td><?php
            $scheduled_display = $log['scheduled_at'];
            if (!empty($scheduled_display)) {
                try {
                    $dt = new DateTime($scheduled_display, new DateTimeZone(date_default_timezone_get()));
                    $dt->setTimezone(new DateTimeZone('Africa/Lagos'));
                    $scheduled_display = $dt->format('Y-m-d H:i:s');
                } catch (Exception $e) {
                }
            }
            echo htmlspecialchars($scheduled_display);
          ?></td>
          <td><?= htmlspecialchars($log['sent_at']) ?></td>
          <td><?= htmlspecialchars($log['status'] ?? '') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <a href="dashboarda" class="btn btn-secondary">Back to Dashboard</a>


  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
