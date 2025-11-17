<?php
declare(strict_types=1);

namespace BlackCat\Supply\Sbom;

final class SbomGenerator
{
    public function generateFromComposer(string $path): SbomDocument
    {
        $file = rtrim($path, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'composer.json';
        if (!is_file($file)) {
            throw new \InvalidArgumentException("composer.json not found at {$path}");
        }

        $data = json_decode((string) file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
        $name = (string) ($data['name'] ?? basename($path));
        $version = (string) ($data['version'] ?? '0.0.0');
        $deps = $data['require'] ?? [];

        $components = [];
        foreach ($deps as $package => $constraint) {
            if ($package === 'php') {
                continue;
            }
            $components[] = [
                'name' => $package,
                'version' => (string) $constraint,
                'source' => 'composer',
            ];
        }

        return new SbomDocument($name, $version, $components);
    }
}
