<?php

class Flasher
{

    public static function setFlash($pesan, $aksi, $tipe)
    {
        $_SESSION['flash'] = [
            'pesan' => $pesan,
            'aksi' => $aksi,
            'tipe' => $tipe
        ];
    }

    public static function flash()
    {
        if (isset($_SESSION['flash'])) {
            // Ambil data flash dan kembalikan sebagai array
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;  // Kembalikan data flash sebagai array
        }
        return null;  // Tidak ada flash message
    }
    
}
