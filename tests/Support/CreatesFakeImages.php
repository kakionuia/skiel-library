<?php

namespace Tests\Support;

use Illuminate\Http\UploadedFile;
use LogicException;

trait CreatesFakeImages
{
    protected function fakePng(string $name): UploadedFile
    {
        $image = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC',
            true
        );
        if ($image === false) {
            throw new LogicException('Could not decode the fake image fixture.');
        }

        return UploadedFile::fake()->createWithContent($name, $image);
    }
}
