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
                '<tr><td style="padding:9px 0;color:#64748b;font-size:13.5px;border-bottom:1px solid #e2e8f0;width:44%%;">%s</td><td style="padding:9px 0;color:#0f172a;font-size:13.5px;font-weight:600;border-bottom:1px solid #e2e8f0;text-align:right;">%s</td></tr>',
                htmlspecialchars((string) $label, ENT_QUOTES, 'UTF-8'),
                htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8')
            );
        }
        $detailsBlock = $detailRows !== ''
            ? '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:22px 0;background:#f8fafc;border:1px solid #e2e8f0;border-left:4px solid #10b981;border-radius:8px;padding:4px 16px;">' . $detailRows . '</table>'
            : '';

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>{$safeTitle}</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1e293b;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f1f5f9;padding:28px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:580px;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
          <tr>
            <td style="background:#0f172a;padding:22px 28px;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                  <td style="vertical-align:middle;">
                    <table role="presentation" cellspacing="0" cellpadding="0">
                      <tr>
                        <td style="padding-right:11px;vertical-align:middle;">
                          <div style="width:36px;height:36px;border-radius:8px;background:linear-gradient(135deg,#f0b429 0%,#ca8a04 60%,#1e40af 100%);color:#0b0b0b;font-weight:900;font-size:15px;line-height:36px;text-align:center;font-family:Arial,sans-serif;letter-spacing:-0.5px;">TF</div>
                        </td>
                        <td style="vertical-align:middle;font-size:18px;font-weight:800;letter-spacing:0.06em;color:#f0b429;text-transform:uppercase;">
                          {$safeTitle}
                        </td>
                      </tr>
                    </table>
                  </td>
                  <td align="right" style="vertical-align:middle;color:#94a3b8;font-size:12px;">{$dateText}</td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="height:4px;background:linear-gradient(90deg,#f0b429 0%,#10b981 60%,#2563eb 100%);font-size:0;line-height:0;">&nbsp;</td>
          </tr>
          <tr>
            <td style="padding:28px 32px 26px;background:#ffffff;">
              <div style="color:#0f172a;font-size:16px;font-weight:700;margin-bottom:14px;">Hello {$safeName},</div>
              <p style="color:#0f766e;font-size:14.5px;font-weight:600;line-height:1.55;margin:0 0 12px;">{$safeIntro}</p>
              <p style="color:#334155;font-size:14.5px;line-height:1.65;margin:0 0 8px;">{$safeBody}</p>
              {$detailsBlock}
              <p style="color:#475569;font-size:13.5px;line-height:1.6;margin:22px 0 18px;">
                If you have any questions, simply reply to this email or contact <a href="mailto:{$safeEmail}" style="color:#0f766e;text-decoration:none;font-weight:600;">{$safeEmail}</a>.
              </p>
              <div style="color:#334155;font-size:14px;line-height:1.55;">
                Best regards,<br>
                <strong style="color:#0f172a;">{$safeTitle} Support Team</strong>
              </div>
            </td>
          </tr>
          <tr>
            <td style="padding:16px 28px;background:#0f172a;color:#94a3b8;font-size:12px;line-height:1.5;">
              Automated notification from <a href="https://trustedfundsltd.com" style="color:#f0b429;text-decoration:none;font-weight:600;">trustedfundsltd.com</a> &middot; <a href="mailto:{$safeEmail}" style="color:#cbd5e1;text-decoration:none;">{$safeEmail}</a>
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
            $plainText .= "\nIf you have any questions, simply reply to this email or contact {$replyTo}.\n\nBest regards,\nTrustedFundsLtd Support Team\n\n--\nAutomated account notification from https://trustedfundsltd.com";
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
            'headers' => [
                'X-Entity-Ref-ID' => bin2hex(random_bytes(12)),
            ],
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
