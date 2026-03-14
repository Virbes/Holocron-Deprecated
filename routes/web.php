<?php

use Illuminate\Support\Facades\Route;

require app_path('Domains/Admin/web.php');
require app_path('Domains/Admin/DevTools/web.php');

require app_path('Domains/Participant/Home/web.php');
require app_path('Domains/Participant/Events/web.php');
require app_path('Domains/Participant/Results/web.php');

require app_path('Domains/Public/Home/web.php');
require app_path('Domains/Public/Events/web.php');
require app_path('Domains/Public/Results/web.php');
require app_path('Domains/Public/Auth/web.php');

