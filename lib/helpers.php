<?php

function slugify($text){
    $text = preg_replace('/[^a-z0-9]+/i', '-', strtolower(trim($text)));
    $text = trim($text, '-');
    return $text;
}

function e($str){
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function excerpt($text, $length = 150){
    $plain = strip_tags($text);
    if(strlen($plain) > $length){
        return substr($plain, 0, $length) . '...';
    }
    return $plain;
}
