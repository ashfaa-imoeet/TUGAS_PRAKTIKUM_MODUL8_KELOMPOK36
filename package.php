<?php
declare(strict_types=1);

final class Package
{
    public string $id;
    public string $name;
    public string $subtitle;
    public string $quota;
    public string $validity;
    public int $price;
    public string $tag;
    public string $tone;

    public function __construct(
        string $id,
        string $name,
        string $subtitle,
        string $quota,
        string $validity,
        int $price,
        string $tag,
        string $tone
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->subtitle = $subtitle;
        $this->quota = $quota;
        $this->validity = $validity;
        $this->price = $price;
        $this->tag = $tag;
        $this->tone = $tone;
    }
}
