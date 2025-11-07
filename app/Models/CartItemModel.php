<?php

namespace App\Models;

use CodeIgniter\Model;

class CartItemModel extends Model
{
    protected $table = 'customer_cart_items';
    protected $primaryKey = 'id';
    protected $allowedFields = ['customer_id', 'menu_item_id', 'quantity', 'selected'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
