@extends('layout')

@section('content')

<section class="panel">
<h2>Edit expense</h2>

<form method="POST" action="{{ route('expenses.update', $expense) }}">
@csrf
@method('PATCH')

@include('expenses.form')

<div class="actions" style="margin-top:20px">
<button>Save changes</button>
<a class="button secondary" href="{{ route('expenses.index', ['month' => $expense->spent_on->format('Y-m')]) }}">
Cancel
</a>
</div>

</form>
</section>

@endsection
