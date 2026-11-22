<?php
namespace Tipolisto\Lab\models;
use Tipolisto\Lab\database\MyPDO;
use Tipolisto\Lab\entities\User;
class UserModel extends MyPDO{
    public function getAll($table="users"):mixed{
        $users=[];
        $array = parent::getAll($table);
        foreach ($array as $key => $user) {
            $users[$key]=self::createFromArray($user);
        }
        return $users;
    }
    public function getUser(int $id):User{
        $array=parent::get('users', $id);
        $user=self::createFromArray($array);
        return $user;
    }


    private function createFromArray($array):User{
        $user=new User($array['id'],$array['name'],$array['user_name'],$array['email'],$array['password_hash'],$array['role'],$array['is_active'],$array['created_at']);
        return $user;
    }
}