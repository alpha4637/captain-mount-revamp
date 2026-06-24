<?php
require __DIR__.'/../../vendor/autoload.php';
use App\Models\Location;
echo Location::where('type','city')->count();
