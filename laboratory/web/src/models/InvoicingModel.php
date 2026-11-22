<?php
namespace Tipolisto\Lab\models;
use Tipolisto\Lab\database\MyPDO;
use Tipolisto\Lab\entities\Invoicing;
class InvoicingModel extends MyPDO{

    public function __construct(){
        parent::__construct();
    }
    public function save(Invoicing $invoicing){
        $db = new MyPDO();
        $pdo = $db->connect();
        $query=$this->connect()->prepare("insert into invoicing (number_note, created_at, recorded, file) values (:number_note,:created_at,:recorded,:file)");
        $query->execute([
            'number_note'=>$invoicing->getNumber_note(),
            'created_at'=>$invoicing->getCreated_at(),
            'recorded'=>$invoicing->getRecorded(),
            'file'=>$invoicing->getFile()
        ]);
    }

    public function getAll(string $table="invoicing"):mixed {
        $array = parent::getAll($table);
        $invoicings=[];
        foreach ($array as $key => $invoicing) {
            $invoicings[$key]=InvoicingModel::createFromArray($invoicing);
        }
        return $invoicings;
    }
    public function getInvoicing(int $id):Invoicing{
        $array=parent::get('invoicing', $id);
        $invoicing=InvoicingModel::createFromArray($array);
        return $invoicing;
    }

    public function exists(string $number_note){
        $db = new MyPDO();
        $pdo = $db->connect();
        $stmt = $pdo->query("SELECT * FROM invoicing WHERE number_note LIKE '%:number_note%'");
        $stmt->execute([`number_note`=>$number_note]);
        return $stmt->rowCount()>0;
    }

    private function createFromArray($array):Invoicing{
        $invoicing=new Invoicing($array['id'],$array['number_note'],$array['created_at'],$array['recorded'],$array['file']);
        return $invoicing;
    }

}