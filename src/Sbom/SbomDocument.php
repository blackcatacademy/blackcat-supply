<?php
declare(strict_types=1);

namespace BlackCat\Supply\Sbom;

final class SbomDocument
{
    /**
     * @param array<int,array<string,string>> $components
     */
    public function __construct(
        public readonly string $name,
        public readonly string $version,
        public readonly array $components
    ) {}

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'version' => $this->version,
            'generated_at' => gmdate('c'),
            'components' => $this->components,
        ];
    }
}
