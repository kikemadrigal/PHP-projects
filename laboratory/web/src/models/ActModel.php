<?php
namespace Tipolisto\Lab\models;
use Tipolisto\Lab\database\MyPDO;
use Tipolisto\Lab\entities\Act;
class ActModel extends MyPDO{

    public function __construct(){
        parent::__construct();
    }
    public function save(Act $act){
        $db = new MyPDO();
        $pdo = $db->connect();
        $query=$this->connect()->prepare("insert into acts (number_note, number_expedient,type, file) values (:number_note,:number_expedient,:type,:file)");
        $query->execute([
            'number_note'=>$act->getNumber_note(),
            'number_expedient'=>$act->getNumber_expedient(),
            'type'=>$act->getType(),
            'file'=>$act->getFile()
        ]);
    }

    public function getAll(string $table="acts"):mixed {
        $array = parent::getAll($table);
        $acts=[];
        foreach ($array as $key => $act) {
            $acts[$key]=ActModel::createFromArray($act);
        }
        return $acts;
    }
    public function get($table="acts", $id):mixed{
        $array=parent::get($table, $id);
        $act=ActModel::createFromArray($array);
        return $act;
    }

    public function exists(string $number_note){
        $db = new MyPDO();
        $pdo = $db->connect();
        $stmt = $pdo->query("SELECT * FROM acts WHERE number_note LIKE '%:number_note%'");
        $stmt->execute([`number_note`=>$number_note]);
        return $stmt->rowCount()>0;
    }

    private function createFromArray($array):Act{
        $act=new Act($array['id'],$array['number_note'],$array['number_expedient'],$array['type'],$array['file']);
        return $act;
    }

}