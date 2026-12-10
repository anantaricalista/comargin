<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function money_cents($value)
{
    $value = (string) $value;
    $negative = isset($value[0]) && $value[0] === '-';
    if ($negative) {
        $value = substr($value, 1);
    }
    $parts = explode('.', $value, 2);
    $cents = (int) $parts[0] * 100 + (int) str_pad(isset($parts[1]) ? substr($parts[1], 0, 2) : '', 2, '0');
    return $negative ? -$cents : $cents;
}

function rupiah_cents($cents)
{
    $negative = $cents < 0;
    $cents = abs($cents);
    return ($negative ? '-' : '').'Rp '.number_format(intdiv($cents, 100), 0, ',', '.').','.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
}

function rupiah($value)
{
    return rupiah_cents(money_cents($value));
}

function valid_money($value)
{
    return is_string($value) && preg_match('/^(?:0|[1-9][0-9]{0,12})(?:\.[0-9]{1,2})?$/D', $value);
}

function valid_input_money($value, $original = NULL)
{
    return valid_money($value) && (money_cents($value) % 100 === 0
        || ($original !== NULL && valid_money((string) $original) && money_cents($value) === money_cents($original)));
}

function valid_date($value)
{
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value;
}

function tanggal_indonesia($value)
{
    if (!$value) {
        return '-';
    }
    if (!valid_date($value)) {
        log_message('error', 'Tanggal tidak valid untuk ditampilkan: '.$value);
        return $value;
    }
    $months = array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');
    return substr($value, 8, 2).'-'.$months[(int) substr($value, 5, 2) - 1].'-'.substr($value, 0, 4);
}

function waktu_indonesia($value, $timezone = 'UTC')
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $value, new DateTimeZone('UTC'));
    if (!$date || $date->format('Y-m-d H:i:s') !== $value) {
        log_message('error', 'Waktu tidak valid untuk ditampilkan: '.$value);
        return $value;
    }
    $date = $date->setTimezone(new DateTimeZone($timezone));
    return tanggal_indonesia($date->format('Y-m-d')).' '.$date->format('H:i:s').' '.$date->format('T');
}
