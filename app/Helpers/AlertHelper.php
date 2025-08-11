<?php

use RealRashid\SweetAlert\Facades\Alert;

if (!function_exists('flashSuccess')) {
    function flashSuccess($message = 'Operation successful', $title = 'Success')
    {
        Alert::success($title, $message);
    }
}

if (!function_exists('flashError')) {
    function flashError($message = 'Something went wrong', $title = 'Error')
    {
        Alert::error($title, $message);
    }
}

if (!function_exists('flashInfo')) {
    function flashInfo($message = 'Heads up!', $title = 'Info')
    {
        Alert::info($title, $message);
    }
}

if (!function_exists('flashWarning')) {
    function flashWarning($message = 'Be careful!', $title = 'Warning')
    {
        Alert::warning($title, $message);
    }
}