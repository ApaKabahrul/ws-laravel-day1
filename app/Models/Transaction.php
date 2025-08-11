<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    // use HasFactory;

	// protected $fillable = [
	// 	'transaction_number',
	// 	'category_id',
	// 	'amount',
	// ];

	// protected $guarded = [];

	public function category()
	{
		return $this->belongsTo(Category::class, 'category_id', 'id');
	}
}
