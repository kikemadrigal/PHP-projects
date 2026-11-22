<?php
namespace Tipolisto\Lab\entities;
use JsonSerializable;
/*
	id INT UNSIGNED AUTO_INCREMENT,
	act_id INT UNSIGNED NOT NULL,
	test_id INT UNSIGNED NOT NULL,
	numeric_value DECIMAL(12, 4),
	text_result VARCHAR(255),
	compliant BOOLEAN,
	analysis_date DATE NOT NULL,
	notes VARCHAR(255),

*/
class Result implements JsonSerializable{
	private int $id;
	private int $act_id;
	private int $test_id;
	private float $numeric_value;
	private string $text_result;
	private bool $compliant;
	private string $analysis_date;
	private string $notes;

	function __construct(int $id, int $act_id, int $test_id, float $numeric_value, string $text_result, bool $compliant, string $analysis_date, string $notes)
	{
		$this->id=$id;
		$this->act_id=$act_id;
		$this->test_id=$test_id;
		$this->numeric_value=$numeric_value;
		$this->text_result=$text_result;
		$this->compliant=$compliant;
		$this->analysis_date=$analysis_date;
		$this->notes=$notes;
	}

	public function getId(): int{
		return $this->id;
	}
	public function setId(int $id): void{
		$this->id=$id;
	}
	public function getAct_id(): int{
		return $this->act_id;
	}
	public function setAct_id(int $act_id): void{
		$this->act_id=$act_id;
	}
	public function getTest_id(): int{
		return $this->test_id;
	}
	public function setTest_id(int $test_id): void{
		$this->test_id=$test_id;
	}
	public function getNumeric_value(): float{
		return $this->numeric_value;
	}
	public function setNumeric_value(float $numeric_value): void{
		$this->numeric_value=$numeric_value;
	}
	public function getText_result(): string{
		return $this->text_result;
	}
	public function setText_result(string $text_result): void{
		$this->text_result=$text_result;
	}
	public function getCompliant(): bool{
		return $this->compliant;
	}
	public function setCompliant(bool $compliant): void{
		$this->compliant=$compliant;
	}
	public function getAnalysis_date(): string{
		return $this->analysis_date;
	}
	public function setAnalysis_date(string $analysis_date): void{
		$this->analysis_date=$analysis_date;
	}
	public function getNotes(): string{
		return $this->notes;
	}
	public function setNotes(string $notes): void{
		$this->notes=$notes;
	}


    public function jsonSerialize(): mixed{
        return get_object_vars($this);
    }

}