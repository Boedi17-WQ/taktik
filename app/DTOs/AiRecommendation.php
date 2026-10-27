<?php

namespace App\DTOs;

class AiRecommendation
{
    public string $id;
    public string $title;
    public string $category;
    public string $priority; // 'Tinggi', 'Sedang', 'Rendah'
    public string $problem_or_opportunity;
    public string $data_evidence;
    public string $suggested_action;
    public string $risk_or_limitation_note;

    public function __construct(array $data)
    {
        $this->id = $data['id'] ?? uniqid('rec_');
        $this->title = $data['title'] ?? 'Rekomendasi Bisnis';
        $this->category = $data['category'] ?? 'Umum';
        
        // Normalize priority to Indonesian terms
        $rawPriority = $data['priority'] ?? 'Sedang';
        $this->priority = match (strtolower(trim($rawPriority))) {
            'high', 'tinggi' => 'Tinggi',
            'medium', 'sedang' => 'Sedang',
            'low', 'rendah' => 'Rendah',
            default => 'Sedang',
        };

        $this->problem_or_opportunity = $data['problem_or_opportunity'] ?? '';
        $this->data_evidence = $data['data_evidence'] ?? '';
        $this->suggested_action = $data['suggested_action'] ?? '';
        $this->risk_or_limitation_note = $data['risk_or_limitation_note'] ?? '';
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'category' => $this->category,
            'priority' => $this->priority,
            'problem_or_opportunity' => $this->problem_or_opportunity,
            'data_evidence' => $this->data_evidence,
            'suggested_action' => $this->suggested_action,
            'risk_or_limitation_note' => $this->risk_or_limitation_note,
        ];
    }
}
