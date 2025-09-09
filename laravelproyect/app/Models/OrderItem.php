<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    /**
     * PRODUCT ATTRIBUTES
     * $this->attributes['id'] - int - contains the item primary key (id)
     * $this->attributes['unitPrice'] - float - contains the item unit price
     * $this->attributes['quantity'] - int - contains the item quantity
     */
    protected $table = 'orderitem';
    protected $fillable = ['quantity', 'unitPrice'];
    public $timestamps = false;

    public function getId(): int
    {
        return $this->attributes['id'];
    }

    public function setId($id): void //colocar el tipo de parametro
    {
        $this->attributes['id'] = $id;
    }

    public function getQuantity(): string
    {
        return $this->attributes['quantity'];
    }

    public function setQuantity($quantity): void
    {
        $this->attributes['quantity'] = $quantity;
    }

    public function getUnitPrice(): int
    {
        return $this->attributes['unitPrice'];
    }

    public function setUnitPrice($unitPrice): void
    {
        $this->attributes['unitPrice'] = $unitPrice;
    }
}
