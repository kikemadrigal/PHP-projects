<?php
namespace Tipolisto\Lab\models;
use Tipolisto\Lab\database\MyPDO;
use Tipolisto\Lab\entities\Result;
class ResultModel extends MyPDO{

    public function __construct(){
        parent::__construct();
    }

    public function getAll(string $table="results"):mixed {
        $array = parent::getAll($table);
        $results=[];
        foreach ($array as $key => $result) {
            $results[$key]=ResultModel::createFromArray($result);
        }
        return $results;
    }
    public function getResult(int $id):Result{
        $array=parent::get('results', $id);
        $result=ResultModel::createFromArray($array);
        return $result;
    }

    public function exists(string $number_note){
        $db = new MyPDO();
        $pdo = $db->connect();
        $stmt = $pdo->query("SELECT * FROM results WHERE number_note LIKE '%:number_note%'");
        $stmt->execute([`number_note`=>$number_note]);
        return $stmt->rowCount()>0;
    }

    private function createFromArray($array):Result{
        $result=new Result($array['id'], $array['act_id'], $array['test_id'], $array['numeric_value'], $array['text_result'], $array['compliant'], $array['analysis_date'], $array['notes']);
        return $result;
    }

}