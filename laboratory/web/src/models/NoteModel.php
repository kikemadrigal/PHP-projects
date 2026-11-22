<?php
namespace Tipolisto\Lab\models;
use Tipolisto\Lab\database\MyPDO;
use Tipolisto\Lab\entities\Note;
use PDO;
class NoteModel extends MyPDO{

    public function __construct(){
        parent::__construct();
    }
    public function save(Note $note){
        $db = new MyPDO();
        $pdo = $db->connect();
        $query=$this->connect()->prepare("insert into notes (number, description, sector, file, element, status, sampling_date, observations, id_laboratory, id_class) values (:number, :description, :sector, :file, :element, :status, :sampling_date, :observations, :id_laboratory, :id_class)");
        $query->execute([
            'number'=>$note->getNumber(),
            'description'=>$note->getDescription(),
            'sector'=>$note->getSector(),
            'file'=>$note->getFile(),
            'element'=>$note->getElement(),
            'status'=>$note->getStatus(),
            'sampling_date'=>$note->getSampling_date(),
            'observations'=>$note->getObservations(),
            'id_laboratory'=>$note->getIdLaboratory(),
            'id_class'=>$note->getIdClass()
        ]);
    }
    public function getAll(string $table="notes"):mixed {
        $notes = [];
        $array = parent::getAll('notes');
        foreach ($array as $key => $note) {
            $notes[$key]=NoteModel::createFromArray($note);
        }
        return $notes;
    }

    public function getNote(int $id):Note{
        $array = parent::get('notes', $id);
        $note=NoteModel::createFromArray($array->fetch(PDO::FETCH_ASSOC));
        return $note;
    }

    public function exists(string $number){
        $db = new MyPDO();
        $pdo = $db->connect();
        $stmt = $pdo->query("SELECT * FROM notes WHERE number LIKE '%:number%'");
        $stmt->execute(['number' => $number]);
        return $stmt->rowCount()>0;
    }


    public function createFromArray($array):Note{
        $note=new Note($array['id'],$array['number'],$array['description'],$array['sector'],$array['file'],$array['element'],$array['status'],$array['sampling_date'],$array['observations'],$array['id_laboratory'],$array['id_class']);
        return $note;
    }
}