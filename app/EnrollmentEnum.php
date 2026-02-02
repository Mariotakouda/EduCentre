<?php

namespace App;

enum EnrollmentEnum : string {
    case Pending = 'pending';
    case Validated = 'validated';
    case Rejected = 'rejected';
}
