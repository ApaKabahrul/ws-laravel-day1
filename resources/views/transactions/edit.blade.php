<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Edit Transaction</title>
</head>
<body>
	<h1>Edit Transaction</h1>

	<form action="{{ url('transactions/update/'. $transaction->id) }}" method="POST">
		@method('PUT')
		@csrf
		<div>
			<label for="transaction_number">Transaction Number:</label>
			<input type="text" id="transaction_number" name="transaction_number" value="{{ $transaction->transaction_number }}" required>
		</div>
		<div>
			<label for="category_id">Category ID:</label>
			<select id="category_id" name="category_id" required>
				<option value="">Select Category</option>
				@foreach($categories as $category)
					<option value="{{ $category->id }}" {{ $transaction->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
				@endforeach
			</select>
		</div>
		<div>
			<label for="amount">Amount:</label>
			<input type="number" id="amount" name="amount" step="0.01" value="{{ $transaction->amount }}" required>
		</div>

		<button type="submit">Edit Transaction</button>
	</form>
	<a href="{{ url('transactions') }}">Back to Transactions</a>
</body>