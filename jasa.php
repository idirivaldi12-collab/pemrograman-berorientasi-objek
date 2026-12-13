<?php

namespace Pbo\Marketplace;

require_once('./property-constant.php');
require_once('./payment.php');

use Pbo\Marketplace\Produk;
use Pbo\Marketplace\payment;

class Jasa {

    use produk;

    public function payment (Payment $payment) {
        return $payment->pay ();
    }
}