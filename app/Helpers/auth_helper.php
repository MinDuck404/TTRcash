<?php
if (!function_exists('isAdmin')) {
    function isAdmin($roleId)
    {
        return $roleId === 1; // role_id 1 la admin
    }
}