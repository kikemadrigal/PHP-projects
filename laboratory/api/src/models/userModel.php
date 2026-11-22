<?php
require_once __DIR__ . '/../entities/user.php';
class UserModel extends MyPDO{
    public function getAllUsers() {
        $users=[];
        $array = parent::getAll('users');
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