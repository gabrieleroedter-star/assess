<?php

declare(strict_types=1);

namespace App\DTO\Assessment;

final readonly class HoganProfileData
{
    /**
     * @param  array<string, bool>  $reports
     * @param  array<string, mixed>  $cognitive
     * @param  array<string, mixed>  $hpi
     * @param  array<string, mixed>  $hds
     * @param  array<string, mixed>  $mvpi
     * @param  list<string>  $interpretationSignals
     * @param  list<string>  $scaleSignals
     */
    public function __construct(
        public array $reports,
        public array $cognitive,
        public array $hpi,
        public array $hds,
        public array $mvpi,
        public array $interpretationSignals,
        public array $scaleSignals,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'reports' => $this->reports,
            'cognitive' => $this->cognitive,
            'hpi' => $this->hpi,
            'hds' => $this->hds,
            'mvpi' => $this->mvpi,
            'interpretation_signals' => $this->interpretationSignals,
            'scale_signals' => $this->scaleSignals,
        ];
    }
}
