<?php
namespace Tipolisto\Lab\entities;
use JsonSerializable;
/*
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(120) NOT NULL UNIQUE,
	description VARCHAR(255),
	result_unit VARCHAR(30) NOT NULL,
	lower_limit DECIMAL(12, 4),
	upper_limit DECIMAL(12, 4),
	is_active BOOLEAN NOT NULL DEFAULT TRUE,

*/
class Test implements JsonSerializable {
    public int $id;
    public string $name;
    public string $description;
    public string $result_unit;
    public float $lower_limit;
    public float $upper_limit;
    public bool $is_active;

    public function __construct(int $id, string $name, string $description, string $result_unit, float $lower_limit, float $upper_limit, bool $is_active)
    {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->result_unit = $result_unit;
        $this->lower_limit = $lower_limit;
        $this->upper_limit = $upper_limit;
        $this->is_active = $is_active;
    }

    public function getId(): int {
        return $this->id;
    }
    public function setId(int $id): void {
        $this->id = $id;
    }
    public function getName(): string {
        return $this->name;
    }
    public function setName(string $name): void {
        $this->name = $name;
    }
    public function getDescription(): string {
        return $this->description;
    }
    public function setDescription(string $description): void {
        $this->description = $description;
    }
    public function getResult_unit(): string {
        return $this->result_unit;
    }
    public function setResult_unit(string $result_unit): void {
        $this->result_unit = $result_unit;
    }
    public function getLower_limit(): float {
        return $this->lower_limit;
    }
    public function setLower_limit(float $lower_limit): void {
        $this->lower_limit = $lower_limit;
    }
    public function getUpper_limit(): float {
        return $this->upper_limit;
    }
    public function setUpper_limit(float $upper_limit): void {
        $this->upper_limit = $upper_limit;
    }
    public function getIs_active(): bool {
        return $this->is_active;
    }
    public function setIs_active(bool $is_active): void {
        $this->is_active = $is_active;
    }

    public function jsonSerialize(): mixed {
        return get_object_vars($this);
    }
}