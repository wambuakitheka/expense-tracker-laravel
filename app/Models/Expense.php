<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    public const CATEGORIES = [
        'Food', 'Transport', 'Housing', 'Utilities',
        'Shopping', 'Health', 'Education', 'Business',
        'Entertainment', 'Other',
    ];

    protected $fillable = [
        'description', 'category', 'amount_cents', 'spent_on',
    ];

    protected function casts(): array
    {
        return [
            'amount_cents' => 'integer',
            'spent_on' => 'date',
        ];
    }

    public static function money(int $cents): string
    {
        return number_format(intdiv($cents, 100))
            . '.'
            . str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }

    public function amountInput(): string
    {
        return sprintf(
            '%d.%02d',
            intdiv($this->amount_cents, 100),
            $this->amount_cents % 100
        );
    }
}
