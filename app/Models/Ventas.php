<?php
namespace App\Models;
use CodeIgniter\Model;

class Ventas extends Model {
    protected $table = 'tb_ventas';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id','user_id','customer_id','sale_date','status','total'];
}
?>