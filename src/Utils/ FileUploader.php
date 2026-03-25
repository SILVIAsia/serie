<?php

namespace App\Utils;
use App\Repository\SerieRepository;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class FileUploader
{

    public function  __construct(private SerieRepository $serieRepository)
    {

    }

    public function upload(uploadedFile $file, string $directory, string $name)
    {
        $newFileName = ($name ? $name . '-' : '').uniqid().'.'. $file->guessExtension();
        $file->move($directory, $newFileName);
        return $newFileName;

    }

    public function deleteFile(string $filename, string $directory )
    {
        return unlink($directory . DIRECTORY_SEPARATOR . $filename);
    }

    public function update(string $oldFileName, string $directory, UploadedFile $file, string $newName = '')
    {
        $this->delete($oldFileName, $directory);
        $this->update($file, $directory, $newName);
    }


}
