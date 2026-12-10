<?php

Auth::logout();

header('Location: /login');
exit;