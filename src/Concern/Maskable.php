<?php

namespace Irabbi360\LaravelAttributeMask\Concern;

interface Maskable
{
    /**
     * Get the attributes that should be maskable.
     *
     * @return array<int|string, string>
     */
    public function maskables(): array;
}
