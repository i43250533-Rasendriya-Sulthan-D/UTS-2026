<?php
require_once 'User.php';

class Dosen extends User {
    public function getInfo() {
        return "Dosen Pengampu: {$this->nama} (ID: {$this->id})";
    }
}