<?php

class Flash
{
    public static function set(string $type, string $message): void
    {
        Session::set('flash', ['type' => $type, 'message' => $message]);
    }

    public static function pull(): ?array
    {
        $flash = Session::get('flash');
        Session::remove('flash');
        return is_array($flash) ? $flash : null;
    }
}
