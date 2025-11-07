<?php

namespace App\Models;
use CodeIgniter\Model;

class MenuItemModel extends Model
{
    protected $table = 'menu_items';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'description', 'category', 'price', 'status', 'image', 'created_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
}