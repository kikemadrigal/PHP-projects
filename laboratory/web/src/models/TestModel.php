<?php
namespace Tipolisto\Lab\models;
use Tipolisto\Lab\database\MyPDO;
use Tipolisto\Lab\entities\Test;
use PDO;

class TestModel extends MyPDO{

    public function __construct(){
        parent::__construct();
    }

    public function getAll(string $table="tests"):mixed {
        $array = parent::getAll($table);
        $tests=[];
        foreach ($array as $key => $test) {
            $tests[$key]=TestModel::createFromArray($test);
        }
        return $tests;
    }
    public function getTest(int $id):Test{
        $array=parent::get('tests', $id);
        $test=TestModel::createFromArray($array);
        return $test;
    }

    public function exists(string $number_note){
        $db = new MyPDO();
        $pdo = $db->connect();
        $stmt = $pdo->query("SELECT * FROM tests WHERE number_note LIKE '%:number_note%'");
        $stmt->execute([`number_note`=>$number_note]);
        return $stmt->rowCount()>0;
    }

    private function createFromArray($array):Test{
        $test=new Test($array['id'], $array['name'], $array['description'], $array['result_unit'], $array['lower_limit'], $array['upper_limit'], $array['is_active']);
        return $test;
    }

}