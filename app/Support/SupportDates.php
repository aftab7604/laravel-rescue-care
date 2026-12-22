<?php
namespace App\Support;
class SupportDates {
 // End of security support (public release schedules; verify before client reports)
 public static array $php=['7.4'=>'2022-11-28','8.0'=>'2023-11-26','8.1'=>'2025-12-31','8.2'=>'2026-12-31','8.3'=>'2027-12-31','8.4'=>'2028-12-31'];
 public static array $laravel=['8'=>'2023-01-24','9'=>'2024-02-06','10'=>'2025-02-04','11'=>'2026-03-12','12'=>'2027-02-24'];
 public static function phpEnd(?string $v): ?string { return $v?self::$php[substr($v,0,3)]??null:null; }
 public static function laravelEnd(?string $v): ?string { return $v?self::$laravel[explode('.',$v)[0]]??null:null; }
}
