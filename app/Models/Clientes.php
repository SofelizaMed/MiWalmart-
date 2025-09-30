<?php
namespace App\Models;
use CodeIgniter\Model;

class Clientes extends Model {
    protected $table = 'tb_clientes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id','name','email','phone','address','created_at'];
}
