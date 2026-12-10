<?php

class Product {
    private int $id;
    private int $userId;
    private string $name;
    private ?string $description;
    private float $price;
    private ?string $image;
    private ?string $availabilityDate;
    private bool $inStock;

    public function __construct(array $row) {
        $this->id = (int) $row['id'];
        $this->userId = (int) $row['user_id'];
        $this->name = $row['name'];
        $this->description = $row['description'];
        $this->price = (float) $row['price'];
        $this->image = $row['image'];
        $this->availabilityDate = $row['availability_date'];
        $this->inStock = (bool) $row['in_stock'];
    }

    public function getId(): int { return $this->id; }
    public function getUserId(): int { return $this->userId; }
    public function getName(): string { return $this->name; }
    public function getDescription(): ?string { return $this->description; }
    public function getPrice(): string { return $this->price; }
    public function getImage(): ?string { return $this->image; }
    public function getAvailabilityDate(): ?string { return $this->availabilityDate; }
    public function isInStock(): bool { return $this->inStock; }

    public function isOwnedBy(?int $userId): bool {
        return $this->userId === $userId;
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'userId' => $this->userId,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'image' => $this->image,
            'availabilityDate' => $this->availabilityDate,
            'inStock' => $this->inStock
        ];
    }
}