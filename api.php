<?php

class Service {
    public int $id;
    public string $title;
    public string $description;
    public int $price;
    
    public function __construct(int $id, string $title, string $description, int $price) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->price = $price;
    }
    
    public function getShortDescription(): string {
        return strlen($this->description) > 100 ? 
            substr($this->description, 0, 100) . '...' : 
            $this->description;
    }
    
    public function toArray(): array {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'shortDescription' => $this->getShortDescription(),
            'price' => $this->price,
            'formattedPrice' => number_format($this->price, 0, '', ' ') . ' руб'
        ];
    }
}

$services = [
    new Service(1, 'Дизайн интерфейса', 'С учётом сложившейся международной обстановки, сложившаяся структура организации', 50000),
    new Service(2, 'Дизайн интерфейса', 'С учётом сложившейся международной обстановки, сложившаяся структура организации', 30000),
    new Service(3, 'Дизайн интерфейса', 'С учётом сложившейся международной обстановки, сложившаяся структура организации', 25000),
    new Service(4, 'Дизайн интерфейса', 'С учётом сложившейся международной обстановки, сложившаяся структура организации', 15000),
    new Service(5, 'Дизайн интерфейса', 'С учётом сложившейся международной обстановки, сложившаяся структура организации', 55000),
    new Service(6, 'Дизайн интерфейса', 'С учётом сложившейся международной обстановки, сложившаяся структура организации', 20000),
];

header('Content-Type: application/json');

if (isset($_GET['action'])) {
    if ($_GET['action'] === 'get_all') {
        $result = [];
        foreach ($services as $service) {
            $result[] = $service->toArray();
        }
        echo json_encode($result, JSON_UNESCAPED_UNICODE);
        
    } elseif ($_GET['action'] === 'get_one' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        foreach ($services as $service) {
            if ($service->id === $id) {
                echo json_encode($service->toArray(), JSON_UNESCAPED_UNICODE);
                exit;
            }
        }
        http_response_code(404);
        echo json_encode(['error' => 'Услуга не найдена'], JSON_UNESCAPED_UNICODE);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Укажите параметр action'], JSON_UNESCAPED_UNICODE);
}
?>