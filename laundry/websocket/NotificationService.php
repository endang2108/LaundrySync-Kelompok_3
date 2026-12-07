<?php

class NotificationService
{
    public static function notify($type)
    {
        $allowedTypes = [
            'layanan_updated',
            'transaksi_updated'
        ];

        if (!in_array($type, $allowedTypes, true)) {
            return false;
        }

        $socket = @stream_socket_client(
            'tcp://127.0.0.1:8086',
            $errno,
            $errstr,
            1
        );

        if (!$socket) {
            error_log(
                "NotificationService: " . $errstr
            );

            return false;
        }

        stream_set_timeout($socket, 1);

        $message = json_encode([
            'type' => $type
        ]) . "\n";

        $written = fwrite($socket, $message);

        fclose($socket);

        return $written === strlen($message);
    }
}