<?php

namespace App\DTOs;

class BusinessFinding
{
    public string $id;
    public string $category; // 'Produk', 'Pelanggan', dll
    public string $title;
    public string $summary;
    public string $entity_type;
    public int $entity_id;
    public string $entity_name;
    public string $actual_value;
    public string $threshold;
    public string $reason;
    public string $priority; // 'High', 'Medium', 'Low'
    public string $action;
    public string $period_context;
    
    public function __construct(array $data)
    {
        $this->id = $data['id'] ?? uniqid();
        $this->category = $data['category'];
        $this->title = $data['title'];
        $this->summary = $data['summary'];
        $this->entity_type = $data['entity_type'];
        $this->entity_id = $data['entity_id'];
        $this->entity_name = $data['entity_name'];
        $this->actual_value = $data['actual_value'];
        $this->threshold = $data['threshold'] ?? '';
        $this->reason = $data['reason'];
        $this->priority = $data['priority'];
        $this->action = $data['action'];
        $this->period_context = $data['period_context'];
    }
}
