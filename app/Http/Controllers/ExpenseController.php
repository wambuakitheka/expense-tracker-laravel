<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->query(
            'month',
            now('Africa/Nairobi')->format('Y-m')
        );

        if (
            !is_string($month)
            || !preg_match('/^[0-9]{4}-(0[1-9]|1[0-2])$/D', $month)
        ) {
            $month = now('Africa/Nairobi')->format('Y-m');
        }

        $start = CarbonImmutable::parse($month . '-01');
        $end = $start->addMonth();

        $query = Expense::query()
            ->where('spent_on', '>=', $start->toDateString())
            ->where('spent_on', '<', $end->toDateString());

        return view('expenses.index', [
            'month' => $month,
            'total' => (int) (clone $query)->sum('amount_cents'),
            'count' => (clone $query)->count(),
            'breakdown' => (clone $query)
                ->selectRaw('category, SUM(amount_cents) AS total')
                ->groupBy('category')
                ->orderByDesc('total')
                ->get(),
            'expenses' => $query
                ->orderByDesc('spent_on')
                ->orderByDesc('id')
                ->paginate(25)
                ->withQueryString(),
            'categories' => Expense::CATEGORIES,
        ]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'description' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(Expense::CATEGORIES)],
            'amount' => ['required', 'regex:/^\d{1,7}(?:\.\d{1,2})?$/D'],
            'spent_on' => ['required', 'date_format:Y-m-d'],
        ]);

        $parts = explode('.', $data['amount'], 2);

        $cents = (int) $parts[0] * 100
            + (int) str_pad($parts[1] ?? '', 2, '0');

        if ($cents <= 0) {
            throw ValidationException::withMessages([
                'amount' => 'Amount must be greater than zero.',
            ]);
        }

        unset($data['amount']);
        $data['amount_cents'] = $cents;

        return $data;
    }

    public function store(Request $request)
    {
        $expense = Expense::create($this->validated($request));

        return redirect()->route('expenses.index', [
            'month' => $expense->spent_on->format('Y-m'),
        ])->with('message', 'Expense added.');
    }

    public function edit(Expense $expense)
    {
        return view('expenses.edit', [
            'expense' => $expense,
            'categories' => Expense::CATEGORIES,
        ]);
    }

    public function update(Request $request, Expense $expense)
    {
        $expense->update($this->validated($request));

        return redirect()->route('expenses.index', [
            'month' => $expense->spent_on->format('Y-m'),
        ])->with('message', 'Expense updated.');
    }

    public function destroy(Expense $expense)
    {
        $month = $expense->spent_on->format('Y-m');
        $expense->delete();

        return redirect()->route('expenses.index', [
            'month' => $month,
        ])->with('message', 'Expense deleted.');
    }
}
