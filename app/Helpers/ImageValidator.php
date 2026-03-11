<?php

namespace App\Helpers;

class ImageValidator
{
    /**
     * Securely validate an uploaded image by content (magic bytes), not just extension.
     *
     * Checks:
     *   1. File size (max 5MB)
     *   2. Extension whitelist
     *   3. MIME type from file CONTENT (finfo)
     *   4. getimagesize() to confirm it's a real image
     *   5. Magic bytes verification
     */
    public static function validate($file): array
    {
        $result = ['success' => false, 'error' => null];

        if (!$file || !$file->isValid()) {
            $result['error'] = 'No file uploaded or upload error occurred.';
            return $result;
        }

        $tmpPath = $file->getRealPath();
        $originalName = $file->getClientOriginalName();
        $fileSize = $file->getSize();

        // 1. Check file size (max 5MB)
        $maxSize = 5 * 1024 * 1024;
        if ($fileSize > $maxSize) {
            $result['error'] = 'File size exceeds 5MB limit.';
            return $result;
        }

        // 2. Check extension whitelist
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (!in_array($extension, $allowedExtensions)) {
            $result['error'] = 'Invalid file extension. Allowed: ' . implode(', ', $allowedExtensions);
            return $result;
        }

        // 3. Check MIME type from file CONTENT using finfo
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($tmpPath);
        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if (!in_array($mimeType, $allowedMimes)) {
            $result['error'] = 'هذا الملف غير مسموح به! لقد تم اكتشاف محاولة تغيير امتداد الملف الأساسي.';
            return $result;
        }

        // 4. Verify with getimagesize()
        $imageInfo = @getimagesize($tmpPath);
        if ($imageInfo === false) {
            $result['error'] = 'File is not a valid image (getimagesize check failed). This file may be disguised as an image.';
            return $result;
        }

        // 5. Verify magic bytes
        $handle = fopen($tmpPath, 'rb');
        $bytes = fread($handle, 12);
        fclose($handle);

        $validMagic = false;

        // JPEG: FF D8 FF
        if (substr($bytes, 0, 3) === "\xFF\xD8\xFF") {
            $validMagic = true;
        }
        // PNG: 89 50 4E 47
        elseif (substr($bytes, 0, 4) === "\x89\x50\x4E\x47") {
            $validMagic = true;
        }
        // GIF: GIF87a or GIF89a
        elseif (substr($bytes, 0, 3) === "GIF") {
            $validMagic = true;
        }
        // WEBP: RIFF....WEBP
        elseif (substr($bytes, 0, 4) === "RIFF" && substr($bytes, 8, 4) === "WEBP") {
            $validMagic = true;
        }

        if (!$validMagic) {
            $result['error'] = 'هذا الملف غير مسموح به! لقد تم اكتشاف محاولة تغيير امتداد الملف الأساسي.';
            return $result;
        }

        $result['success'] = true;
        return $result;
    }

    /**
     * Store a validated image and return the filename
     */
    public static function store($file): ?string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $newFilename = uniqid('prod_', true) . '.' . $extension;
        $file->move(public_path('uploads'), $newFilename);
        return $newFilename;
    }

    /**
     * Delete a product image
     */
    public static function delete(?string $filename): void
    {
        if ($filename) {
            $path = public_path('uploads/' . $filename);
            if (file_exists($path)) {
                unlink($path);
            }
        }
    }
}
