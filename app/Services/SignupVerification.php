<?php

namespace App\Services;

use App\Mail\SignupCodeMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Contracts\Session\Session;

/**
 * Keeps a sign-up "waiting for the code" until the code is typed in.
 *
 *  - The code is 6 random digits, valid for 15 minutes.
 *  - Only a HASH of the code is kept (like passwords), never the code itself.
 *  - The new user's password is also kept only as a hash.
 *  - 5 wrong codes -> the sign-up is cancelled and must be started again.
 *  - A new code can be sent after 60 seconds; the old code then stops working.
 *
 * Everything is kept in the owner's session; nothing is saved in the users table
 * until the right code is entered.
 */
class SignupVerification
{
    public const CODE_MINUTES = 15;
    public const MAX_WRONG = 5;
    public const RESEND_SECONDS = 60;

    private const KEY = 'pending_signup';

    public function __construct(private Session $session, private Sms $sms) {}

    /** Start: remember the details and send the first code. */
    public function start(array $user, string $channel): void
    {
        $this->session->put(self::KEY, [
            'user' => [
                'name' => $user['name'],
                'email' => $user['email'],
                'phone' => $user['phone'],
                'role' => $user['role'],
                'password_hash' => Hash::make($user['password']),
            ],
            'channel' => $channel,        // 'email' or 'sms'
        ]);

        $this->sendNewCode();
    }

    public function pending(): ?array
    {
        return $this->session->get(self::KEY);
    }

    public function cancel(): void
    {
        $this->session->forget(self::KEY);
    }

    /** Seconds left before "send again" is allowed (0 = allowed now). */
    public function resendWait(): int
    {
        $sentAt = $this->pending()['sent_at'] ?? 0;

        return max(0, self::RESEND_SECONDS - (now()->getTimestamp() - $sentAt));
    }

    /** Make a new code, send it, and forget the old one. */
    public function sendNewCode(): void
    {
        $pending = $this->pending();
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $pending['code_hash'] = Hash::make($code);
        $pending['expires_at'] = now()->addMinutes(self::CODE_MINUTES)->getTimestamp();
        $pending['sent_at'] = now()->getTimestamp();
        $pending['wrong'] = 0;
        $this->session->put(self::KEY, $pending);

        $user = $pending['user'];
        if ($pending['channel'] === 'sms') {
            $this->sms->send($user['phone'], "Your Ishtirak code is {$code}. It works for ".self::CODE_MINUTES.' minutes.');
        } else {
            Mail::to($user['email'])->send(new SignupCodeMail($user['name'], $code, self::CODE_MINUTES));
        }
    }

    /**
     * Check a typed code.
     * Returns 'ok', 'wrong', 'expired' or 'too_many' (the last two cancel the sign-up).
     */
    public function check(string $code): string
    {
        $pending = $this->pending();

        if (now()->getTimestamp() > $pending['expires_at']) {
            return 'expired';
        }

        if (! Hash::check($code, $pending['code_hash'])) {
            $pending['wrong']++;
            if ($pending['wrong'] >= self::MAX_WRONG) {
                $this->cancel();

                return 'too_many';
            }
            $this->session->put(self::KEY, $pending);

            return 'wrong';
        }

        return 'ok';
    }

    public function wrongLeft(): int
    {
        return self::MAX_WRONG - ($this->pending()['wrong'] ?? 0);
    }

    /** "k***@gmail.com" / "+961 •••• 650" — where the code was sent, without showing all of it. */
    public function maskedDestination(): string
    {
        $pending = $this->pending();
        $user = $pending['user'];

        if ($pending['channel'] === 'sms') {
            return substr($user['phone'], 0, 4).' •••• '.substr($user['phone'], -3);
        }

        [$local, $domain] = explode('@', $user['email'], 2);

        return mb_substr($local, 0, 1).str_repeat('•', max(2, mb_strlen($local) - 1)).'@'.$domain;
    }
}
