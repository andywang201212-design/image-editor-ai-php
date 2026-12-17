<?php

namespace ImageEditorAi;

/**
 * Builds and validates a text-guided image editing request.
 * Offline helper: makes no network calls.
 */
class EditRequest
{
    public const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
    public const MAX_BYTES = 31457280; // 30 MB
    public const ALLOWED_RATIOS = ['original', '1:1', '4:3', '3:4', '16:9', '9:16'];

    private string $instruction;
    private string $keep;
    private string $aspectRatio;

    public function __construct(string $instruction, string $keep = '', string $aspectRatio = 'original')
    {
        $this->instruction = trim($instruction);
        $this->keep = trim($keep);
        $this->aspectRatio = trim($aspectRatio);
        $this->validate();
    }

    public function validate(): void
    {
        if (strlen($this->instruction) < 5) {
            throw new \InvalidArgumentException('Instruction must describe the change in at least 5 characters.');
        }
        if (!in_array($this->aspectRatio, self::ALLOWED_RATIOS, true)) {
            throw new \InvalidArgumentException('Unsupported aspect ratio: ' . $this->aspectRatio);
        }
    }

    public static function checkUpload(string $mimeType, int $bytes): bool
    {
        return in_array(strtolower($mimeType), self::ALLOWED_TYPES, true) && $bytes > 0 && $bytes <= self::MAX_BYTES;
    }

    public function toPrompt(): string
    {
        $parts = [$this->instruction];
        if ($this->keep !== '') {
            $parts[] = 'Keep unchanged: ' . $this->keep . '.';
        }
        if ($this->aspectRatio !== 'original') {
            $parts[] = 'Aspect ratio ' . $this->aspectRatio . '.';
        }
        return implode(' ', $parts);
    }

    public function toArray(): array
    {
        return [
            'instruction' => $this->instruction,
            'keep' => $this->keep,
            'aspect_ratio' => $this->aspectRatio,
            'prompt' => $this->toPrompt(),
        ];
    }
}
