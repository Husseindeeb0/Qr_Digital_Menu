<?php

class ImageUploader
{
  // Allowed image types
  private static array $allowedTypes = [
    'image/jpeg',
    'image/jpg',
    'image/png',
    'image/webp',
  ];

  private static int $maxSize = 5 * 1024 * 1024;
  private static string $uploadDir = __DIR__ . '/../../public/uploads/';
  private static string $webPath = '/uploads/';

  public static function handle(
    string $inputName,
    string $subfolder,
    ?string $existing = null,
    ?string &$error = null
  ): string|null {

    // If no selected file keep the existing one
    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] === UPLOAD_ERR_NO_FILE) {
      return $existing;
    }

    $file = $_FILES[$inputName];
    // If image uploading fail
    if ($file['error'] !== UPLOAD_ERR_OK) {
      $error = 'File upload failed. Please try again.';
      return null;
    }

    // Validate image type
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!in_array($mime, self::$allowedTypes, true)) {
      $error = 'Only JPEG, PNG, and WebP images are allowed.';
      return null;
    }

    // Validate image size
    if ($file['size'] > self::$maxSize) {
      $error = 'Image must be smaller than 5MB.';
      return null;
    }

    $destDir = self::$uploadDir . trim($subfolder, '/') . '/';
    if (!is_dir($destDir)) {
      mkdir($destDir, 0755, true);
    }

    $extension = match($mime) {
      'image/jpeg', 'image/jpg' => 'jpg',
      'image/png'               => 'png',
      'image/webp'              => 'webp',
      default                   => 'jpg',
    };

    $originalName = pathinfo($file['name'], PATHINFO_FILENAME);
    $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '', str_replace(' ', '_', strtolower($originalName)));
    $safeName = $safeName ?: $subfolder;
    $filename = $safeName . '_' . time() . '.' . $extension;
    $destPath = $destDir . $filename;

    // Move the uploaded file from temp to destination
    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
      $error = 'Could not save the uploaded image. Check folder permissions.';
      return null;
    }

    // Delete the old image if there was one
    if ($existing) {
      $oldPath = __DIR__ . '/../../public' . $existing;
      if (is_file($oldPath)) {
        unlink($oldPath);
      }
    }

    return self::$webPath . trim($subfolder, '/') . '/' . $filename;
  }
}
