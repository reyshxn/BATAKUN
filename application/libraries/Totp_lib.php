<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pure PHP RFC 6238 TOTP & Base32 Helper (PHP 7.3+, 0 external dependencies)
 */
class Totp_lib
{
    private static $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    public function generate_secret($length = 16)
    {
        $chars = self::$alphabet;
        $secret = '';
        for ($i = 0; $i < $length; $i++) {
            $secret .= $chars[random_int(0, 31)];
        }
        return $secret;
    }

    public function get_otpauth_uri($issuer, $account, $secret)
    {
        $label = rawurlencode($issuer . ':' . $account);
        return 'otpauth://totp/' . $label
            . '?secret=' . rawurlencode($secret)
            . '&issuer=' . rawurlencode($issuer)
            . '&algorithm=SHA1&digits=6&period=30';
    }

    public function verify_code($secret, $code, $discrepancy = 1)
    {
        $code = preg_replace('/\D+/', '', (string) $code);
        if (strlen($code) !== 6) {
            return false;
        }
        $current_slice = (int) floor(time() / 30);
        for ($i = -$discrepancy; $i <= $discrepancy; $i++) {
            $calc = $this->get_code($secret, $current_slice + $i);
            if (hash_equals($calc, $code)) {
                return true;
            }
        }
        return false;
    }

    public function get_code($secret, $time_slice = null)
    {
        if ($time_slice === null) {
            $time_slice = (int) floor(time() / 30);
        }
        $secret_key = $this->base32_decode($secret);
        $time = chr(0) . chr(0) . chr(0) . chr(0) . pack('N*', $time_slice);
        $hm = hash_hmac('sha1', $time, $secret_key, true);
        $offset = ord(substr($hm, -1)) & 0x0F;
        $hashpart = substr($hm, $offset, 4);
        $value = unpack('N', $hashpart);
        $value = $value[1] & 0x7FFFFFFF;
        $modulo = pow(10, 6);
        return str_pad((string) ($value % $modulo), 6, '0', STR_PAD_LEFT);
    }

    private function base32_decode($secret)
    {
        $secret = strtoupper(preg_replace('/[^A-Z2-7]/', '', (string) $secret));
        if ($secret === '') {
            return '';
        }
        $chars = self::$alphabet;
        $buffer = 0;
        $bits_left = 0;
        $result = '';
        $len = strlen($secret);
        for ($i = 0; $i < $len; $i++) {
            $val = strpos($chars, $secret[$i]);
            if ($val === false) continue;
            $buffer = ($buffer << 5) | $val;
            $bits_left += 5;
            if ($bits_left >= 8) {
                $bits_left -= 8;
                $result .= chr(($buffer >> $bits_left) & 0xFF);
            }
        }
        return $result;
    }
}
