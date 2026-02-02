<?php

namespace App;

enum CourseEnum : string {
    case Online = 'online';
    case Onsite = 'onsite';
    case Hybrid = 'hybrid';
}
