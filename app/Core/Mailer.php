<?php

declare(strict_types=1);

namespace App\Core;

use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

final class Mailer
{
    public static function send(string $to, string $subject, string $htmlBody, string $toName = ''): bool
    {
        if (!config('mail.enabled')) {
            if (config('app.debug')) {
                error_log("[Mail disabled] To: {$to} | Subject: {$subject}");
            }
            return true;
        }

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = (string) config('mail.smtp_host');
            $mail->SMTPAuth = true;
            $mail->Username = (string) config('mail.smtp_user');
            $mail->Password = (string) config('mail.smtp_pass');
            $mail->SMTPSecure = (string) config('mail.smtp_secure', 'tls');
            $mail->Port = (int) config('mail.smtp_port', 587);
            $mail->CharSet = 'UTF-8';

            $mail->setFrom(
                (string) config('mail.from_email'),
                (string) config('mail.from_name')
            );
            $mail->addAddress($to, $toName);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $htmlBody;
            $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $htmlBody));

            $mail->send();
            return true;
        } catch (MailException $e) {
            error_log('Mail error: ' . $e->getMessage());
            return false;
        }
    }

    public static function bookingConfirmation(array $booking, array $customer, array $service): void
    {
        $ref = booking_ref((int) $booking['id']);
        $subject = "Booking confirmed — {$ref}";
        $body = self::wrap("
            <h2 style=\"color:#0B1F3A;\">You're booked!</h2>
            <p>Hi " . e($customer['name']) . ",</p>
            <p>Thanks for choosing <strong>Voltera Garage</strong>. Here are your details:</p>
            <ul>
                <li><strong>Reference:</strong> {$ref}</li>
                <li><strong>Service:</strong> " . e($service['name']) . "</li>
                <li><strong>Date:</strong> " . e($booking['preferred_date']) . "</li>
                <li><strong>Time slot:</strong> " . e(ucfirst($booking['preferred_slot'])) . "</li>
                <li><strong>Vehicle:</strong> " . e($booking['vehicle_year'] . ' ' . $booking['vehicle_make'] . ' ' . $booking['vehicle_model']) . "</li>
                <li><strong>Address:</strong> " . e($customer['address'] . ', ' . $customer['city'] . ' ' . $customer['zip']) . "</li>
            </ul>
            <p>We'll text/call before we arrive. Questions? Call " . e((string) config('app.phone')) . ".</p>
        ");
        self::send($customer['email'], $subject, $body, $customer['name']);

        $adminBody = self::wrap("
            <h2>New booking {$ref}</h2>
            <p><strong>Customer:</strong> " . e($customer['name']) . " (" . e($customer['email']) . ", " . e($customer['phone']) . ")</p>
            <p><strong>Service:</strong> " . e($service['name']) . "</p>
            <p><strong>When:</strong> " . e($booking['preferred_date']) . " — " . e($booking['preferred_slot']) . "</p>
            <p><strong>Vehicle:</strong> " . e($booking['vehicle_year'] . ' ' . $booking['vehicle_make'] . ' ' . $booking['vehicle_model']) . "</p>
            <p><strong>Address:</strong> " . e($customer['address'] . ', ' . $customer['city'] . ' ' . $customer['zip']) . "</p>
        ");
        self::send((string) config('mail.admin_email'), "New booking {$ref}", $adminBody);
    }

    public static function inquiryAlert(array $inquiry): void
    {
        $body = self::wrap("
            <h2>New contact inquiry</h2>
            <p><strong>Name:</strong> " . e($inquiry['name']) . "</p>
            <p><strong>Email:</strong> " . e($inquiry['email']) . "</p>
            <p><strong>Phone:</strong> " . e($inquiry['phone'] ?? '') . "</p>
            <p><strong>Message:</strong><br>" . nl2br(e($inquiry['message'])) . "</p>
        ");
        self::send(
            (string) config('mail.admin_email'),
            'New inquiry from ' . $inquiry['name'],
            $body
        );
    }

    private static function wrap(string $inner): string
    {
        return '<!DOCTYPE html><html><body style="font-family:Arial,sans-serif;line-height:1.5;color:#333;max-width:600px;margin:0 auto;padding:24px;">'
            . $inner
            . '<hr style="border:none;border-top:1px solid #eee;margin:24px 0;">'
            . '<p style="font-size:12px;color:#888;">Voltera Garage — We come to you. volteragarage.com</p>'
            . '</body></html>';
    }
}
