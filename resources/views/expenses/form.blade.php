<div class="grid">
<div>
<label for="description">Description</label>
<input id="description" name="description" maxlength="150" required
       value="{{ old('description', $expense?->description) }}"
       placeholder="e.g. Groceries">
</div>

<div>
<label for="category">Category</label>
<select id="category" name="category" required>
@foreach($categories as $category)
<option value="{{ $category }}"
    @selected(old('category', $expense?->category) === $category)>
    {{ $category }}
</option>
@endforeach
</select>
</div>

<div>
<label for="amount">Amount (KES)</label>
<input id="amount" name="amount" type="number" min="0.01"
       max="9999999.99" step="0.01" required
       value="{{ old('amount', $expense?->amountInput()) }}">
</div>

<div>
<label for="spent_on">Expense date</label>
<input id="spent_on" name="spent_on" type="date" required
       value="{{ old('spent_on', $expense?->spent_on?->format('Y-m-d') ?? now('Africa/Nairobi')->toDateString()) }}">
</div>
</div>
