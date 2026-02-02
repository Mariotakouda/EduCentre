<?php

namespace App;

enum PaymentEnum : string {
    case Success = 'success';
    case Failed = 'failed';
}
