<?php

namespace App\Modules\System\Services;

use App\Modules\System\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Exception;

class FileService
{
    /**
     * Upload a file and attach it to a model.
     *
     * @param UploadedFile $file The file to upload
     * @param Model $model The model to attach the file to
     * @param string $collection The collection name (e.g., 'avatar', 'documents')
     * @param string $disk The storage disk to use (default: 'public')
     * @param bool $optimizeImage Whether to resize and convert images to WebP
     * @return Media
     * @throws Exception
     */
    public function upload(UploadedFile $file, Model $model, string $collection = 'default', string $disk = 'public', bool $optimizeImage = true): Media
    {
        $filename = $this->generateFileName($file, $optimizeImage && str_starts_with($file->getMimeType(), 'image/'));
        $path = $this->generatePath($model, $collection);
        $mimeType = $file->getMimeType();
        $uploadFile = $file; // default to original

        // Image Optimization
        if ($optimizeImage && str_starts_with($mimeType, 'image/')) {
            try {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($file);

                // Resize if too large (HD max)
                if ($image->width() > 1920) {
                    $image->scale(width: 1920);
                }

                // Encode to WebP
                $encoded = $image->toWebp(quality: 80);

                // Save optimized file to temp location
                $tempPath = sys_get_temp_dir() . '/' . $filename;
                file_put_contents($tempPath, $encoded->toString());

                // Update variables to use the optimized file
                $uploadFile = new UploadedFile($tempPath, $filename, 'image/webp', null, true);
                $mimeType = 'image/webp';
            } catch (Exception $e) {
                \Illuminate\Support\Facades\Log::warning("FileService: Image optimization failed. Uploading original. Error: " . $e->getMessage());
            }
        }

        if (!$file->isValid()) {
            throw new Exception("Invalid file upload: " . $file->getErrorMessage());
        }

        // Robust Upload Logic (handles Windows/Laragon temp path issues)
        try {
            $storagePath = $uploadFile->storeAs($path, $filename, ['disk' => $disk]);
        } catch (\ValueError $e) {
            // Fallback: Manually write content if storeAs fails on temp path
            if (file_exists($uploadFile->getPathname())) {
                // Use put with file content
                $storagePath = Storage::disk($disk)->put($path . '/' . $filename, file_get_contents($uploadFile->getPathname()));
                if ($storagePath) {
                    $storagePath = $path . '/' . $filename;
                } else {
                    $storagePath = false;
                }
            } else {
                throw new Exception("File upload failed: Temp file not found.");
            }
        }

        if (!$storagePath) {
            throw new Exception("File upload failed.");
        }

        // Create the Media record
        $media = new Media();
        $media->model_type = get_class($model);
        $media->model_id = $model->id;
        $media->uuid = Str::uuid();
        $media->collection_name = $collection;
        $media->name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $media->file_name = $filename;
        $media->mime_type = $mimeType;
        $media->disk = $disk;
        $media->size = $uploadFile->getSize();
        $media->manipulations = [];
        $media->custom_properties = [];
        $media->generated_conversions = [];
        $media->responsive_images = [];
        $media->save();

        return $media;
    }

    /**
     * Delete a media file.
     *
     * @param Media $media
     * @return bool
     */
    public function delete(Media $media): bool
    {
        // Delete from storage
        Storage::disk($media->disk)->delete($this->getStoragePath($media));

        // Delete record
        return $media->delete();
    }

    /**
     * Get the public URL of the media.
     *
     * @param Media $media
     * @return string
     */
    public function getUrl(Media $media): string
    {
        return Storage::disk($media->disk)->url($this->getStoragePath($media));
    }

    /**
     * Get a temporary URL for private files (S3 only)
     * For local, this might need a custom route controller.
     * 
     * @param Media $media
     * @param \DateTimeInterface $expiration
     * @return string
     */
    public function getTemporaryUrl(Media $media, $expiration): string
    {
        if ($media->disk === 'local') {
            // Local disk doesn't natively support temp URLs. 
            // We can return a route to a controller that checks checks signature/auth.
            // For now, return empty or throw to notify usage of 'download' instead.
            return '';
        }
        return Storage::disk($media->disk)->temporaryUrl($this->getStoragePath($media), $expiration);
    }

    /**
     * Download the file.
     * 
     * @param Media $media
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function download(Media $media)
    {
        return Storage::disk($media->disk)->download($this->getStoragePath($media), $media->name);
    }

    /**
     * Generate a unique file name.
     */
    private function generateFileName(UploadedFile $file, bool $isWebp = false): string
    {
        $extension = $isWebp ? 'webp' : $file->getClientOriginalExtension();
        return Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $extension;
    }

    /**
     * Generate the storage path.
     */
    private function generatePath(Model $model, string $collection): string
    {
        // e.g., uploads/users/1/avatar
        $modelName = Str::plural(Str::slug(class_basename($model)));
        return "uploads/{$modelName}/{$model->id}/{$collection}";
    }

    /**
     * Get the full storage path for a media item.
     */
    private function getStoragePath(Media $media): string
    {
        // Reconstruct path: uploads/{model}/{id}/{collection}/{filename}
        $modelName = Str::plural(Str::slug(class_basename($media->model_type)));
        return "uploads/{$modelName}/{$media->model_id}/{$media->collection_name}/{$media->file_name}";
    }
}
