<?php

namespace App\Services;

use App\Jobs\AddWatermarkJob;
use App\Models\Setting;
use App\Services\HelperService;
use Exception;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Spatie\ImageOptimizer\OptimizerChainFactory;

class FileService
{
    /**
     * @param $requestFile
     * @param string $folder
     * @param bool $addWaterMark
     * @return string|false
     */
    public static function compressAndUpload($requestFile, string $folder, bool $addWaterMark = false)
    {
        $filenameWithoutExt = pathinfo($requestFile->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = strtolower($requestFile->getClientOriginalExtension());
        $fileName = time() . '-' . Str::slug($filenameWithoutExt) . '.' . $extension;
        $disk = 'public';
        $path = $folder . '/' . $fileName;

        try {
            if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
                // Compress and save image
                $image = Image::make($requestFile)->encode($extension, 80);
                Storage::disk($disk)->put($path, (string) $image);

                // Get absolute path safely
                $absolutePath = self::getAbsolutePath($disk, $path);
                if (! $absolutePath) {
                    // Log::warning('Cannot get absolute path for image', ['disk' => $disk, 'path' => $path]);
                    return $path;
                }

                // Optimize image
                OptimizerChainFactory::create()->optimize($absolutePath);

                // Queue watermark if enabled
                if ($addWaterMark && HelperService::getWatermarkConfigStatus()) {
                    AddWatermarkJob::dispatch($absolutePath, $extension);
                } elseif ($addWaterMark) {
                    // Log::info('Watermark skipped: watermark is disabled');
                }

                return $path;
            }

            // Non-image files
            $requestFile->storeAs($folder, $fileName, $disk);
            return $path;
        } catch (Exception $e) {
            Log::error('FileService::compressAndUpload error: ' . $e->getMessage(), ['file' => $path]);
            return false;
        }
    }

    /**
     * Get absolute path for a file stored on a disk
     *
     * @param string $disk
     * @param string $path
     * @return string|null
     */
    private static function getAbsolutePath(string $disk, string $path): ?string
    {
        try {
            $storagePath = Storage::disk($disk)->path($path);
            if (file_exists($storagePath)) {
                return $storagePath;
            }
        } catch (Exception $e) {
            Log::error('FileService::getAbsolutePath error: ' . $e->getMessage(), ['disk' => $disk, 'path' => $path]);
        }

        return null;
    }



    /**
     * @param $requestFile
     * @param $folder
     * @return string
     */
    public static function upload($requestFile, $folder)
    {
        $file_name = uniqid('', true) . time() . '.' . $requestFile->getClientOriginalExtension();
        Storage::disk('public')->putFileAs($folder, $requestFile, $file_name);
        return $folder . '/' . $file_name;
    }

    /**
     * @param $requestFile
     * @param $folder
     * @param $deleteRawOriginalImage
     * @return string
     */
    public static function replace($requestFile, $folder, $deleteRawOriginalImage)
    {
        self::delete($deleteRawOriginalImage);
        return self::upload($requestFile, $folder);
    }

    /**
     * @param $requestFile
     * @param $folder
     * @param $deleteRawOriginalImage
     * @return string
     */
    public static function compressAndReplace($requestFile, $folder, $deleteRawOriginalImage, bool $addWaterMark = false)
    {
        if (!empty($deleteRawOriginalImage)) {
            self::delete($deleteRawOriginalImage);
        }
        return self::compressAndUpload($requestFile, $folder, $addWaterMark);
    }


    /**
     * @param $requestFile
     * @param $code
     * @return string
     */
    public static function uploadLanguageFile($requestFile, $code)
    {
        $filename = $code . '.' . $requestFile->getClientOriginalExtension();
        if (file_exists(base_path('resources/lang/') . $filename)) {
            File::delete(base_path('resources/lang/') . $filename);
        }
        $requestFile->move(base_path('resources/lang/'), $filename);
        return $filename;
    }

    /**
     * @param $file
     * @return bool
     */
    public static function deleteLanguageFile($file)
    {
        if (file_exists(base_path('resources/lang/') . $file)) {
            return File::delete(base_path('resources/lang/') . $file);
        }
        return true;
    }


    /**
     * @param $image = rawOriginalPath
     * @return bool
     */
    public static function delete($image)
    {

        if (!empty($image) && Storage::disk('public')->exists($image)) {
            return Storage::disk('public')->delete($image);
        }

        //Image does not exist in server so feel free to upload new image
        return true;
    }

    /**
     * @throws Exception
     */
    public static function compressAndUploadWithWatermark($requestFile, $folder)
    {
        $file_name = uniqid('', true) . time() . '.' . $requestFile->getClientOriginalExtension();

        try {
            if (in_array($requestFile->getClientOriginalExtension(), ['jpg', 'jpeg', 'png'])) {
                $watermarkPath = Setting::where('name', 'watermark_image')->value('value');

                $fullWatermarkPath = storage_path('app/public/' . $watermarkPath);
                $watermark = null;

                $imagePath = $requestFile->getPathname();
                if (!file_exists($imagePath) || !is_readable($imagePath)) {
                    throw new RuntimeException("Uploaded image file is not readable at path: " . $imagePath);
                }
                $image = Image::make($imagePath)->encode(null, 60);
                $imageWidth = $image->width();
                $imageHeight = $image->height();

                if (!empty($watermarkPath) && file_exists($fullWatermarkPath)) {
                    $watermark = Image::make($fullWatermarkPath)
                        ->resize($imageWidth, $imageHeight, function ($constraint) {
                            $constraint->aspectRatio(); // Preserve aspect ratio
                        })
                        ->opacity(10);
                }

                if ($watermark) {
                    $image->insert($watermark, 'center');
                }

                Storage::disk('public')->put($folder . '/' . $file_name, (string)$image->encode());
            } else {
                // Else assign file as it is
                $file = $requestFile;
                $file->storeAs($folder, $file_name, 'public');
            }
            return $folder . '/' . $file_name;
        } catch (Exception $e) {
            throw new RuntimeException($e);
            //            $file = $requestFile;
            //            return  $file->storeAs($folder, $file_name, 'public');
        }
    }
    public static function compressAndReplaceWithWatermark($requestFile, $folder, $deleteRawOriginalImage = null)
    {

        if (!empty($deleteRawOriginalImage)) {
            self::delete($deleteRawOriginalImage);
        }

        $file_name = uniqid('', true) . time() . '.' . $requestFile->getClientOriginalExtension();

        try {
            if (in_array($requestFile->getClientOriginalExtension(), ['jpg', 'jpeg', 'png'])) {
                $watermarkPath = Setting::where('name', 'watermark_image')->value('value');
                $fullWatermarkPath = storage_path('app/public/' . $watermarkPath);
                $watermark = null;
                $imagePath = $requestFile->getPathname();
                if (!file_exists($imagePath) || !is_readable($imagePath)) {
                    throw new RuntimeException("Uploaded image file is not readable at path: " . $imagePath);
                }
                $image = Image::make($imagePath)->encode(null, 60);
                $imageWidth = $image->width();
                $imageHeight = $image->height();


                if (!empty($watermarkPath) && file_exists($fullWatermarkPath)) {
                    $watermark = Image::make($fullWatermarkPath)
                        ->resize($imageWidth, $imageHeight, function ($constraint) {
                            $constraint->aspectRatio(); // Preserve aspect ratio
                        })
                        ->opacity(10);
                }

                if ($watermark) {
                    $image->insert($watermark, 'center');
                }


                Storage::disk('public')->put($folder . '/' . $file_name, (string)$image->encode());
            } else {

                $file = $requestFile;
                $file->storeAs($folder, $file_name, 'public');
            }

            return $folder . '/' . $file_name;
        } catch (Exception $e) {
            throw new RuntimeException($e);
        }
    }

    public static function renameLanguageFiles(string $oldCode, string $newCode): void
    {
        $langPath = resource_path('lang');

        // Rename JSON file (for frontend)
        if (file_exists($langPath . '/' . $oldCode . '.json')) {
            rename(
                $langPath . '/' . $oldCode . '.json',
                $langPath . '/' . $newCode . '.json'
            );
        }

        // Rename PHP language folder (for backend)
        if (is_dir($langPath . '/' . $oldCode)) {
            rename(
                $langPath . '/' . $oldCode,
                $langPath . '/' . $newCode
            );
        }
    }


    public static function compressAndUploadInspectionWatermark(
        $file,
        string $folder
    ): string {

        /*
         * Inspection evidence can contain large mobile-camera images.
         * Give this upload operation enough room while still resizing
         * before watermarking.
         */
        @ini_set('memory_limit', '512M');
        @set_time_limit(120);

        $extension = strtolower(
            $file->getClientOriginalExtension()
        );

        if (! in_array(
            $extension,
            ['jpg', 'jpeg', 'png'],
            true
        )) {
            throw new \InvalidArgumentException(
                'Inspection evidence must be JPG, JPEG or PNG.'
            );
        }

        $image =
            \Intervention\Image\Facades\Image::make(
                $file->getRealPath()
            );

        /*
         * Correct phone-camera orientation.
         */
        $image->orientate();

        /*
         * Very large camera photos were causing Intervention Image
         * to exceed PHP's execution time. Keep enough resolution
         * for inspection evidence but resize before watermarking.
         */
        if (
            $image->width() > 1920 ||
            $image->height() > 1920
        ) {
            $image->resize(
                1920,
                1920,
                function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                }
            );
        }

        $watermarkPath =
            public_path(
                'images/ca-hubb-watermark-transparent.png'
            );

        if (file_exists($watermarkPath)) {

            $watermark =
                \Intervention\Image\Facades\Image::make(
                    $watermarkPath
                );

            /*
             * Approx 18% of evidence image width.
             */
            $targetWidth = max(
                110,
                min(
                    320,
                    (int) round(
                        $image->width() * 0.18
                    )
                )
            );

            $watermark->resize(
                $targetWidth,
                null,
                function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                }
            );

            /*
             * Slight transparency so inspection detail remains visible.
             */
            $watermark->opacity(72);

            /*
             * User requested watermark in the center.
             */
            $image->insert(
                $watermark,
                'center',
                0,
                0
            );

            $watermark->destroy();
        }

        $filename =
            uniqid('', true)
            .'.'
            .(
                $extension === 'png'
                    ? 'png'
                    : 'jpeg'
            );

        $relativePath =
            trim($folder, '/')
            .'/'
            .$filename;

        if ($extension === 'png') {

            $encoded =
                $image->encode(
                    'png',
                    85
                );

        } else {

            $encoded =
                $image->encode(
                    'jpg',
                    85
                );
        }

        \Illuminate\Support\Facades\Storage::disk('public')
            ->put(
                $relativePath,
                (string) $encoded
            );

        $image->destroy();

        return $relativePath;
    }


}
