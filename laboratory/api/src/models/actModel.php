<?php
require_once __DIR__ . '/../entities/act.php';
class ActModel extends MyPDO{

    public function __construct(){
        parent::__construct();
    }
    public function save(Act $act){
        $db = new MyPDO();
        $pdo = $db->connect();
        $query=$this->connect()->prepare("insert into acts (number_note, number_expedient_act,type_act, file) values (:number_note,:number_expedient_act,:type_act,:file)");
        $query->execute([
            'number_note'=>$act->getNumber_note(),
            'number_expedient_act'=>$act->getNumber_expedient_act(),
            'type_act'=>$act->getType_act(),
            'file'=>$act->getFile()
        ]);
    }

    public function getAll(string $table):mixed {
        $array = parent::getAll($table);
        $acts=[];
        foreach ($array as $key => $act) {
            $acts[$key]=ActModel::createFromArray($act);
        }
        return $acts;
    }
    public function getAct(int $id):Act{
        $array=parent::get('acts', $id);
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
        $act=new Act($array['id'],$array['number_note'],$array['number_expedient_act'],$array['type_act'],$array['file']);
        return $act;
    }

}