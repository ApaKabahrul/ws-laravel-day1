<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
	{
		$data['transactions'] = Transaction::get();
		$data['var2'] = 'value2';
		return view('transactions.index', $data);
	}

	public function create()
	{
		$data['categories'] = Category::get();
		return view('transactions.create', $data);
	}

	public function edit($id)
	{
		$data['transaction'] = Transaction::findOrFail($id);
		$data['categories'] = Category::get();
		return view('transactions.edit', $data);
	}

	public function store(Request $request)
	{
		// Transaction::create($request->all());

		$transaction = new Transaction();
		$transaction->transaction_number = $request->transaction_number;
		$transaction->category_id = $request->category_id;
		$transaction->amount = $request->amount;
		$transaction->save();

		return redirect('transactions');
	}

	public function update(Request $request, $id)
	{
		$transaction = Transaction::findOrFail($id);
		$transaction->transaction_number = $request->transaction_number;
		$transaction->category_id = $request->category_id;
		$transaction->amount = $request->amount;
		$transaction->save();
		return redirect('transactions');
	}

	public function destroy($id)
	{
		$transaction = Transaction::findOrFail($id);
		$transaction->delete();
		return redirect('transactions');
	}
}
