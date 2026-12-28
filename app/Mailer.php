<?php
declare(strict_types=1);

namespace App;

final class Mailer
{
    /**
     * Render the obsidian-and-gold HTML email notification template.
     */
    public static function render(string $recipientName, string $intro, string $bodyText, array $details = [], ?string $dateLabel = null): string
    {
        $siteTitle = (string) setting('site_title', 'TrustedFundsLtd');
        $supportEmail = (string) setting('support_email', 'support@trustedfundsltd.com');
        $dateText = $dateLabel ?: date('M j, Y');
        $safeName = htmlspecialchars($recipientName, ENT_QUOTES, 'UTF-8');
        $safeIntro = htmlspecialchars($intro, ENT_QUOTES, 'UTF-8');
        $safeBody = nl2br(htmlspecialchars($bodyText, ENT_QUOTES, 'UTF-8'));
        $safeEmail = htmlspecialchars($supportEmail, ENT_QUOTES, 'UTF-8');
        $safeTitle = htmlspecialchars($siteTitle, ENT_QUOTES, 'UTF-8');

        $detailRows = '';
        foreach ($details as $label => $value) {
            $detailRows .= sprintf(
                '<div style="color:#f1f5f9;font-size:14px;line-height:1.75;margin:0;">%s: <span style="color:#ffffff;font-weight:600;">%s</span></div>',
                htmlspecialchars((string) $label, ENT_QUOTES, 'UTF-8'),
                htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8')
            );
        }
        $detailsBlock = $detailRows !== ''
            ? '<div style="margin:22px 0;">' . $detailRows . '</div>'
            : '';

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>{$safeTitle} Notification</title>
</head>
<body style="margin:0;padding:0;background:#050505;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif;color:#e5e7eb;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#050505;padding:24px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background:#0d0d0d;border:1px solid #1f1f1f;">
          <tr>
            <td align="center" style="background:#141414;padding:26px 24px 20px;">
              <table role="presentation" cellspacing="0" cellpadding="0">
                <tr>
                  <td style="padding-right:12px;vertical-align:middle;">
                    <div style="width:44px;height:36px;border-radius:6px;background:linear-gradient(135deg,#f0b429 0%,#ca8a04 60%,#1e40af 100%);color:#0b0b0b;font-weight:900;font-size:18px;line-height:36px;text-align:center;font-family:Arial,sans-serif;letter-spacing:-1px;">TF</div>
                  </td>
                  <td style="vertical-align:middle;font-size:23px;font-weight:800;letter-spacing:0.08em;color:#f0b429;text-transform:uppercase;">
                    {$safeTitle}
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="height:10px;background:#eab308;font-size:0;line-height:0;">&nbsp;</td>
          </tr>
          <tr>
            <td style="padding:26px 32px 34px;background:#0c0c0c;">
              <div style="text-align:center;color:#9ca3af;font-size:13px;margin-bottom:26px;">{$dateText}</div>
              <div style="color:#d4af37;font-size:16px;font-weight:700;margin-bottom:18px;">Hello {$safeName},</div>
              <p style="color:#f3f4f6;font-size:14.5px;line-height:1.6;margin:0 0 16px;">{$safeIntro}</p>
              <p style="color:#f3f4f6;font-size:14.5px;line-height:1.6;margin:0 0 8px;">{$safeBody}</p>
              {$detailsBlock}
              <p style="color:#d1d5db;font-size:14px;line-height:1.6;margin:28px 0 22px;">
                For questions contact us at <a href="mailto:{$safeEmail}" style="color:#60a5fa;text-decoration:none;">{$safeEmail}</a>
              </p>
              <div style="color:#f3f4f6;font-size:14px;line-height:1.55;">
                Sincerely,<br>
                <strong>{$safeTitle} Operations Desk.</strong>
              </div>
            </td>
          </tr>
          <tr>
            <td style="height:10px;background:#eab308;font-size:0;line-height:0;">&nbsp;</td>
          </tr>
          <tr>
            <td style="padding:18px 28px;background:#141414;color:#d1d5db;font-size:13px;">
              <a href="mailto:{$safeEmail}" style="color:#d1d5db;text-decoration:none;">{$safeEmail}</a>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
HTML;
    }

    /**
     * Send via Resend HTTP API when RESEND_API_KEY is configured, and log every message to email_logs.
     */
    public static function send(
        ?int $userId,
        string $toEmail,
        string $recipientName,
        string $subject,
        string $intro,
        string $bodyText,
        array $details = []
    ): int {
        $html = self::render($recipientName, $intro, $bodyText, $details);
        $now = date('Y-m-d H:i:s');
        $status = 'Logged (Local Preview)';

        $cfg = app_config('mail', []);
        $apiKey = trim((string) ($cfg['resend_api_key'] ?? ''));

        if ($apiKey !== '') {
            $fromName = (string) ($cfg['from_name'] ?? 'TrustedFundsLtd');
            $fromAddr = (string) ($cfg['from_address'] ?? 'support@trustedfundsltd.com');
            $replyTo = (string) setting('support_email', $fromAddr);
            $plainText = "Hello {$recipientName},\n\n{$intro}\n\n{$bodyText}\n";
            if ($details) {
                $plainText .= "\n";
                foreach ($details as $label => $value) {
                    $plainText .= "{$label}: {$value}\n";
                }
            }
            $plainText .= "\nQuestions? Reply to {$replyTo}\n\nSincerely,\nTrustedFundsLtd Operations Desk";
            $status = self::dispatchResend($apiKey, "{$fromName} <{$fromAddr}>", $toEmail, $subject, $html, $plainText, $replyTo);
        }

        Database::query(
            'INSERT INTO email_logs (user_id, recipient_email, recipient_name, subject, body_html, status, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$userId, $toEmail, $recipientName, $subject, $html, $status, $now]
        );

        return Database::lastId();
    }

    private static function dispatchResend(string $apiKey, string $from, string $to, string $subject, string $html, string $plainText = '', string $replyTo = ''): string
    {
        if (!function_exists('curl_init')) {
            return 'Resend Skipped (cURL unavailable)';
        }

        $data = [
            'from' => $from,
            'to' => [$to],
            'subject' => $subject,
            'html' => $html,
        ];
        if ($plainText !== '') {
            $data['text'] = $plainText;
        }
        if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
            $data['reply_to'] = $replyTo;
        }
        $payload = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $ch = curl_init('https://api.resend.com/emails');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $apiKey,
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => $payload,
        ]);

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($curlErr !== '') {
            return 'Resend Error: ' . substr($curlErr, 0, 120);
        }

        $decoded = is_string($response) ? json_decode($response, true) : null;
        if ($httpCode >= 200 && $httpCode < 300 && !empty($decoded['id'])) {
            return 'Sent via Resend (' . $decoded['id'] . ')';
        }

        $msg = $decoded['message'] ?? ('HTTP ' . $httpCode);
        return 'Resend Error: ' . substr((string) $msg, 0, 120);
    }

    /**
     * Fetch a single received email body from Resend Receiving API.
     */
    public static function fetchInboundEmail(string $emailId): ?array
    {
        $apiKey = trim((string) app_config('mail.resend_api_key', ''));
        if ($apiKey === '' || $emailId === '' || !function_exists('curl_init')) {
            return null;
        }
        $ch = curl_init('https://api.resend.com/emails/receiving/' . rawurlencode($emailId));
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $apiKey],
        ]);
        $res = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code >= 200 && $code < 300 && is_string($res)) {
            $data = json_decode($res, true);
            return is_array($data) ? $data : null;
        }
        return null;
    }

    /**
     * List recent received emails from Resend Receiving API.
     */
    public static function listInboundEmails(): array
    {
        $apiKey = trim((string) app_config('mail.resend_api_key', ''));
        if ($apiKey === '' || !function_exists('curl_init')) {
            return [];
        }
        $ch = curl_init('https://api.resend.com/emails/receiving');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $apiKey],
        ]);
        $res = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code >= 200 && $code < 300 && is_string($res)) {
            $data = json_decode($res, true);
            return is_array($data['data'] ?? null) ? $data['data'] : [];
        }
        return [];
    }

    /**
     * Notify platform administrators of key client events (registration, deposits, withdrawals, KYC, tickets).
     */
    public static function notifyAdmin(string $subject, string $intro, string $bodyText, array $details = []): void
    {
        $recipients = [];
        $supportEmail = strtolower(trim((string) setting('support_email', 'support@trustedfundsltd.com')));
        if (filter_var($supportEmail, FILTER_VALIDATE_EMAIL)) {
            $recipients[$supportEmail] = true;
        }
        $envAlert = strtolower(trim((string) (getenv('ADMIN_ALERT_EMAIL') ?: '')));
        if ($envAlert !== '' && filter_var($envAlert, FILTER_VALIDATE_EMAIL)) {
            $recipients[$envAlert] = true;
        }
        try {
            $admins = Database::fetchAll('SELECT email FROM admins WHERE status = 1');
            foreach ($admins as $a) {
                $em = strtolower(trim((string) ($a['email'] ?? '')));
                if ($em !== '' && filter_var($em, FILTER_VALIDATE_EMAIL)) {
                    $recipients[$em] = true;
                }
            }
        } catch (\Throwable) {
            // Ignore if table unavailable
        }
        foreach (array_keys($recipients) as $toEmail) {
            self::send(null, $toEmail, 'Admin', $subject, $intro, $bodyText, $details);
        }
    }
}
