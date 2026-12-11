<?php

namespace Comly\ImageConverter\Environment;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Пользователь, от которого работает PHP. Расширение posix есть не везде
 * (BitrixVM его отключает), поэтому без него UID берётся из /proc, а имя — из /etc/passwd.
 */
final class ProcessUser
{
    public static function uid(): int
    {
        if (function_exists('posix_geteuid')) {
            return posix_geteuid();
        }

        $status = @file_get_contents('/proc/self/status');
        $uid = is_string($status) ? self::uidFromProcStatus($status) : null;

        // getmyuid() — владелец файла скрипта, а не процесса; только крайний случай.
        return $uid ?? (int) getmyuid();
    }

    /**
     * @return string|null null, если у UID нет имени (например, в docker)
     */
    public static function name(int $uid): ?string
    {
        if (function_exists('posix_getpwuid')) {
            $user = posix_getpwuid($uid);

            return is_array($user) && !empty($user['name']) ? $user['name'] : null;
        }

        $passwd = @file_get_contents('/etc/passwd');

        return is_string($passwd) ? self::nameFromPasswd($passwd, $uid) : null;
    }

    /**
     * Эффективный UID из строки «Uid: real effective saved fs».
     */
    public static function uidFromProcStatus(string $status): ?int
    {
        return preg_match('/^Uid:\s+\d+\s+(\d+)/m', $status, $matches) ? (int) $matches[1] : null;
    }

    public static function nameFromPasswd(string $passwd, int $uid): ?string
    {
        foreach (preg_split('/\R/', $passwd) as $line) {
            $fields = explode(':', $line);

            if (count($fields) >= 3 && $fields[0] !== '' && $fields[0][0] !== '#' && $fields[2] === (string) $uid) {
                return $fields[0];
            }
        }

        return null;
    }
}
