<?php

namespace Tests\Feature;

use App\Models\Expense;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    private function payload(): array
    {
        return [
            'description' => 'Groceries',
            'category' => 'Food',
            'amount' => '123.45',
            'spent_on' => '2027-01-01',
        ];
    }

    public function test_dashboard_loads(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_expense_is_created(): void
    {
        $this->post('/expenses', $this->payload())
            ->assertRedirect();

        $this->assertDatabaseHas('expenses', [
            'description' => 'Groceries',
            'amount_cents' => 12345,
        ]);
    }

    public function test_invalid_amount_is_rejected(): void
    {
        foreach (['0', '-1', '1.234'] as $amount) {
            $data = $this->payload();
            $data['amount'] = $amount;

            $this->post('/expenses', $data)
                ->assertSessionHasErrors('amount');
        }

        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_month_filter(): void
    {
        $this->post('/expenses', $this->payload());

        $data = $this->payload();
        $data['description'] = 'February Expense';
        $data['spent_on'] = '2027-02-01';

        $this->post('/expenses', $data);

        $this->get('/?month=2027-01')
            ->assertOk()
            ->assertSee('Groceries')
            ->assertDontSee('February Expense');
    }

    public function test_expense_can_be_updated(): void
    {
        $this->post('/expenses', $this->payload());
        $expense = Expense::firstOrFail();

        $data = $this->payload();
        $data['amount'] = '4.50';

        $this->patch("/expenses/{$expense->id}", $data)
            ->assertRedirect();

        $this->assertDatabaseHas('expenses', [
            'id' => $expense->id,
            'amount_cents' => 450,
        ]);
    }

    public function test_expense_can_be_deleted(): void
    {
        $this->post('/expenses', $this->payload());
        $expense = Expense::firstOrFail();

        $this->delete("/expenses/{$expense->id}")
            ->assertRedirect();

        $this->assertDatabaseCount('expenses', 0);
    }
}
