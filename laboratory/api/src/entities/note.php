<?php
// Instala la extensión de chrome JSON Formatter (https://chromewebstore.google.com/detail/json-formatter/bcjindcccaagfpapjjmafapmmgkkhgoa)
// para ver los json de manera más legible

/*
	id INT AUTO_INCREMENT ,
	number VARCHAR(40) NOT NULL UNIQUE,
	description VARCHAR(255) NOT NULL,
	sector varchar(255) not null,
    file varchar(255) not null,
    element varchar(255),
	status ENUM('recibida', 'en_analisis', 'analizada', 'rechazada') NOT NULL DEFAULT 'recibida',
    sampling_date DATE,
	observations TEXT,
    id_laboratory int not null,
    id_class int not null,
    primary key (id)
*/

class Note implements JsonSerializable {
    private int $id;
    private string $number;
    private string $description;
    private string $sector;
    private string $file;
    private string $element;
    private string $status;
    //fecha_de_muestreo
    private string $sampling_date;
    private string $observations;
    private int $id_laboratory;
    private int $id_class;

    public function __construct(int $id, string $number, string $description, string $sector, string $file, string $element, string $status, string $sampling_date, string $observations, int $id_laboratory, int $id_class) {
        $this->id = $id;
        $this->number = $number;
        $this->description = $description;
        $this->sector = $sector;
        $this->file = $file;
        $this->element = $element;
        $this->status = $status;
        $this->sampling_date = $sampling_date;
        $this->observations = $observations;
        $this->id_laboratory = $id_laboratory;
        $this->id_class = $id_class;
    }
   
    public function getId(){
        return $this->id;
    }
    public function set(int $id){
        $this->id = $id;
    }
    public function getNumber(): string{
        return $this->number;
    }
    public function setNumber(string $number){
        $this->number=$number;
    }
    public function getDescription(): string{
        return $this->description;
    }
    public function setDescription(string $description){
        $this->description=$description;
    }
    public function getSector(): string{
        return $this->sector;
    }
    public function setSector(string $sector){
        $this->sector = $sector;
    }
    public function getFile(): string{
        return $this->file;
    }
    public function setFile(string $file){
        $this->file = $file;
    }
    public function getElement(): string{
        return $this->element;
    }
    public function setElement(string $element){
        $this->element = $element;
    }
    public function getStatus(): string{
        return $this->status;
    }
    public function setStatus(string $status){
        $this->status = $status;
    }
    public function getSampling_date(): string{
        return $this->sampling_date;
    }
    public function setSampling_date(string $sampling_date){
        $this->sampling_date = $sampling_date;
    }
    public function getObservations(): string{
        return $this->observations;
    }
    public function setObservations(string $observations){
        $this->observations = $observations;
    }
    public function getIdLaboratory(): int{
        return $this->id_laboratory;
    }
    public function setIdLaboratory(int $id_laboratory){
        $this->id_laboratory = $id_laboratory;
    }
    public function getIdClass(): int{
        return $this->id_class;
    }
    public function setIdClass(int $id_class){
        $this->id_class = $id_class;
    }

    public function jsonSerialize(): mixed{
        return get_object_vars($this);
    }
} 