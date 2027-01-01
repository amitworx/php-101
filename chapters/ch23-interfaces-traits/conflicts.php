<?php

declare(strict_types=1);

trait SavesToFile
{
    public function save(): string { return 'saved to a file'; }
}

trait SavesToCloud
{
    public function save(): string { return 'saved to the cloud'; }
}

final class Document
{
    use SavesToFile, SavesToCloud {
        SavesToCloud::save insteadof SavesToFile;
        SavesToFile::save as saveLocally;
    }
}

$document = new Document();
echo $document->save(), ', and ', $document->saveLocally(), "\n";
