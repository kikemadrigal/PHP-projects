<?php
namespace Tipolisto\Lab\models;
use Tipolisto\Lab\database\MyPDO;
use Tipolisto\Lab\entities\Laboratory;
use PDO;

class LaboratoryModel extends MyPDO{

    public function __construct(){
        parent::__construct();
    }
    public function getAll(string $table="laboratories"):mixed {
        $array = parent::getAll($table);
        $Laboratories=[];
        foreach ($array as $key => $laboratory) {
            $Laboratories[$key]=LaboratoryModel::createFromArray($laboratory);
        }
        return $Laboratories;
    }

    /**
     * Obtener un laboratorio por su ID
     * @param string $table
     * @param int $id
     */
    public function getLaboratory(string $table="laboratories", int $id=0):mixed{
        //$array=parent::get($table, $id);
        $db = new MyPDO();
        $pdo = $db->connect();
        $stmt = $pdo->prepare("SELECT * FROM `{$table}` WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $array = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $laboratory=self::createFromArray($array);
        
        return $laboratory;
    }

    public function exists(string $number_note){
        $db = new MyPDO();
        $pdo = $db->connect();
        $stmt = $pdo->query("SELECT * FROM laboratories WHERE number_note LIKE '%:number_note%'");
        $stmt->execute([`number_note`=>$number_note]);
        return $stmt->rowCount()>0;
    }

    private function createFromArray($array):Laboratory{
        $laboratory=new Laboratory($array['id'],$array['name'],$array['address'],$array['sector'],$array['created_at']);
        return $laboratory;
    }

}