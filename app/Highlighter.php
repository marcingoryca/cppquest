<?php

declare(strict_types=1);

namespace App;

/**
 * Lekki, zależnościowo zerowy podświetlacz składni C++ używany w treściach
 * lekcji. Edytor korzysta z CodeMirror, a bloki teoretyczne są renderowane po
 * stronie serwera — dlatego potrzebujemy własnego, prostego tokenizera.
 */
final class Highlighter
{
    private const KEYWORDS = [
        'alignas', 'alignof', 'asm', 'auto', 'bool', 'break', 'case', 'catch',
        'char', 'char16_t', 'char32_t', 'class', 'const', 'constexpr', 'const_cast',
        'continue', 'decltype', 'default', 'delete', 'do', 'double', 'dynamic_cast',
        'else', 'enum', 'explicit', 'export', 'extern', 'false', 'final', 'float',
        'for', 'friend', 'goto', 'if', 'inline', 'int', 'long', 'mutable',
        'namespace', 'new', 'noexcept', 'nullptr', 'operator', 'override', 'private',
        'protected', 'public', 'register', 'reinterpret_cast', 'return', 'short',
        'signed', 'sizeof', 'static', 'static_assert', 'static_cast', 'struct',
        'switch', 'template', 'this', 'thread_local', 'throw', 'true', 'try',
        'typedef', 'typeid', 'typename', 'union', 'unsigned', 'using', 'virtual',
        'void', 'volatile', 'wchar_t', 'while',
        'and', 'or', 'not', 'xor', 'and_eq', 'or_eq', 'not_eq', 'xor_eq', 'bitand', 'bitor', 'compl',
    ];

    private const TYPES = [
        'string', 'wstring', 'vector', 'map', 'set', 'unordered_map', 'unordered_set',
        'pair', 'tuple', 'array', 'deque', 'list', 'stack', 'queue', 'priority_queue',
        'shared_ptr', 'unique_ptr', 'weak_ptr', 'make_shared', 'make_unique',
        'function', 'thread', 'mutex', 'recursive_mutex', 'lock_guard', 'unique_lock',
        'condition_variable', 'future', 'promise', 'async', 'atomic', 'chrono',
        'ifstream', 'ofstream', 'fstream', 'stringstream', 'istringstream', 'ostringstream',
        'ostream', 'istream', 'iostream', 'exception', 'runtime_error', 'logic_error',
        'invalid_argument', 'out_of_range', 'size_t', 'ptrdiff_t', 'int8_t', 'int16_t',
        'int32_t', 'int64_t', 'uint8_t', 'uint16_t', 'uint32_t', 'uint64_t',
        'initializer_list', 'optional', 'variant', 'string_view', 'span', 'expected',
        'ranges', 'views', 'format', 'jthread', 'stop_token', 'source_location',
        'cout', 'cin', 'cerr', 'clog', 'endl', 'std', 'sort', 'find', 'begin', 'end',
        'push_back', 'emplace_back', 'size', 'empty', 'at', 'insert', 'erase', 'clear',
        'getline', 'to_string', 'stoi', 'stod', 'for_each', 'transform', 'accumulate',
    ];

    public static function cpp(string $code): string
    {
        $code = str_replace(["\r\n", "\r"], "\n", $code);
        $length = strlen($code);
        $offset = 0;
        $out = '';

        $pattern = '~'
            . '(?:[ \t]*\#[^\n]*)'
            . '|(?://[^\n]*|/\*.*?\*/)'
            . '|(?:"(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\')'
            . '|(?:0[xX][0-9a-fA-F]+[uUlL]*|\d+(?:\.\d+)?(?:[eE][+-]?\d+)?[fFlLuU]*)'
            . '|(?:[A-Za-z_]\w*)'
            . '~s';

        while ($offset < $length && preg_match($pattern, $code, $match, PREG_OFFSET_CAPTURE, $offset) === 1) {
            $token = $match[0][0];
            $start = (int) $match[0][1];

            if ($start > $offset) {
                $out .= self::escape(substr($code, $offset, $start - $offset));
            }

            $out .= self::token($token);
            $offset = $start + strlen($token);
        }

        if ($offset < $length) {
            $out .= self::escape(substr($code, $offset));
        }

        return $out;
    }

    /**
     * Zachowane dla zgodności z prostymi szablonami treści.
     */
    public static function php(string $code): string
    {
        return self::cpp($code);
    }

    private static function token(string $token): string
    {
        $trimmed = ltrim($token);

        if (str_starts_with($trimmed, '#')) {
            return '<span class="tok-attr">' . self::escape($token) . '</span>';
        }

        if (str_starts_with($token, '//') || str_starts_with($token, '/*')) {
            return '<span class="tok-comment">' . self::escape($token) . '</span>';
        }

        $first = $token[0] ?? '';
        if ($first === '"' || $first === "'") {
            return '<span class="tok-str">' . self::escape($token) . '</span>';
        }

        if (ctype_digit($first)) {
            return '<span class="tok-num">' . self::escape($token) . '</span>';
        }

        $lower = strtolower($token);
        if (in_array($lower, self::KEYWORDS, true)) {
            return '<span class="tok-kw">' . self::escape($token) . '</span>';
        }

        if (in_array($lower, self::TYPES, true)) {
            return '<span class="tok-type">' . self::escape($token) . '</span>';
        }

        return self::escape($token);
    }

    private static function escape(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
