<?php

require_once __DIR__ . '/../entities/laboratory.php';
class LaboratoryModel extends MyPDO{

    public function __construct(){
        parent::__construct();
    }

    public function getAll(string $table):mixed {
        $array = parent::getAll($table);
        $Laboratories=[];
        foreach ($array as $key => $laboratory) {
            $Laboratories[$key]=LaboratoryModel::createFromArray($laboratory);
        }
        return $Laboratories;
    }
    public function getLaboratory(int $id):Laboratory{
        $array=parent::get('Laboratories', $id);
        $laboratory=LaboratoryModel::createFromArray($array);
        return $laboratory;
    }

    public function exists(string $name){
        $db = new MyPDO();
        $pdo = $db->connect();
        $stmt = $pdo->query("SELECT * FROM laboratories WHERE name LIKE '%:name%'");
        $stmt->execute([`name`=>$name]);
        return $stmt->rowCount()>0;
    }

    private function createFromArray($array):Laboratory{
        $laboratory=new Laboratory($array['id'], $array['name'], $array['address'], $array['sector'], $array['created_at']);
        return $laboratory;
    }

}