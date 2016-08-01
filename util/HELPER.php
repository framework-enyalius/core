<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

function ds($v){
    DebugUtil::show($v);
}

function dd($v){
    DebugUtil::show($v);
    exit();
}