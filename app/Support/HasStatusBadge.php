<?php

namespace App\Support;

trait HasStatusBadge
{
    /** Runtime, per-request sets injected from the controller */
    protected array $statusSetsRuntime = [
        'appeal'   => [],
        'positive' => [],
        'negative' => [],
    ];

    /** Inject the three sets at runtime */
    public function withStatusSets(array $sets): self
    {
        $this->statusSetsRuntime = array_replace($this->statusSetsRuntime, [
            'appeal'   => $sets['appeal']   ?? [],
            'positive' => $sets['positive'] ?? [],
            'negative' => $sets['negative'] ?? [],
        ]);
        return $this;
    }

    /** 'appeal' | 'positive' | 'negative' | null */
    public function getStatusGroupAttribute(): ?string
    {
        $code = $this->status_application->code ?? null;
        if (!$code) return null;

        $s = $this->statusSetsRuntime;

        if (in_array($code, $s['appeal'],   true)) return 'appeal';
        if (in_array($code, $s['positive'], true)) return 'positive';
        if (in_array($code, $s['negative'], true)) return 'negative';

        return null;
    }

    /** Badge/button class for the current group */
    public function getStatusBtnClassAttribute(): string
    {
        return match ($this->status_group) {
            'appeal'   => 'btn-warning',
            'positive' => 'btn-success',
            'negative' => 'btn-warning',
            default    => 'btn-secondary',
        };
    }

    /** Icon class for the current group */
    public function getStatusIconAttribute(): ?string
    {
        return match ($this->status_group) {
            'appeal'   => 'fas fa-redo pr-1',
            'positive' => 'fa fa-search pr-1',
            'negative' => 'far fa-edit pr-1',
            default    => null,
        };
    }

    /** Human label (fallback) */
    public function getStatusLabelAttribute(): string
    {
        return $this->status_application->name ?? $this->status_application->name_ms ?? 'TIDAK DIKETAHUI';
    }
}
