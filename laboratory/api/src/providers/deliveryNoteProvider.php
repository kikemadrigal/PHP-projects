<?php
//require_once __DIR__ . '/../entities/deliveryNote.php';



class DeliveryNoteProvider{

    public function __construct()
    {
      
    }

    public static function GetAllDelliveryNotes(): array{
        $deliveryNotes = [];
        //(int $id_note, string $number_note, string $sector_note, string $file_note, string $element_note, int $id_laboratory, int $id_class) {

        array_push($deliveryNotes, new DeliveryNote(1,'ALB0000001', 'Quimica', 'PARTE-001', 'Elemento 1', 1, 1));
        array_push($deliveryNotes, new DeliveryNote(2,'ALB0000002', 'Fisica', 'PARTE-002', 'Elemento 2', 1, 2));
        array_push($deliveryNotes, new DeliveryNote(3,'ALB0000003', 'Microbiologia', 'PARTE-003', 'Elemento 3', 2, 1));
        array_push($deliveryNotes, new DeliveryNote(4,'ALB0000004', 'Quimica', 'PARTE-004', 'Elemento 4', 2, 3));
        array_push($deliveryNotes, new DeliveryNote(5,'ALB0000005', 'Fisica', 'PARTE-005', 'Elemento 5', 3, 2));
        array_push($deliveryNotes, new DeliveryNote(6,'ALB0000006', 'Microbiologia', 'PARTE-006', 'Elemento 6', 3, 3));
        array_push($deliveryNotes, new DeliveryNote(7,'ALB0000007', 'Quimica', 'PARTE-007', 'Elemento 7', 4, 1));
        array_push($deliveryNotes, new DeliveryNote(8,'ALB0000008', 'Fisica', 'PARTE-008', 'Elemento 8', 4, 2));
        array_push($deliveryNotes, new DeliveryNote(9,'ALB0000009', 'Microbiologia', 'PARTE-009', 'Elemento 9', 5, 3));
        array_push($deliveryNotes, new DeliveryNote(10,'ALB0000010', 'Quimica', 'PARTE-010', 'Elemento 10', 5, 1));

        return $deliveryNotes;
    }


}