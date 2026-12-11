<?php

namespace Pbo\Marketplace;

require_once('./PropertyConstant.php');
require_once('./Payment.php');

use Pbo\Marketplace\Produk;
use Pbo\Marketplace\Payment;

class Jasa {

use Produk; 

    public function payment(){

        return match($tipe) {
            "virtual" => "Virtual Account",
            "qris" => "QRIS",
            default => "hanya bisa pakai va dan qris"
        };

    }
}