@extends('layout')

@section('content')

<section class="panel">
<div class="row">
<h2>Monthly overview</h2>
<form class="actions" method="GET" action="/">
<input type="month" name="month" value="{{ $month }}" required style="width:auto">
<button class="secondary">Filter</button>
</form>
</div>

<div class="grid">
<div>
<div class="muted">Total expenses</div>
<div class="metric">KES {{ \App\Models\Expense::money($total) }}</div>
</div>

<div>
<div class="muted">Transactions</div>
<div class="metric">{{ $count }}</div>
</div>

<div>
<div class="muted">Categories used</div>
<div class="metric">{{ $breakdown->count() }}</div>
</div>
</div>
</section>

<section class="panel">
<h2>Add expense</h2>

<form method="POST" action="{{ route('expenses.store') }}">
@csrf

@include('expenses.form', ['expense' => null])

<button style="margin-top:18px">Add expense</button>
</form>
</section>

<section class="panel">
<h2>Category breakdown</h2>

<div class="scroll">
<table>
<thead>
<tr><th>Category</th><th>Total (KES)</th></tr>
</thead>
<tbody>
@forelse($breakdown as $category)
<tr>
<td>{{ $category->category }}</td>
<td>{{ \App\Models\Expense::money((int) $category->total) }}</td>
</tr>
@empty
<tr><td colspan="2" class="muted">No expenses for this month.</td></tr>
@endforelse
</tbody>
</table>
</div>
</section>

<section class="panel">
<h2>Expense history</h2>

<div class="scroll">
<table>
<thead>
<tr>
<th>Date</th><th>Description</th><th>Category</th>
<th>Amount (KES)</th><th>Actions</th>
</tr>
</thead>

<tbody>
@forelse($expenses as $expense)
<tr>
<td>{{ $expense->spent_on->format('d M Y') }}</td>
<td>{{ $expense->description }}</td>
<td>{{ $expense->category }}</td>
<td>{{ \App\Models\Expense::money($expense->amount_cents) }}</td>
<td>
<div class="actions">
<a href="{{ route('expenses.edit', $expense) }}">Edit</a>

<form method="POST" action="{{ route('expenses.destroy', $expense) }}"
      onsubmit="return confirm('Delete this expense?')">
@csrf
@method('DELETE')
<button type="submit" class="danger">Delete</button>
</form>
</div>
</td>
</tr>
@empty
<tr><td colspan="5" class="muted">No expenses recorded.</td></tr>
@endforelse
</tbody>
</table>
</div>

@if($expenses->hasPages())
<div class="actions" style="margin-top:18px">
@if($expenses->previousPageUrl())
<a class="button secondary" href="{{ $expenses->previousPageUrl() }}">Previous</a>
@endif

<span>Page {{ $expenses->currentPage() }} of {{ $expenses->lastPage() }}</span>

@if($expenses->nextPageUrl())
<a class="button secondary" href="{{ $expenses->nextPageUrl() }}">Next</a>
@endif
</div>
@endif

</section>

@endsection
