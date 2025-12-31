<?php

if (!function_exists('course_image')) {
    function course_image(?string $path)
    {
        $placeholder = 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80';

        if (!$path) return $placeholder;

        // Old admin images in public/Images
        if (str_starts_with($path, 'Images/')) {
            return asset($path);
        }

        // New uploaded images in storage/app/public/uploads
        if (str_starts_with($path, 'uploads/') || str_starts_with($path, 'public/uploads/')) {
            $path = str_replace('public/', '', $path);
            return asset('storage/' . $path);
        }

        return $placeholder;
    }
}
