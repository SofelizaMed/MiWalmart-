<?php
namespace App\Models;
use CodeIgniter\Model;

class MovimientosStock extends Model {
    protected $table = 'tb_movimientos_stock';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id', 'product_id','movement_date','reason', 'qty_change','ref_type','ref_id','note'
    ];
}
?>