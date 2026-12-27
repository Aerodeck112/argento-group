<?php

namespace App\Services\Updates;

use RuntimeException;

/** Another installation holds the update lock. */
class UpdateBusy extends RuntimeException {}
