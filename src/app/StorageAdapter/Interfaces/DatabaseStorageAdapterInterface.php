<?php

namespace App\StorageAdapter\Interfaces;

interface DatabaseStorageAdapterInterface
{
    public function getAdapter(): \PDO;
}