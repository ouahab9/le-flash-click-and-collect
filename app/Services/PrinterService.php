<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Str;
use RuntimeException;

class PrinterService
{
    private string $host = '127.0.0.1';
    private int $port = 9100;

    public function printOrder(Order $order): void
    {
        $printer = stream_socket_client(
            "tcp://{$this->host}:{$this->port}",
            $errno,
            $errstr,
            3
        );

        if (!$printer) {
            throw new RuntimeException(
                "Imprimante indisponible : $errstr ($errno)"
            );
        }

        try {
            $order->loadMissing('items');

            $ticket = "\x1B\x40";

            // En-tête
            $ticket .= "\x1B\x61\x01";
            $ticket .= "\x1B\x45\x01";
            $ticket .= "TABAC LE FLASH\n";
            $ticket .= "\x1B\x45\x00";
            $ticket .= "TICKET DE COMMANDE\n";
            $ticket .= str_repeat("-", 48) . "\n";

            // Informations client
            $ticket .= "\x1B\x61\x00";
            $ticket .= "Commande : " . $order->order_number . "\n";
            $ticket .= "Client : " . $this->clean($order->customer_name) . "\n";
            $ticket .= "Telephone : " . $order->customer_phone . "\n";
            $ticket .= "Date : " .
                \Carbon\Carbon::parse($order->pickup_date)->format('d/m/Y') . "\n";
            $ticket .= "Retrait : " . substr($order->pickup_time, 0, 5) . "\n";

            $ticket .= str_repeat("-", 48) . "\n";
            $ticket .= "ARTICLES\n";

            // Produits commandés
            foreach ($order->items as $item) {
                $name = $this->clean($item->product_name);

                $quantity = (int) $item->quantity;

                $price = number_format(
                    (float) $item->total_price,
                    2,
                    ',',
                    ' '
                ) . " EUR";

                $label = $quantity . " x " . $name;

                $ticket .= $label . "\n";
                $ticket .= str_pad('', 48 - strlen($price), ' ')
                    . $price . "\n";
            }

            $ticket .= str_repeat("-", 48) . "\n";

            // Total
            $total = number_format(
                (float) $order->total,
                2,
                ',',
                ' '
            ) . " EUR";

            $ticket .= "\x1B\x45\x01";
            $ticket .= "TOTAL : " . $total . "\n";
            $ticket .= "\x1B\x45\x00";

            // Paiement au magasin
            $ticket .= "\n";
            $ticket .= "\x1B\x61\x01";
            $ticket .= "A PAYER AU RETRAIT\n";
            $ticket .= "COMMANDE EN ATTENTE\n";
            $ticket .= "\n\n\n";

            // Découpe
            $ticket .= "\x1D\x56\x00";

            $length = strlen($ticket);
            $offset = 0;

            while ($offset < $length) {
                $written = fwrite(
                    $printer,
                    substr($ticket, $offset)
                );

                if ($written === false || $written === 0) {
                    throw new RuntimeException(
                        "Erreur pendant l'envoi du ticket."
                    );
                }

                $offset += $written;
            }

        } finally {
            fclose($printer);
        }
    }

    private function clean(string $value): string
    {
        return Str::ascii($value);
    }
}
